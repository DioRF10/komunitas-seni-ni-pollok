@extends('layouts.panel')
@section('title', 'Keuangan')
@section('content')
<div class="grid w-full min-w-0 grid-cols-1 gap-3 sm:gap-5 md:grid-cols-3">
    <div class="card w-full min-w-0"><p class="text-sm text-ink/60">Kas masuk (sesuai filter)</p><p class="mt-1 break-words font-serif text-xl font-semibold text-emerald-700 sm:break-normal sm:text-2xl"><x-rupiah :nilai="$totalMasuk" /></p></div>
    <div class="card w-full min-w-0"><p class="text-sm text-ink/60">Kas keluar (sesuai filter)</p><p class="mt-1 break-words font-serif text-xl font-semibold text-bata sm:break-normal sm:text-2xl"><x-rupiah :nilai="$totalKeluar" /></p></div>
    <div class="card w-full min-w-0"><p class="text-sm text-ink/60">Saldo kas saat ini</p><p class="mt-1 break-words font-serif text-xl font-semibold sm:break-normal sm:text-2xl"><x-rupiah :nilai="$saldo" /></p></div>
</div>

<div class="mt-6 grid min-w-0 gap-5 lg:grid-cols-3">
    <form method="POST" action="{{ route('admin.finance.store') }}" class="card min-w-0 space-y-4">
        @csrf
        <h2 class="font-serif text-lg font-semibold">Catat transaksi</h2>
        <x-select name="tipe" label="Jenis" :options="['keluar' => 'Kas keluar', 'masuk' => 'Kas masuk']" />
        <x-select name="kategori" label="Kategori" :options="array_combine(['perlengkapan','konsumsi','transportasi','kebutuhan komunitas','donasi','lainnya'], ['Perlengkapan','Konsumsi','Transportasi','Kebutuhan komunitas','Donasi / pemasukan lain','Lainnya'])" />
        <x-input name="jumlah" label="Jumlah (Rp)" type="number" min="1" required />
        <x-input name="tanggal" label="Tanggal" type="date" :value="now()->format('Y-m-d')" required />
        <x-input name="keterangan" label="Keterangan" placeholder="mis. beli kain kostum" />
        <button class="btn btn-primary w-full">Simpan</button>
        <p class="text-xs text-ink/50">Iuran lunas dan pembayaran workshop tercatat otomatis sebagai kas masuk.</p>
    </form>

    <div class="min-w-0 lg:col-span-2">
        <form method="GET" class="mb-4 grid grid-cols-1 gap-3 sm:flex sm:flex-wrap sm:items-end">
            <x-select name="tipe" label="Jenis" :value="request('tipe')" kosong="Semua" :options="['masuk' => 'Kas masuk', 'keluar' => 'Kas keluar']" />
            <x-input name="dari" label="Dari" type="date" :value="request('dari')" />
            <x-input name="sampai" label="Sampai" type="date" :value="request('sampai')" />
            <button class="btn btn-outline w-full sm:w-auto">Filter</button>
        </form>
        <div class="card overflow-x-auto p-0">
            <table class="tbl">
                <thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th class="text-right">Jumlah</th><th></th></tr></thead>
                <tbody>
                @forelse($transactions as $t)
                    <tr>
                        <td class="whitespace-nowrap">{{ $t->tanggal->translatedFormat('d M Y') }}</td>
                        <td class="capitalize">{{ $t->kategori }}</td>
                        <td>{{ $t->keterangan ?? '-' }}</td>
                        <td class="whitespace-nowrap text-right font-semibold {{ $t->tipe === 'masuk' ? 'text-emerald-700' : 'text-bata' }}">{{ $t->tipe === 'masuk' ? '+' : '-' }} <x-rupiah :nilai="$t->jumlah" /></td>
                        <td class="text-right">
                            @unless($t->due_id || $t->workshop_registration_id)
                                <form method="POST" action="{{ route('admin.finance.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi ini?')">@csrf @method('DELETE')<button class="text-xs text-bata underline">Hapus</button></form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-ink/60">Belum ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $transactions->links() }}</div>
    </div>
</div>
@endsection
