<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public const KATEGORI_KELUAR = ['perlengkapan', 'konsumsi', 'transportasi', 'kebutuhan komunitas', 'lainnya'];
    public const KATEGORI_MASUK = ['iuran', 'workshop', 'donasi', 'lainnya'];

    public function index(Request $request)
    {
        $q = Transaction::query()
            ->when($request->tipe, fn ($q, $v) => $q->where('tipe', $v))
            ->when($request->dari, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($request->sampai, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v));

        return view('admin.finance.index', [
            'transactions' => (clone $q)->orderByDesc('tanggal')->orderByDesc('id')->paginate(15)->withQueryString(),
            'totalMasuk' => (clone $q)->where('tipe', 'masuk')->sum('jumlah'),
            'totalKeluar' => (clone $q)->where('tipe', 'keluar')->sum('jumlah'),
            'saldo' => Transaction::saldo(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tipe' => 'required|in:masuk,keluar',
            'kategori' => 'required|string|max:50',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date|before_or_equal:today',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'tanggal.before_or_equal' => 'Tanggal transaksi tidak boleh melebihi tanggal hari ini.',
        ]);

        Transaction::create($data + ['created_by' => auth()->id()]);
        return back()->with('status', 'Transaksi dicatat.');
    }

    public function destroy(Transaction $transaction)
    {
        abort_if($transaction->due_id || $transaction->workshop_registration_id, 422, 'Transaksi otomatis tidak dapat dihapus.');
        $transaction->delete();
        return back()->with('status', 'Transaksi dihapus.');
    }
}
