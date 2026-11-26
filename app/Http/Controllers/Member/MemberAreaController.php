<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\{Activity, Due, Transaction};
use Illuminate\Http\Request;

class MemberAreaController extends Controller
{
    private function member() { return auth()->user()->member; }

    public function dashboard()
    {
        $m = $this->member();
        return view('member.dashboard', [
            'member' => $m,
            'iuranBelum' => $m->dues()->where('status', 'belum_bayar')->count(),
            'kegiatan' => Activity::whereDate('tanggal', '>=', today())->orderBy('tanggal')->take(5)->get(),
            'hadir' => $m->attendances()->where('status', 'hadir')->count(),
            'totalAbsen' => $m->attendances()->count(),
        ]);
    }

    public function iuran() { return view('member.iuran', ['dues' => $this->member()->dues()->orderByDesc('periode')->get()]); }

    // Anggota mengunggah bukti transfer
    public function bayar(Request $request, Due $due)
    {
        abort_unless($due->member_id === $this->member()->id, 403);
        abort_if($due->status === 'lunas', 422, 'Iuran ini sudah lunas.');
        $request->validate(['bukti' => 'required|image|max:2048']);

        $due->update([
            'bukti_path' => $request->file('bukti')->store('bukti-iuran'),
            'metode' => 'transfer', 'status' => 'menunggu_verifikasi',
        ]);
        return back()->with('status', 'Bukti pembayaran terkirim. Menunggu verifikasi pengurus.');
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
