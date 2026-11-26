@extends('layouts.panel')
@section('title', 'Keuangan Komunitas')
@section('content')
<div class="grid gap-5 md:grid-cols-3">
    <div class="card"><p class="text-sm text-ink/60">Kas masuk</p><p class="mt-1 font-serif text-2xl font-semibold text-emerald-700"><x-rupiah :nilai="$masuk" /></p></div>
    <div class="card"><p class="text-sm text-ink/60">Kas keluar</p><p class="mt-1 font-serif text-2xl font-semibold text-bata"><x-rupiah :nilai="$keluar" /></p></div>
    <div class="card"><p class="text-sm text-ink/60">Saldo kas</p><p class="mt-1 font-serif text-2xl font-semibold"><x-rupiah :nilai="$saldo" /></p></div>
</div>
<div class="card mt-6 overflow-x-auto p-0">
    <div class="px-6 pt-6"><h2 class="font-serif text-xl font-semibold">Penggunaan dana</h2></div>
    <table class="tbl mt-4">
        <thead><tr><th>Kategori</th><th class="text-right">Total</th></tr></thead>
        <tbody>
        @forelse($penggunaan as $p)
            <tr><td class="capitalize">{{ $p->kategori }}</td><td class="text-right"><x-rupiah :nilai="$p->total" /></td></tr>
        @empty
            <tr><td colspan="2" class="py-6 text-center text-ink/60">Belum ada pengeluaran.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
