@extends('layouts.panel')
@section('title', 'Keuangan')
@section('subtitle', 'Catat transaksi dan pantau pemasukan, pengeluaran, serta saldo kas komunitas.')
@section('content')
<div class="grid w-full min-w-0 grid-cols-1 gap-3 sm:gap-5 md:grid-cols-3">
    <article class="flex min-h-24 w-full min-w-0 items-center gap-4 rounded-2xl border border-peach/80 border-l-4 border-l-emerald-600 bg-white/80 px-4 py-4 shadow-sm sm:px-5">
        <svg class="h-7 w-7 shrink-0 text-emerald-700" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18m-5 5h2m-9-12 8-1"/></svg>
        <div class="min-w-0 flex-1"><p class="text-xs font-medium text-ink/60">Kas Masuk</p><p class="mt-0.5 break-words font-serif text-xl font-bold text-emerald-700 sm:break-normal sm:text-2xl"><x-rupiah :nilai="$totalMasuk" /></p></div>
        <svg class="h-5 w-5 shrink-0 text-emerald-700/70" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4 16 6-6 4 4 6-7m-5 0h5v5"/></svg>
    </article>
    <article class="flex min-h-24 w-full min-w-0 items-center gap-4 rounded-2xl border border-peach/80 border-l-4 border-l-red-500 bg-white/80 px-4 py-4 shadow-sm sm:px-5">
        <svg class="h-7 w-7 shrink-0 text-red-600" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18m-5 5h2m-9-12 8-1"/></svg>
        <div class="min-w-0 flex-1"><p class="text-xs font-medium text-ink/60">Kas Keluar</p><p class="mt-0.5 break-words font-serif text-xl font-bold text-red-600 sm:break-normal sm:text-2xl"><x-rupiah :nilai="$totalKeluar" /></p></div>
        <svg class="h-5 w-5 shrink-0 text-red-500/70" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4 8 6 6 4-4 6 7m-5 0h5v-5"/></svg>
    </article>
    <article class="flex min-h-24 w-full min-w-0 items-center gap-4 rounded-2xl border border-peach/80 border-l-4 border-l-gold bg-white/80 px-4 py-4 shadow-sm sm:px-5">
        <svg class="h-7 w-7 shrink-0 text-gold" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><ellipse cx="12" cy="6" rx="7" ry="3"/><path stroke-linecap="round" d="M5 6v4c0 1.7 3.1 3 7 3s7-1.3 7-3V6m-14 4v4c0 1.7 3.1 3 7 3s7-1.3 7-3v-4"/></svg>
        <div class="min-w-0 flex-1"><p class="text-xs font-medium text-ink/60">Saldo Kas</p><p class="mt-0.5 break-words font-serif text-xl font-bold text-ink sm:break-normal sm:text-2xl"><x-rupiah :nilai="$saldo" /></p></div>
        <svg class="h-5 w-5 shrink-0 text-gold/70" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="2"/><path stroke-linecap="round" d="M3 10h18m-5 5h2"/></svg>
    </article>
</div>

<div class="mt-6 grid min-w-0 gap-5 lg:grid-cols-3">
    <form method="POST" action="{{ route('admin.finance.store') }}" class="card min-w-0 space-y-4">
        @csrf
        <h2 class="font-serif text-lg font-semibold">Catat transaksi</h2>
        <x-select name="tipe" label="Jenis" :options="['keluar' => 'Kas keluar', 'masuk' => 'Kas masuk']" />
        <x-select name="kategori" label="Kategori" :options="array_combine(['perlengkapan','konsumsi','transportasi','kebutuhan komunitas','donasi','lainnya'], ['Perlengkapan','Konsumsi','Transportasi','Kebutuhan komunitas','Donasi / pemasukan lain','Lainnya'])" />
        <x-input name="jumlah" label="Jumlah (Rp)" type="number" min="1" required />
        <x-input name="tanggal" label="Tanggal" type="date" :value="now()->format('Y-m-d')" :max="now()->format('Y-m-d')" required />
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
