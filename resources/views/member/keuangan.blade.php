@extends('layouts.public')
@section('title', 'Keuangan Komunitas')
@section('hero')
<section class="overflow-hidden bg-cream pb-12 pt-32 md:pt-36">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <span class="garis-emas"></span>
        <h1 class="font-serif text-4xl font-semibold md:text-5xl">Keuangan Komunitas</h1>
        <p class="mt-3 max-w-2xl text-ink/70">Ringkasan kas komunitas untuk transparansi bersama.</p>
    </div>
</section>
@endsection
@section('content')
<section class="bg-cream pb-16">
    <div class="mx-auto max-w-7xl space-y-5 px-5 sm:px-6 lg:px-12">
        <form method="GET" action="{{ route('member.keuangan') }}" class="flex flex-col gap-3 border-b border-peach/70 pb-5 sm:flex-row sm:items-end">
            <div class="w-full sm:max-w-xs">
                <label for="periode" class="mb-1 block text-sm font-medium text-ink">Periode</label>
                <input id="periode" name="periode" type="month" value="{{ $periode === 'all' ? now()->format('Y-m') : $periode }}" class="w-full rounded-xl border border-peach bg-white/70 px-4 py-2.5 text-sm text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/20">
            </div>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <button class="btn btn-primary w-full sm:w-auto">Terapkan</button>
                <a href="{{ route('member.keuangan', ['periode' => 'all']) }}" class="btn btn-outline w-full sm:w-auto">Semua Periode</a>
            </div>
        </form>

        <div class="grid gap-3 md:grid-cols-3">
            <article class="flex min-h-24 items-center gap-4 rounded-2xl border border-peach/80 border-l-4 border-l-emerald-600 bg-white/80 px-4 py-4 shadow-sm sm:px-5">
                <svg class="h-7 w-7 shrink-0 text-emerald-700" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18m-5 5h2m-9-12 8-1"/></svg>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-medium text-ink/60">Kas Masuk</p>
                    <p class="mt-0.5 font-serif text-xl font-bold text-emerald-700 sm:text-2xl"><x-rupiah :nilai="$masuk" /></p>
                </div>
                <svg class="h-5 w-5 shrink-0 text-emerald-700/70" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4 16 6-6 4 4 6-7m-5 0h5v5"/></svg>
            </article>
            <article class="flex min-h-24 items-center gap-4 rounded-2xl border border-peach/80 border-l-4 border-l-red-500 bg-white/80 px-4 py-4 shadow-sm sm:px-5">
                <svg class="h-7 w-7 shrink-0 text-red-600" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18m-5 5h2m-9-12 8-1"/></svg>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-medium text-ink/60">Kas Keluar</p>
                    <p class="mt-0.5 font-serif text-xl font-bold text-red-600 sm:text-2xl"><x-rupiah :nilai="$keluar" /></p>
                </div>
                <svg class="h-5 w-5 shrink-0 text-red-500/70" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4 8 6 6 4-4 6 7m-5 0h5v-5"/></svg>
            </article>
            <article class="flex min-h-24 items-center gap-4 rounded-2xl border border-peach/80 border-l-4 border-l-gold bg-white/80 px-4 py-4 shadow-sm sm:px-5">
                <svg class="h-7 w-7 shrink-0 text-gold" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><ellipse cx="12" cy="6" rx="7" ry="3"/><path stroke-linecap="round" d="M5 6v4c0 1.7 3.1 3 7 3s7-1.3 7-3V6m-14 4v4c0 1.7 3.1 3 7 3s7-1.3 7-3v-4"/></svg>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-medium text-ink/60">Saldo Kas</p>
                    <p class="mt-0.5 font-serif text-xl font-bold text-ink sm:text-2xl"><x-rupiah :nilai="$saldo" /></p>
                </div>
                <svg class="h-5 w-5 shrink-0 text-gold/70" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="2"/><path stroke-linecap="round" d="M3 10h18m-5 5h2"/></svg>
            </article>
        </div>

        <section class="overflow-hidden rounded-2xl border border-peach/80 bg-white/85 shadow-sm">
            <div class="flex items-center gap-3 border-b border-peach/70 px-4 py-3.5 sm:px-5">
                <svg class="h-5 w-5 shrink-0 text-ink/75" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"/><path stroke-linecap="round" d="M8 8h8m-8 4h8m-8 4h5"/></svg>
                <h2 class="font-serif text-lg font-semibold">Penggunaan Dana</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="tbl min-w-full">
                    <thead><tr><th>Kategori</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                    @forelse($penggunaan as $p)
                        <tr><td class="capitalize">{{ $p->kategori }}</td><td class="text-right font-semibold"><x-rupiah :nilai="$p->total" /></td></tr>
                    @empty
                        <tr>
                            <td colspan="2" class="!border-0 px-4 py-8 text-center sm:py-10">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center text-gold/75" aria-hidden="true">
                                    <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 32 32"><rect x="6" y="4" width="18" height="22" rx="2"/><path stroke-linecap="round" d="M10 10h10m-10 4h7m-7 4h4"/><circle cx="23" cy="22" r="6" fill="white"/><path stroke-linecap="round" d="m27.5 26.5 3 3"/></svg>
                                </div>
                                <p class="mt-2 text-sm text-ink/55">Belum ada pengeluaran.</p>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</section>
@endsection
