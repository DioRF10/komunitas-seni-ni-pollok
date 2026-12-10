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
    <form method="GET" action="{{ route('galeri') }}" class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-[minmax(280px,1.6fr)_minmax(170px,.85fr)_minmax(190px,.9fr)_auto_1px_auto] lg:items-center lg:gap-4">
        <div class="relative sm:col-span-2 xl:col-span-1">
            <label for="q" class="sr-only">Cari dokumentasi</label>
            <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-ink/60" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 4.5 4.5"/></svg>
            <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Cari dokumentasi..." class="h-12 w-full rounded-2xl border border-peach/70 bg-white/45 pl-12 pr-4 text-sm text-ink placeholder:text-ink/50 outline-none transition focus:border-gold focus:ring-2 focus:ring-gold/15">
        </div>
        <div class="relative">
            <label for="tipe" class="sr-only">Jenis dokumentasi</label>
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/65" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M7 12h10m-7 6h4"/></svg>
            <select id="tipe" name="tipe" class="h-12 w-full appearance-none rounded-2xl border border-peach/70 bg-white/45 pl-10 pr-10 text-sm text-ink outline-none transition focus:border-gold focus:ring-2 focus:ring-gold/15">
                <option value="">Semua jenis</option><option value="foto" @selected($tipe === 'foto')>Foto</option><option value="video" @selected($tipe === 'video')>Video</option>
            </select>
            <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/65" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
        </div>
        <div class="relative">
            <label for="tanggal" class="sr-only">Tanggal dokumentasi</label>
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/65" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>
            <input id="tanggal" type="date" name="tanggal" value="{{ $tanggal }}" aria-label="Tanggal dokumentasi" class="h-12 w-full rounded-2xl border border-peach/70 bg-white/45 pl-10 pr-3 text-sm text-ink outline-none transition focus:border-gold focus:ring-2 focus:ring-gold/15">
        </div>
        <button class="btn btn-primary h-12 w-full rounded-2xl px-5 sm:col-span-1 lg:col-span-1">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16l-6.5 7.5v5l-3 1.5v-6.5L4 5Z"/></svg>
            Terapkan
        </button>
        <span class="hidden h-10 w-px bg-peach/90 xl:block" aria-hidden="true"></span>
        <div class="flex items-center justify-between gap-3 sm:col-span-1 lg:col-span-1 lg:block lg:text-right">
            <p class="text-xs text-ink/65 sm:text-sm">{{ $items->total() }} dokumentasi ditemukan</p>
            @if($q || $tipe || $tanggal || $dari || $sampai)<a href="{{ route('galeri') }}" class="shrink-0 text-xs font-semibold text-ink/65 underline underline-offset-4 hover:text-ink lg:mt-1 lg:block">Reset</a>@endif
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
                <p class="mt-4 font-serif text-xl font-semibold text-ink">{{ $q || $tipe || $tanggal || $dari || $sampai ? 'Dokumentasi tidak ditemukan' : 'Belum ada dokumentasi' }}</p>
                <p class="mt-1 text-sm text-ink/60">{{ $q || $tipe || $tanggal || $dari || $sampai ? 'Coba ubah kata kunci atau tanggal.' : 'Dokumentasi kegiatan Ni Pollok akan tampil di sini.' }}</p>
            </div>
        @endforelse
    </div>
    @if($items->hasPages())<div class="mt-8 flex justify-center">{{ $items->onEachSide(1)->links() }}</div>@endif
</div>
</section>
@endsection
