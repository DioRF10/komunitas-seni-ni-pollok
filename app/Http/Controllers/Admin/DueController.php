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
        $base = Due::where('dues.periode', $periode);

        return view('admin.dues.index', [
            'periode' => $periode,
            'dues' => (clone $base)->with('member')
                ->when($request->status, fn ($q, $s) => $q->where('dues.status', $s))
                ->join('members', 'members.id', '=', 'dues.member_id')
                ->orderBy('members.nama_lengkap')->select('dues.*')
                ->paginate(20)->withQueryString(),
            'rekap' => (clone $base)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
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
        abort_unless($due->status === 'menunggu_verifikasi', 422);
        return $this->lunaskan($due, 'Pembayaran diverifikasi.');
    }

    public function tolak(Due $due)
    {
        abort_unless($due->status === 'menunggu_verifikasi', 422);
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
