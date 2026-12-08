<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Due;
use App\Models\Transaction;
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

    public function kegiatan()
    {
        return view('member.kegiatan', [
            'activities' => Activity::orderByDesc('tanggal')->paginate(10),
            'kehadiran' => $this->member()->attendances()->pluck('status', 'activity_id'),
        ]);
    }

    // Ringkasan keuangan (transparansi) - tanpa detail transaksi
    public function keuangan()
    {
        return view('member.keuangan', [
            'masuk' => Transaction::where('tipe', 'masuk')->sum('jumlah'),
            'keluar' => Transaction::where('tipe', 'keluar')->sum('jumlah'),
            'saldo' => Transaction::saldo(),
            'penggunaan' => Transaction::where('tipe', 'keluar')->selectRaw('kategori, SUM(jumlah) as total')->groupBy('kategori')->get(),
        ]);
    }
}
