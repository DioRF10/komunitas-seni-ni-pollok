@extends('layouts.panel')
@section('title', 'Dashboard')
@section('subtitle', 'Pantau ringkasan anggota, iuran, keuangan, workshop, dan kegiatan komunitas.')
@section('content')
<div class="grid gap-3 sm:grid-cols-2 sm:gap-5 xl:grid-cols-4">
    <article class="flex min-h-28 min-w-0 items-start gap-4 rounded-2xl border border-peach/80 border-l-4 border-l-gold bg-white/80 px-4 py-4 shadow-sm sm:px-5">
        <svg class="mt-1 h-7 w-7 shrink-0 text-gold" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m13-11a3 3 0 1 1 0 6m3 5v-1.5a3.5 3.5 0 0 0-2.5-3.35M10 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/></svg>
        <div class="min-w-0"><p class="text-xs font-medium text-ink/60">Anggota Aktif</p><p class="mt-0.5 font-serif text-2xl font-bold text-ink">{{ $anggotaAktif }}</p><p class="mt-1 text-xs text-ink/60">{{ $anggotaNonaktif }} nonaktif &middot; <a class="underline {{ $anggotaPending ? 'font-semibold text-bata' : 'text-ink/60' }}" href="{{ route('admin.members.index', ['status' => 'pending']) }}">{{ $anggotaPending }} menunggu persetujuan</a></p></div>
    </article>
    <article class="flex min-h-28 min-w-0 items-start gap-4 rounded-2xl border border-peach/80 border-l-4 border-l-gold bg-white/80 px-4 py-4 shadow-sm sm:px-5">
        <svg class="mt-1 h-7 w-7 shrink-0 text-gold" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path stroke-linecap="round" d="M8 7h8M8 11h8m-8 4h3m2 3h3"/></svg>
        <div class="min-w-0"><p class="text-xs font-medium text-ink/60">Iuran {{ \Carbon\Carbon::createFromFormat('Y-m', $periode)->translatedFormat('F Y') }}</p><p class="mt-0.5 font-serif text-2xl font-bold text-ink">{{ $iuranLunas }} <span class="text-sm font-semibold text-ink/50">lunas</span></p><p class="mt-1 text-xs text-ink/60">{{ $iuranBelum }} belum lunas &middot; <a class="underline {{ $menungguVerifikasi ? 'font-semibold text-bata' : 'text-ink/60' }}" href="{{ route('admin.dues.index') }}">{{ $menungguVerifikasi }} perlu verifikasi</a></p></div>
    </article>
    <article class="flex min-h-28 min-w-0 items-start gap-4 rounded-2xl border border-peach/80 border-l-4 border-l-gold bg-white/80 px-4 py-4 shadow-sm sm:px-5">
        <svg class="mt-1 h-7 w-7 shrink-0 text-gold" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 2.2 2.1 3-.2.9 2.9 2.6 1.5-1.1 2.8 1.1 2.8-2.6 1.5-.9 2.9-3-.2L12 21l-2.2-2.1-3 .2-.9-2.9-2.6-1.5 1.1-2.8-1.1-2.8 2.6-1.5.9-2.9 3 .2L12 3Z"/><circle cx="12" cy="12" r="3"/></svg>
        <div class="min-w-0"><p class="text-xs font-medium text-ink/60">Workshop</p><p class="mt-0.5 font-serif text-2xl font-bold text-ink">{{ $workshopLunas }} <span class="text-sm font-semibold text-ink/50">peserta lunas</span></p><p class="mt-1 text-xs {{ $workshopPending ? 'font-semibold text-bata' : 'text-ink/60' }}">{{ $workshopPending }} menunggu pembayaran</p></div>
    </article>
    <article class="flex min-h-28 min-w-0 items-start gap-4 rounded-2xl border border-peach/80 border-l-4 border-l-gold bg-white/80 px-4 py-4 shadow-sm sm:px-5">
        <svg class="mt-1 h-7 w-7 shrink-0 text-gold" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4m8-4v4M3.5 10h17m-11 5 2 2 4-4"/></svg>
        <div class="min-w-0"><p class="text-xs font-medium text-ink/60">Rata-rata Kehadiran</p><p class="mt-0.5 font-serif text-2xl font-bold text-ink">{{ $persenHadir !== null ? $persenHadir.'%' : '-' }}</p><p class="mt-1 text-xs text-ink/60">dari seluruh sesi tercatat</p></div>
    </article>
</div>

<div class="mt-5 grid w-full min-w-0 grid-cols-1 gap-3 sm:mt-6 sm:gap-5 md:grid-cols-3">
    <article class="flex min-h-24 w-full min-w-0 items-center gap-4 rounded-2xl border border-peach/80 border-l-4 border-l-emerald-600 bg-white/80 px-4 py-4 shadow-sm sm:px-5">
        <svg class="h-7 w-7 shrink-0 text-emerald-700" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18m-5 5h2m-9-12 8-1"/></svg>
        <div class="min-w-0 flex-1"><p class="text-xs font-medium text-ink/60">Kas Masuk</p><p class="mt-0.5 break-words font-serif text-xl font-bold text-emerald-700 sm:break-normal sm:text-2xl"><x-rupiah :nilai="$masuk" /></p></div>
        <svg class="h-5 w-5 shrink-0 text-emerald-700/70" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4 16 6-6 4 4 6-7m-5 0h5v5"/></svg>
    </article>
    <article class="flex min-h-24 w-full min-w-0 items-center gap-4 rounded-2xl border border-peach/80 border-l-4 border-l-red-500 bg-white/80 px-4 py-4 shadow-sm sm:px-5">
        <svg class="h-7 w-7 shrink-0 text-red-600" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18m-5 5h2m-9-12 8-1"/></svg>
        <div class="min-w-0 flex-1"><p class="text-xs font-medium text-ink/60">Kas Keluar</p><p class="mt-0.5 break-words font-serif text-xl font-bold text-red-600 sm:break-normal sm:text-2xl"><x-rupiah :nilai="$keluar" /></p></div>
        <svg class="h-5 w-5 shrink-0 text-red-500/70" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4 8 6 6 4-4 6 7m-5 0h5v-5"/></svg>
    </article>
    <article class="flex min-h-24 w-full min-w-0 items-center gap-4 rounded-2xl border border-peach/80 border-l-4 border-l-gold bg-white/80 px-4 py-4 shadow-sm sm:px-5">
        <svg class="h-7 w-7 shrink-0 text-gold" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><ellipse cx="12" cy="6" rx="7" ry="3"/><path stroke-linecap="round" d="M5 6v4c0 1.7 3.1 3 7 3s7-1.3 7-3V6m-14 4v4c0 1.7 3.1 3 7 3s7-1.3 7-3v-4"/></svg>
        <div class="min-w-0 flex-1"><p class="text-xs font-medium text-ink/60">Saldo Kas</p><p class="mt-0.5 break-words font-serif text-xl font-bold text-ink sm:break-normal sm:text-2xl"><x-rupiah :nilai="$saldo" /></p></div>
        <svg class="h-5 w-5 shrink-0 text-gold/70" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="2"/><path stroke-linecap="round" d="M3 10h18m-5 5h2"/></svg>
    </article>
</div>

<div class="card mt-6">
    <h2 class="font-serif text-xl font-semibold">Kegiatan terdekat</h2>
    <ul class="mt-4 divide-y divide-ink/5">
        @forelse($kegiatan as $k)
            <li class="flex flex-col gap-2 py-3 text-sm sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0"><p class="break-words font-semibold">{{ $k->judul }}</p><p class="break-words text-ink/60">{{ ucfirst($k->jenis) }} &middot; {{ $k->lokasi }}</p></div>
                <a href="{{ route('admin.activities.attendance', $k) }}" class="shrink-0 text-ink/70 underline">{{ $k->tanggal->translatedFormat('d M Y') }}</a>
            </li>
        @empty
            <li class="py-3 text-sm text-ink/60">Belum ada kegiatan terjadwal.</li>
        @endforelse
    </ul>
</div>
@endsection
