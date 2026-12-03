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
<section class="bg-cream pb-12 pt-0">
<div class="mx-auto max-w-7xl px-6 lg:px-12">
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-bata/20 bg-bata/5 px-4 py-3 text-sm text-bata" role="alert">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif
    <form method="GET" action="{{ route('galeri') }}" class="mb-8 rounded-2xl border border-ink/10 bg-white p-4 shadow-sm sm:p-5">
        <div class="grid gap-4 lg:grid-cols-[minmax(220px,1.5fr)_repeat(3,minmax(145px,1fr))_auto] lg:items-end">
            <div>
                <label for="q" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-ink/60">Cari dokumentasi</label>
                <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau keterangan" class="w-full rounded-xl border border-ink/15 bg-cream/50 px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/40 focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
            </div>
            <div>
                <label for="tipe" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-ink/60">Jenis dokumentasi</label>
                <select id="tipe" name="tipe" class="w-full rounded-xl border border-ink/15 bg-cream/50 px-3.5 py-2.5 text-sm text-ink focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
                    <option value="">Semua jenis</option><option value="foto" @selected($tipe === 'foto')>Foto</option><option value="video" @selected($tipe === 'video')>Video</option>
                </select>
            </div>
            <div>
                <label for="dari" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-ink/60">Dari tanggal</label>
                <input id="dari" type="date" name="dari" value="{{ $dari }}" class="w-full rounded-xl border border-ink/15 bg-cream/50 px-3 py-2.5 text-sm text-ink focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
            </div>
            <div>
                <label for="sampai" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-ink/60">Sampai tanggal</label>
                <input id="sampai" type="date" name="sampai" value="{{ $sampai }}" class="w-full rounded-xl border border-ink/15 bg-cream/50 px-3 py-2.5 text-sm text-ink focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
            </div>
            <div class="flex gap-2 lg:flex-col">
                <button class="btn btn-primary flex-1">Terapkan</button>
                @if($q || $tipe || $dari || $sampai)<a href="{{ route('galeri') }}" class="btn btn-outline flex-1 text-center">Reset</a>@endif
            </div>
        </div>
    </form>
    <div class="mb-4 flex items-center justify-between text-sm text-ink/60"><p>{{ $items->total() }} dokumentasi ditemukan</p></div>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($items as $g)
            <article class="overflow-hidden rounded-2xl border border-ink/10 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md" x-data="{ photos: @js($g->photos), current: 0, next() { this.current = (this.current + 1) % this.photos.length }, prev() { this.current = (this.current - 1 + this.photos.length) % this.photos.length } }">
                <div class="relative aspect-[4/3] overflow-hidden bg-ink/5">
                    @if($g->tipe === 'foto' && $g->photos)
                        <button type="button" class="block h-full w-full cursor-zoom-in" aria-label="Perbesar foto dokumentasi" @click="$dispatch('open-image', { src: photos[current], alt: @js($g->judul) })">
                            <img :src="photos[current]" alt="{{ $g->judul }}" loading="lazy" class="h-full w-full object-cover transition duration-500">
                        </button>
                        @if(count($g->photos) > 1)
                            <button type="button" @click.stop="prev()" aria-label="Foto sebelumnya" class="absolute left-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-ink/55 text-xl text-white backdrop-blur hover:bg-ink/75">‹</button>
                            <button type="button" @click.stop="next()" aria-label="Foto berikutnya" class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-ink/55 text-xl text-white backdrop-blur hover:bg-ink/75">›</button>
                            <span class="absolute right-3 top-3 rounded-full bg-ink/65 px-2.5 py-1 text-xs font-medium text-white" x-text="`${current + 1} / ${photos.length}`"></span>
                            <div class="absolute bottom-3 left-0 right-0 flex justify-center gap-1.5">
                                @foreach($g->photos as $index => $photo)<button type="button" @click.stop="current = {{ $index }}" aria-label="Lihat foto {{ $index + 1 }}" class="h-1.5 rounded-full transition-all" :class="current === {{ $index }} ? 'w-5 bg-white' : 'w-1.5 bg-white/60'"></button>@endforeach
                            </div>
                        @endif
                    @elseif($g->url)
                        <video src="{{ $g->url }}" controls preload="metadata" class="h-full w-full bg-ink object-contain" aria-label="Video {{ $g->judul }}"></video>
                    @else
                        <a href="{{ $g->video_url }}" target="_blank" rel="noopener" class="flex h-full items-center justify-center bg-ink text-sm font-semibold text-white" aria-label="Tonton video dokumentasi"><span class="flex h-14 w-14 items-center justify-center rounded-full bg-white/15 text-2xl" aria-hidden="true">&#9654;</span></a>
                    @endif
                    <time datetime="{{ $g->created_at?->toDateString() }}" class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-cream/90 px-2.5 py-1.5 text-xs font-medium text-ink shadow-sm backdrop-blur-sm">
                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>
                        {{ $g->created_at?->translatedFormat('j F Y') ?? 'Tanggal tidak tersedia' }}
                    </time>
                </div>
                <div class="p-4 sm:p-5">
                    <h2 class="font-serif text-lg font-semibold leading-snug">{{ $g->judul }}</h2>
                    @if($g->deskripsi)
                        <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-ink/65">{{ $g->deskripsi }}</p>
                        <button type="button" class="mt-3 text-sm font-semibold text-gold hover:text-ink" @click="$dispatch('open-description', { title: @js($g->judul), text: @js($g->deskripsi) })">Baca selengkapnya <span aria-hidden="true">→</span></button>
                    @endif
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-2xl border border-peach bg-white/50 px-5 py-10 text-center text-ink/65">{{ $q || $tipe || $dari || $sampai ? 'Tidak ada dokumentasi yang cocok dengan filter ini.' : 'Belum ada dokumentasi.' }}</p>
        @endforelse
    </div>
    @if($items->hasPages())<div class="mt-8 flex justify-center">{{ $items->onEachSide(1)->links() }}</div>@endif
</div>
</section>
@endsection
