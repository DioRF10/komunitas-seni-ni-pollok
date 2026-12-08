<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Due, Member, Transaction};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DueController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->input('periode', now()->format('Y-m'));
        $metode = $request->validate(['metode' => 'nullable|in:tunai,transfer'])['metode'] ?? null;
        $base = Due::where('dues.periode', $periode);

        return view('admin.dues.index', [
            'periode' => $periode,
            'dues' => (clone $base)->with('member')
                ->when($request->status, fn ($q, $s) => $q->where('dues.status', $s))
                ->when($metode, fn ($q, $value) => $q->where('dues.metode', $value))
                ->join('members', 'members.id', '=', 'dues.member_id')
                ->orderBy('members.nama_lengkap')->select('dues.*')
                ->paginate(20)->withQueryString(),
            'rekap' => (clone $base)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'rekapPengajuan' => (clone $base)->where('status', 'menunggu_verifikasi')->selectRaw('metode, COUNT(*) as total')->groupBy('metode')->pluck('total', 'metode'),
            'metode' => $metode,
        ]);
    }

    // Membuat tagihan untuk semua anggota aktif pada satu periode
    public function generate(Request $request)
    {
        $data = $request->validate([
            'periode' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'nominal' => 'required|integer|min:1000',
        ]);

        $dibuat = 0;
        Member::where('status', 'aktif')->each(function (Member $m) use ($data, &$dibuat) {
            $due = Due::firstOrCreate(['member_id' => $m->id, 'periode' => $data['periode']], ['nominal' => $data['nominal']]);
            $dibuat += $due->wasRecentlyCreated ? 1 : 0;
        });

        return redirect()->route('admin.dues.index', ['periode' => $data['periode']])
            ->with('status', "$dibuat tagihan iuran dibuat untuk periode {$data['periode']}.");
    }

    public function tunai(Due $due)
    {
        abort_if($due->status === 'lunas', 422, 'Iuran sudah lunas.');
        $due->update(['metode' => 'tunai']);
        return $this->lunaskan($due, 'Pembayaran tunai dicatat.');
    }

    public function verifikasi(Due $due)
    {
        if ($due->status === 'lunas') {
            return back()->with('status', 'Iuran ini sudah lunas dan tidak perlu diverifikasi ulang.');
        }

        if ($due->status !== 'menunggu_verifikasi') {
            return back()->withErrors(['iuran' => 'Iuran ini tidak sedang menunggu verifikasi. Muat ulang halaman untuk melihat status terbaru.']);
        }

        $pesan = $due->metode === 'tunai' ? 'Pembayaran tunai dikonfirmasi.' : 'Bukti transfer diverifikasi.';
        return $this->lunaskan($due, $pesan);
    }

    public function tolak(Due $due)
    {
        if ($due->status !== 'menunggu_verifikasi') {
            return back()->withErrors(['iuran' => 'Iuran ini tidak sedang menunggu verifikasi. Muat ulang halaman untuk melihat status terbaru.']);
        }

        if ($due->bukti_path) Storage::delete($due->bukti_path);
        $due->update(['status' => 'belum_bayar', 'metode' => null, 'bukti_path' => null]);
        return back()->with('status', 'Bukti pembayaran ditolak. Anggota dapat mengunggah ulang.');
    }

    // Bukti transfer bersifat privat: hanya pengurus yang boleh melihat
    public function bukti(Due $due)
    {
        abort_unless($due->bukti_path && Storage::exists($due->bukti_path), 404);
        return Storage::response($due->bukti_path);
    }

    private function lunaskan(Due $due, string $pesan)
    {
        $due->update(['status' => 'lunas', 'paid_at' => now(), 'verified_by' => auth()->id()]);

        // Catat kas masuk otomatis (idempoten)
        Transaction::firstOrCreate(
            ['due_id' => $due->id],
            ['tipe' => 'masuk', 'kategori' => 'iuran', 'jumlah' => $due->nominal, 'tanggal' => today(),
             'keterangan' => "Iuran {$due->periode} - {$due->member->nama_lengkap}", 'created_by' => auth()->id()]
        );

        return back()->with('status', $pesan);
    }
}
