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

<div class="mt-6 grid gap-5 md:grid-cols-3">
    <div class="card"><p class="text-sm text-ink/60">Kas masuk</p><p class="mt-1 font-serif text-2xl font-semibold text-emerald-700"><x-rupiah :nilai="$masuk" /></p></div>
    <div class="card"><p class="text-sm text-ink/60">Kas keluar</p><p class="mt-1 font-serif text-2xl font-semibold text-bata"><x-rupiah :nilai="$keluar" /></p></div>
    <div class="card"><p class="text-sm text-ink/60">Saldo kas</p><p class="mt-1 font-serif text-2xl font-semibold"><x-rupiah :nilai="$saldo" /></p></div>
</div>

<div class="card mt-6">
    <h2 class="font-serif text-xl font-semibold">Kegiatan terdekat</h2>
    <ul class="mt-4 divide-y divide-ink/5">
        @forelse($kegiatan as $k)
            <li class="flex items-center justify-between py-3 text-sm">
                <div><p class="font-semibold">{{ $k->judul }}</p><p class="text-ink/60">{{ ucfirst($k->jenis) }} &middot; {{ $k->lokasi }}</p></div>
                <a href="{{ route('admin.activities.attendance', $k) }}" class="text-ink/70 underline">{{ $k->tanggal->translatedFormat('d M Y') }}</a>
            </li>
        @empty
            <li class="py-3 text-sm text-ink/60">Belum ada kegiatan terjadwal.</li>
        @endforelse
    </ul>
</div>
@endsection
