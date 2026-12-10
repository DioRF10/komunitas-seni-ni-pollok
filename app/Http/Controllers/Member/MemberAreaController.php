<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Attendance;
use App\Models\Due;
use App\Models\TrainingAvailability;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MemberAreaController extends Controller
{
    private function member()
    {
        return auth()->user()->member;
    }

    public function dashboard()
    {
        return redirect()->route('home');
    }

    public function iuran()
    {
        $dues = $this->member()->dues()->orderByDesc('periode')->get();
        $belumLunas = $dues->whereIn('status', ['belum_bayar', 'menunggu_verifikasi']);

        return view('member.iuran', [
            'dues' => $dues,
            'totalBelumLunas' => $belumLunas->sum('nominal'),
            'jumlahBulanBelumLunas' => $belumLunas->count(),
        ]);
    }

    // Anggota mengajukan pembayaran tunai atau transfer
    public function bayar(Request $request, Due $due)
    {
        abort_unless($due->member_id === $this->member()->id, 403);
        abort_unless($due->status === 'belum_bayar', 422, 'Tagihan ini tidak lagi menunggu pembayaran.');
        $data = $request->validate([
            'metode' => 'required|in:tunai,transfer',
            'bukti' => 'required_if:metode,transfer|nullable|image|max:2048',
        ]);

        $buktiPath = $data['metode'] === 'transfer'
            ? $request->file('bukti')->store('bukti-iuran')
            : null;

        $due->update([
            'bukti_path' => $buktiPath,
            'metode' => $data['metode'], 'status' => 'menunggu_verifikasi',
        ]);

        $pesan = $data['metode'] === 'transfer'
            ? 'Bukti transfer terkirim. Menunggu verifikasi pengurus.'
            : 'Pengajuan pembayaran tunai terkirim. Silakan serahkan uang kepada pengurus untuk dikonfirmasi.';

        return back()->with('status', $pesan);
    }

    public function kegiatan(Request $request)
    {
        $member = $this->member();
        $hariMingguan = $this->hariMingguan();
        $ketersediaan = $member->trainingAvailabilities()->whereBetween('hari', [1, 7])->get()->keyBy('hari');
        $sudahMengisiKetersediaan = $ketersediaan->count() === count($hariMingguan);
        $awalMinggu = today()->startOfWeek();
        $tanggalMingguan = collect($hariMingguan)->mapWithKeys(fn ($nama, $nomor) => [$nomor => $awalMinggu->copy()->addDays($nomor - 1)]);
        $jadwalMingguan = Activity::query()
            ->whereBetween('tanggal', [$awalMinggu, $awalMinggu->copy()->endOfWeek()])
            ->orderBy('tanggal')->orderBy('waktu_mulai')->get();
        $semuaKegiatan = $request->boolean('semua');
        $activities = Activity::query()
            ->when(! $semuaKegiatan, fn ($query) => $query->whereDate('tanggal', '>=', today()))
            ->orderBy('tanggal')->orderBy('waktu_mulai')->paginate(10)->withQueryString();

        return view('member.kegiatan', [
            'activities' => $activities,
            'jadwalMingguan' => $jadwalMingguan,
            'awalMinggu' => $awalMinggu,
            'kehadiran' => $member->attendances()->get()->keyBy('activity_id'),
            'hariMingguan' => $hariMingguan,
            'tanggalMingguan' => $tanggalMingguan,
            'ketersediaan' => $ketersediaan,
            'sudahMengisiKetersediaan' => $sudahMengisiKetersediaan,
            'semuaKegiatan' => $semuaKegiatan,
        ]);
    }

    private function hariMingguan(): array
    {
        return [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
    }

    public function ketersediaan()
    {
        return redirect()->route('member.kegiatan');
    }

    public function simpanKetersediaan(Request $request)
    {
        $data = $request->validate([
            'bisa' => 'nullable|array',
            'bisa.*' => 'in:1',
            'catatan' => 'required|array',
            'catatan.*' => 'nullable|string|max:150',
        ]);

        $member = $this->member();

        DB::transaction(function () use ($data, $member) {
            foreach ($this->hariMingguan() as $nomorHari => $namaHari) {
                $catatan = trim((string) ($data['catatan'][$nomorHari] ?? ''));

                TrainingAvailability::updateOrCreate(
                    ['member_id' => $member->id, 'hari' => $nomorHari],
                    ['bisa' => isset($data['bisa'][$nomorHari]), 'catatan' => $catatan !== '' ? $catatan : null]
                );
            }
        });

        return redirect()->route('member.kegiatan')->with('status', 'Ketersediaan latihan berhasil disimpan.');
    }

    public function beriIzin(Request $request, Activity $activity)
    {
        $member = $this->member();

        if ($activity->tanggal->lt(today())) {
            return back()->withErrors(['izin' => 'Kegiatan yang sudah lewat tidak dapat diberi pemberitahuan izin.']);
        }

        $data = $request->validate(['alasan' => 'required|string|max:500']);
        $existing = Attendance::where('activity_id', $activity->id)->where('member_id', $member->id)->first();

        if ($existing) {
            if ($existing->dicatat_pengurus) return back()->withErrors(['izin' => 'Pengurus sudah mencatat kehadiran Anda untuk kegiatan ini.']);
            if ($existing->izin_dari_anggota) return back()->withErrors(['izin' => 'Pemberitahuan izin sudah dikirim. Batalkan dulu jika ingin mengubah alasan.']);
            if (! $existing->hadir_dari_anggota) return back()->withErrors(['izin' => 'Pengurus sudah mencatat kehadiran Anda untuk kegiatan ini.']);

            $existing->update([
                'status' => 'izin', 'izin_dari_anggota' => true,
                'alasan_izin' => $data['alasan'], 'hadir_dari_anggota' => false,
            ]);
        } else {
            Attendance::create([
                'activity_id' => $activity->id,
                'member_id' => $member->id,
                'status' => 'izin',
                'izin_dari_anggota' => true,
                'alasan_izin' => $data['alasan'],
            ]);
        }

        return back()->with('status', 'Pemberitahuan izin berhasil dikirim kepada pengurus.');
    }

    public function batalkanIzin(Activity $activity)
    {
        if ($activity->tanggal->lt(today())) {
            return back()->withErrors(['izin' => 'Pemberitahuan izin tidak dapat dibatalkan setelah kegiatan lewat.']);
        }

        $attendance = Attendance::where('activity_id', $activity->id)
            ->where('member_id', $this->member()->id)
            ->where('izin_dari_anggota', true)
            ->where('dicatat_pengurus', false)
            ->first();

        if (! $attendance) {
            return back()->withErrors(['izin' => 'Pemberitahuan izin ini tidak ditemukan atau sudah dicatat pengurus.']);
        }

        $attendance->delete();

        return back()->with('status', 'Pemberitahuan izin berhasil dibatalkan.');
    }

    // Ringkasan keuangan (transparansi) - tanpa detail transaksi
    public function keuangan(Request $request)
    {
        $request->validate([
            'periode' => ['nullable', 'regex:/^(all|\d{4}-(0[1-9]|1[0-2]))$/'],
        ]);

        $periode = $request->query('periode', now()->format('Y-m')) ?: now()->format('Y-m');
        $transaksi = Transaction::query();
        $saldoQuery = Transaction::query();

        if ($periode !== 'all') {
            $awalPeriode = Carbon::createFromFormat('!Y-m', $periode)->startOfMonth();
            $akhirPeriode = $awalPeriode->copy()->endOfMonth();
            $transaksi->whereBetween('tanggal', [$awalPeriode->toDateString(), $akhirPeriode->toDateString()]);
            $saldoQuery->whereDate('tanggal', '<=', $akhirPeriode->toDateString());
            $periodeLabel = $awalPeriode->translatedFormat('F Y');
        } else {
            $periodeLabel = 'Semua Periode';
        }

        return view('member.keuangan', [
            'masuk' => (clone $transaksi)->where('tipe', 'masuk')->sum('jumlah'),
            'keluar' => (clone $transaksi)->where('tipe', 'keluar')->sum('jumlah'),
            'saldo' => $periode === 'all'
                ? Transaction::saldo()
                : (clone $saldoQuery)->where('tipe', 'masuk')->sum('jumlah') - (clone $saldoQuery)->where('tipe', 'keluar')->sum('jumlah'),
            'penggunaan' => (clone $transaksi)->where('tipe', 'keluar')->selectRaw('kategori, SUM(jumlah) as total')->groupBy('kategori')->get(),
            'periode' => $periode,
            'periodeLabel' => $periodeLabel,
        ]);
    }
}
