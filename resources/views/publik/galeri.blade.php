@extends('layouts.public')
@section('title', 'Dokumentasi - Ni Pollok')
@section('hero')
    <section class="relative flex min-h-[350px] items-center overflow-hidden bg-ink pt-[76px] text-white">
        <img src="{{ asset('images/hero-dancer.jpg') }}" alt="Penari Bali tampil di panggung" class="absolute inset-0 h-full w-full object-cover object-[60%_center]">
        <div class="absolute inset-0 bg-gradient-to-r from-ink/85 via-ink/60 to-ink/20" aria-hidden="true"></div>
        <div class="relative mx-auto w-full max-w-7xl px-6 py-12 lg:px-12">
            <span class="mb-4 block h-0.5 w-12 bg-peach" aria-hidden="true"></span>
            <h1 class="font-serif text-3xl font-semibold sm:text-4xl md:text-5xl">Dokumentasi</h1>
            <p class="mt-3 max-w-2xl text-white/90">Foto dan video kegiatan serta penampilan Ni Pollok.</p>
        </div>
    </section>
@endsection
@section('content')
<section class="bg-cream pb-14 pt-8 sm:pt-10">
<div class="mx-auto max-w-7xl px-6 lg:px-12">
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-bata/20 bg-bata/5 px-4 py-3 text-sm text-bata" role="alert">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif
    <form method="GET" action="{{ route('galeri') }}" class="mb-8 rounded-3xl bg-white/75 p-5 shadow-sm sm:p-6">
        <div class="mb-5 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold tracking-wide text-gold">Momen yang tersimpan</p>
                <h2 class="mt-1 font-serif text-2xl font-semibold text-ink">Jelajahi Dokumentasi</h2>
            </div>
            <p class="text-sm text-ink/60">{{ $items->total() }} dokumentasi ditemukan</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-[minmax(220px,1.5fr)_repeat(3,minmax(145px,1fr))_auto] lg:items-end">
            <div class="sm:col-span-2 lg:col-span-1">
                <label for="q" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-ink/60">Cari dokumentasi</label>
                <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Cari judul dokumentasi" class="w-full rounded-xl border border-peach/80 bg-cream/55 px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/45 focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
            </div>
            <div>
                <label for="tipe" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-ink/60">Jenis dokumentasi</label>
                <select id="tipe" name="tipe" class="w-full rounded-xl border border-peach/80 bg-cream/55 px-3.5 py-2.5 text-sm text-ink focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
                    <option value="">Semua jenis</option><option value="foto" @selected($tipe === 'foto')>Foto</option><option value="video" @selected($tipe === 'video')>Video</option>
                </select>
            </div>
            <div>
                <label for="dari" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-ink/60">Dari tanggal</label>
                <input id="dari" type="date" name="dari" value="{{ $dari }}" class="w-full rounded-xl border border-peach/80 bg-cream/55 px-3 py-2.5 text-sm text-ink focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
            </div>
            <div>
                <label for="sampai" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-ink/60">Sampai tanggal</label>
                <input id="sampai" type="date" name="sampai" value="{{ $sampai }}" class="w-full rounded-xl border border-peach/80 bg-cream/55 px-3 py-2.5 text-sm text-ink focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
            </div>
            <div class="flex gap-2 sm:col-span-2 lg:col-span-1 lg:flex-col">
                <button class="btn btn-primary flex-1">Terapkan</button>
                @if($q || $tipe || $dari || $sampai)<a href="{{ route('galeri') }}" class="btn btn-outline flex-1 text-center">Reset</a>@endif
            </div>
        </div>
    </form>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @forelse($items as $g)
            <article class="group overflow-hidden rounded-2xl bg-white/80 shadow-sm ring-1 ring-ink/5 transition duration-200 hover:-translate-y-1 hover:shadow-lg" x-data="{ photos: @js($g->photos), current: 0, next() { this.current = (this.current + 1) % this.photos.length }, prev() { this.current = (this.current - 1 + this.photos.length) % this.photos.length } }">
                <div class="relative aspect-[4/3] overflow-hidden bg-ink/5">
                    @if($g->tipe === 'foto' && $g->photos)
                        <button type="button" class="block h-full w-full cursor-zoom-in" aria-label="Perbesar foto dokumentasi" @click="$dispatch('open-image', { src: photos[current], photos: photos, alt: @js($g->judul) })">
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
                        <a href="{{ $g->video_url }}" target="_blank" rel="noopener" class="flex h-full items-center justify-center bg-ink text-sm font-semibold text-white" aria-label="Tonton video dokumentasi"><span class="flex h-14 w-14 items-center justify-center text-2xl" aria-hidden="true">&#9654;</span></a>
                    @endif
                    <time datetime="{{ $g->created_at?->toDateString() }}" class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-cream/95 px-3 py-1.5 text-xs font-semibold text-ink shadow-sm backdrop-blur-sm">
                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>
                        {{ $g->created_at?->translatedFormat('j F Y') ?? 'Tanggal tidak tersedia' }}
                    </time>
                </div>
                <div class="flex items-center justify-between gap-3 p-4 sm:p-5">
                    <h2 class="font-serif text-lg font-semibold leading-snug text-ink">{{ $g->judul }}</h2>
                    <span class="shrink-0 rounded-full bg-peach/40 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-ink/70">{{ $g->tipe === 'foto' ? 'Foto' : 'Video' }}</span>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-3xl bg-white/65 px-5 py-14 text-center shadow-sm">
                <span class="mx-auto flex h-12 w-12 items-center justify-center text-gold" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 20"/></svg>
                </span>
                <p class="mt-4 font-serif text-xl font-semibold text-ink">{{ $q || $tipe || $dari || $sampai ? 'Dokumentasi tidak ditemukan' : 'Belum ada dokumentasi' }}</p>
                <p class="mt-1 text-sm text-ink/60">{{ $q || $tipe || $dari || $sampai ? 'Coba ubah kata kunci atau rentang tanggal.' : 'Dokumentasi kegiatan Ni Pollok akan tampil di sini.' }}</p>
            </div>
        @endforelse
    </div>
    @if($items->hasPages())<div class="mt-8 flex justify-center">{{ $items->onEachSide(1)->links() }}</div>@endif
</div>
</section>
@endsection
