@extends('layouts.public')
@section('title', 'Dokumentasi - Ni Pollok')
@section('hero')
    <section class="bg-cream pb-7 pt-28 md:pt-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-12">
            <span class="garis-emas"></span>
            <h1 class="font-serif text-4xl font-semibold md:text-5xl">Dokumentasi</h1>
            <p class="mt-3 max-w-2xl text-ink/70">Foto dan video kegiatan serta penampilan Ni Pollok.</p>
        </div>
    </section>
@endsection
@section('content')
<section class="bg-cream pb-2 pt-0">
<div class="mx-auto max-w-7xl px-6 lg:px-12">
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($items as $g)
            @php
                $kategori = $g->event_id ? 'Penampilan' : ($g->workshop_id ? 'Workshop' : ($g->activity_id ? 'Kegiatan' : 'Dokumentasi'));
            @endphp
            <article class="group overflow-hidden rounded-2xl border border-ink/10 bg-white/25 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
                @if($g->tipe === 'foto' && $g->url)
                    <img src="{{ $g->url }}" alt="{{ $g->judul }}" loading="lazy" class="h-40 w-full object-cover sm:h-[152px]">
                @elseif($g->url)
                    <video src="{{ $g->url }}" controls preload="metadata" class="h-40 w-full bg-ink object-cover sm:h-[152px]" aria-label="Video {{ $g->judul }}"></video>
                @else
                    <a href="{{ $g->video_url }}" target="_blank" rel="noopener" class="flex h-40 items-center justify-center bg-ink text-sm font-semibold text-white sm:h-[152px]" aria-label="Tonton {{ $g->judul }}">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white/15 text-xl" aria-hidden="true">&#9654;</span>
                    </a>
                @endif
                <div class="px-4 pb-4 pt-3">
                    <div class="flex items-center justify-between gap-3">
                        <p class="inline-flex items-center gap-2 text-xs text-ink/65 sm:text-sm">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>
                            {{ $g->created_at?->translatedFormat('j F Y') ?? 'Tanggal tidak tersedia' }}
                        </p>
                        <span class="shrink-0 rounded-full bg-peach px-2.5 py-1 text-[11px] font-medium text-ink/80">{{ $kategori }}</span>
                    </div>
                    <h2 class="mt-1.5 line-clamp-2 font-serif text-base font-semibold leading-snug text-ink">{{ $g->judul }}</h2>
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-2xl border border-peach bg-white/30 px-5 py-8 text-center text-ink/65">Belum ada dokumentasi.</p>
        @endforelse
    </div>
    @if($items->hasPages())
        <div class="mt-8 flex justify-center">{{ $items->onEachSide(1)->links() }}</div>
    @endif
</div>
</section>
@endsection
