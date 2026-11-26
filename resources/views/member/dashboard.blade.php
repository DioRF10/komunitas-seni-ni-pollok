@extends('layouts.panel')
@section('title', 'Beranda')
@section('content')
<div class="grid gap-5 md:grid-cols-3">
    <div class="card"><p class="text-sm text-ink/60">Nama</p><p class="mt-1 font-serif text-xl font-semibold">{{ $member->nama_lengkap }}</p><div class="mt-2"><x-badge :status="$member->status" /></div></div>
    <div class="card"><p class="text-sm text-ink/60">Iuran belum dibayar</p><p class="mt-1 font-serif text-3xl font-semibold">{{ $iuranBelum }}</p><a href="{{ route('member.iuran') }}" class="mt-2 inline-block text-sm font-semibold underline">Lihat iuran</a></div>
    <div class="card"><p class="text-sm text-ink/60">Kehadiran</p><p class="mt-1 font-serif text-3xl font-semibold">{{ $hadir }}<span class="text-lg text-ink/50"> / {{ $totalAbsen }}</span></p><p class="mt-1 text-sm text-ink/60">sesi dihadiri</p></div>
</div>
<div class="card mt-6">
    <h2 class="font-serif text-xl font-semibold">Kegiatan terdekat</h2>
    <ul class="mt-4 divide-y divide-ink/5">
        @forelse($kegiatan as $k)
            <li class="flex items-center justify-between py-3 text-sm">
                <div><p class="font-semibold">{{ $k->judul }}</p><p class="text-ink/60">{{ $k->lokasi }}</p></div>
                <p class="text-ink/70">{{ $k->tanggal->translatedFormat('d M Y') }}{{ $k->waktu_mulai ? ', '.substr($k->waktu_mulai, 0, 5) : '' }}</p>
            </li>
        @empty
            <li class="py-3 text-sm text-ink/60">Belum ada jadwal kegiatan.</li>
        @endforelse
    </ul>
</div>
@endsection
