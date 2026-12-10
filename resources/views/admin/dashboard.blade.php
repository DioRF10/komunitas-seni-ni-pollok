@extends('layouts.panel')
@section('title', 'Dashboard')
@section('content')
<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <div class="card"><p class="text-sm text-ink/60">Anggota aktif</p><p class="mt-1 font-serif text-3xl font-semibold">{{ $anggotaAktif }}</p>
        <p class="mt-1 text-xs text-ink/60">{{ $anggotaNonaktif }} nonaktif &middot; <a class="underline {{ $anggotaPending ? 'font-semibold text-bata' : '' }}" href="{{ route('admin.members.index', ['status' => 'pending']) }}">{{ $anggotaPending }} menunggu persetujuan</a></p></div>
    <div class="card"><p class="text-sm text-ink/60">Iuran {{ \Carbon\Carbon::createFromFormat('Y-m', $periode)->translatedFormat('F Y') }}</p><p class="mt-1 font-serif text-3xl font-semibold">{{ $iuranLunas }} <span class="text-base text-ink/50">lunas</span></p>
        <p class="mt-1 text-xs text-ink/60">{{ $iuranBelum }} belum lunas &middot; <a class="underline" href="{{ route('admin.dues.index') }}">{{ $menungguVerifikasi }} perlu verifikasi</a></p></div>
    <div class="card"><p class="text-sm text-ink/60">Workshop</p><p class="mt-1 font-serif text-3xl font-semibold">{{ $workshopLunas }} <span class="text-base text-ink/50">peserta lunas</span></p><p class="mt-1 text-xs text-ink/60">{{ $workshopPending }} menunggu pembayaran</p></div>
    <div class="card"><p class="text-sm text-ink/60">Rata-rata kehadiran</p><p class="mt-1 font-serif text-3xl font-semibold">{{ $persenHadir !== null ? $persenHadir.'%' : '-' }}</p><p class="mt-1 text-xs text-ink/60">dari seluruh sesi tercatat</p></div>
</div>

<div class="mt-5 grid w-full min-w-0 grid-cols-1 gap-3 sm:mt-6 sm:gap-5 md:grid-cols-3">
    <div class="card w-full min-w-0"><p class="text-sm text-ink/60">Kas masuk</p><p class="mt-1 break-words font-serif text-xl font-semibold text-emerald-700 sm:break-normal sm:text-2xl"><x-rupiah :nilai="$masuk" /></p></div>
    <div class="card w-full min-w-0"><p class="text-sm text-ink/60">Kas keluar</p><p class="mt-1 break-words font-serif text-xl font-semibold text-bata sm:break-normal sm:text-2xl"><x-rupiah :nilai="$keluar" /></p></div>
    <div class="card w-full min-w-0"><p class="text-sm text-ink/60">Saldo kas</p><p class="mt-1 break-words font-serif text-xl font-semibold sm:break-normal sm:text-2xl"><x-rupiah :nilai="$saldo" /></p></div>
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
