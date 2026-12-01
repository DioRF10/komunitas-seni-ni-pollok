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
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-bata/20 bg-bata/5 px-4 py-3 text-sm text-bata" role="alert">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif
    <form method="GET" action="{{ route('galeri') }}" class="mb-6 flex flex-wrap items-end gap-3 rounded-2xl border border-ink/10 bg-white/40 p-4">
        <div>
            <label for="dari" class="mb-1 block text-xs font-medium text-ink/70">Dari tanggal</label>
            <input id="dari" type="date" name="dari" value="{{ $dari }}" class="rounded-xl border border-ink/15 bg-white px-3 py-2 text-sm text-ink focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
        </div>
        <div>
            <label for="sampai" class="mb-1 block text-xs font-medium text-ink/70">Sampai tanggal</label>
            <input id="sampai" type="date" name="sampai" value="{{ $sampai }}" class="rounded-xl border border-ink/15 bg-white px-3 py-2 text-sm text-ink focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
        </div>
        <button class="btn btn-primary">Filter tanggal</button>
        @if($dari || $sampai)
            <a href="{{ route('galeri') }}" class="btn btn-outline">Reset</a>
        @endif
    </form>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($items as $g)
            <article class="group">
                <div class="relative overflow-hidden rounded-2xl">
                    @if($g->tipe === 'foto' && $g->url)
                        <button type="button" class="block w-full cursor-zoom-in" aria-label="Perbesar foto dokumentasi" @click="$dispatch('open-image', { src: $el.querySelector('img').currentSrc, alt: $el.querySelector('img').alt })">
                            <img src="{{ $g->url }}" alt="{{ $g->judul }}" loading="lazy" class="block h-auto w-full">
                        </button>
                    @elseif($g->url)
                        <video src="{{ $g->url }}" controls preload="metadata" class="block h-auto w-full bg-ink" aria-label="Video {{ $g->judul }}"></video>
                    @else
                        <a href="{{ $g->video_url }}" target="_blank" rel="noopener" class="flex aspect-video items-center justify-center bg-ink text-sm font-semibold text-white" aria-label="Tonton video dokumentasi">
                            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white/15 text-xl" aria-hidden="true">&#9654;</span>
                        </a>
                    @endif
                    <time datetime="{{ $g->created_at?->toDateString() }}" class="absolute left-2 top-2 inline-flex items-center gap-1.5 rounded-full bg-cream/90 px-2 py-1 text-[10px] font-medium text-ink shadow-sm backdrop-blur-sm sm:text-xs">
                        <svg class="h-3 w-3 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>
                        {{ $g->created_at?->translatedFormat('j F Y') ?? 'Tanggal tidak tersedia' }}
                    </time>
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 via-black/50 to-transparent px-4 pb-4 pt-12 text-white">
                        <h2 class="line-clamp-2 font-serif text-base font-semibold leading-snug sm:text-lg">{{ $g->judul }}</h2>
                        @if($g->deskripsi)<p class="mt-1 line-clamp-3 text-xs leading-relaxed text-white/85 sm:text-sm">{{ $g->deskripsi }}</p>@endif
                    </div>
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-2xl border border-peach bg-white/30 px-5 py-8 text-center text-ink/65">{{ $dari || $sampai ? 'Tidak ada dokumentasi pada rentang tanggal tersebut.' : 'Belum ada dokumentasi.' }}</p>
        @endforelse
    </div>
    @if($items->hasPages())
        <div class="mt-8 flex justify-center">{{ $items->onEachSide(1)->links() }}</div>
    @endif
</div>
</section>
@endsection
