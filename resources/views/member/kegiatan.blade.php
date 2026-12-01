@extends('layouts.public')
@section('title', 'Kegiatan & Latihan')
@section('hero') @include('publik._banner', ['judul' => 'Kegiatan Anggota', 'sub' => 'Lihat jadwal kegiatan, latihan, dan pengumuman komunitas.']) @endsection
@section('content')
<section class="mx-auto max-w-7xl px-5 pb-16 sm:px-6 lg:px-12">
<div class="space-y-4">
    @forelse($activities as $a)
        <div class="card">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gold">{{ $a->jenis }} &middot; {{ $a->tanggal->translatedFormat('l, d F Y') }}{{ $a->waktu_mulai ? ', '.substr($a->waktu_mulai, 0, 5) : '' }}</p>
                    <h3 class="font-serif text-xl font-semibold">{{ $a->judul }}</h3>
                    <p class="text-sm text-ink/60">{{ $a->lokasi }}</p>
                </div>
                @if(isset($kehadiran[$a->id]))<x-badge :status="$kehadiran[$a->id]" />@endif
            </div>
            @if($a->deskripsi)<p class="mt-3 text-sm text-ink/80">{{ $a->deskripsi }}</p>@endif
            @if($a->pengumuman)<p class="mt-3 rounded-xl bg-gold/15 p-3 text-sm"><strong>Pengumuman:</strong> {{ $a->pengumuman }}</p>@endif
        </div>
    @empty
        <p class="text-ink/60">Belum ada kegiatan.</p>
    @endforelse
</div>
<div class="mt-6">{{ $activities->links() }}</div>
</section>
@endsection
