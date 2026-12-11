@extends('layouts.panel')
@section('title', 'Beranda')
@section('subtitle', 'Lihat ringkasan keanggotaan, iuran, kehadiran, dan kegiatan terdekat.')
@section('content')
<div class="grid min-w-0 gap-3 sm:gap-5 md:grid-cols-3">
    <div class="card min-w-0"><p class="text-sm text-ink/60">Nama</p><p class="mt-1 break-words font-serif text-xl font-semibold">{{ $member->nama_lengkap }}</p><div class="mt-2"><x-badge :status="$member->status" /></div></div>
    <div class="card"><p class="text-sm text-ink/60">Iuran belum dibayar</p><p class="mt-1 font-serif text-3xl font-semibold">{{ $iuranBelum }}</p><a href="{{ route('member.iuran') }}" class="mt-2 inline-block text-sm font-semibold underline">Lihat iuran</a></div>
    <div class="card"><p class="text-sm text-ink/60">Kehadiran</p><p class="mt-1 font-serif text-3xl font-semibold">{{ $hadir }}<span class="text-lg text-ink/50"> / {{ $totalAbsen }}</span></p><p class="mt-1 text-sm text-ink/60">sesi dihadiri</p></div>
</div>
<div class="card mt-5 sm:mt-6">
    <h2 class="font-serif text-xl font-semibold">Kegiatan terdekat</h2>
    <ul class="mt-4 divide-y divide-ink/5">
        @forelse($kegiatan as $k)
            <li class="flex min-w-0 flex-col gap-1.5 py-3 text-sm sm:flex-row sm:items-center sm:justify-between sm:gap-3">
                <div class="min-w-0"><p class="break-words font-semibold">{{ $k->judul }}</p><p class="break-words text-ink/60">{{ $k->lokasi }}</p></div>
                <p class="shrink-0 text-ink/70">{{ $k->tanggal->translatedFormat('d M Y') }}{{ $k->waktu_mulai ? ', '.substr($k->waktu_mulai, 0, 5) : '' }}</p>
            </li>
        @empty
            <li class="py-3 text-sm text-ink/60">Belum ada jadwal kegiatan.</li>
        @endforelse
    </ul>
</div>
@endsection
