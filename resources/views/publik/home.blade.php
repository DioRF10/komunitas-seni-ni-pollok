@extends('layouts.public')
@section('title', 'Komunitas Seni Ni Pollok - Bersama, Berkarya, Melestarikan Budaya')

@section('hero')
<section class="relative flex min-h-[640px] items-center justify-center overflow-hidden bg-ink md:min-h-[700px]">
    <img src="{{ asset('images/hero-ni-pollok.png') }}" alt="Penari Bali tampil dengan busana tradisional di depan gerbang pura" class="absolute inset-0 h-full w-full object-cover object-[58%_center]">
    <div class="absolute inset-0 bg-gradient-to-b from-ink/55 via-ink/45 to-ink/65" aria-hidden="true"></div>

    <div class="relative mx-auto w-full max-w-5xl px-6 pb-12 pt-28 text-center sm:px-10 md:pt-32">
        <p class="mx-auto inline-flex items-center gap-3 text-xs font-bold tracking-[0.18em] text-white/90 sm:text-sm">
            <span class="h-px w-7 bg-white/70"></span> KOMUNITAS SENI NI POLLOK <span class="h-px w-7 bg-white/70"></span>
        </p>
        <h1 class="mx-auto mt-6 max-w-4xl font-sans text-4xl font-bold leading-[1.08] tracking-[-0.035em] text-white sm:text-5xl md:text-6xl lg:text-7xl">Ruang untuk berkarya,<br class="hidden sm:block"> merawat budaya Bali</h1>
        <p class="mx-auto mt-6 max-w-2xl text-base leading-7 text-white/85 sm:text-lg sm:leading-8">Bertumbuh bersama seniman dan pecinta seni, menjaga tradisi, dan membawa budaya Bali ke generasi berikutnya.</p>
        <div class="mt-9 flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('events.index') }}" class="btn btn-cream !px-7 !py-3.5">Jelajahi Kegiatan</a>
            <a href="{{ route('tentang') }}" class="rounded-full border border-white/60 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Kenali Ni Pollok</a>
        </div>
    </div>
</section>
@endsection

@section('content')
{{-- Tentang kami --}}
<section class="relative mx-auto grid max-w-7xl items-center gap-10 px-6 pt-14 lg:grid-cols-2 lg:px-12 lg:pt-20">
    <div class="h-56 rounded-2xl bg-peach/35 md:h-64" aria-hidden="true"></div>

    <div class="relative">
        <p class="text-sm font-semibold tracking-wide text-gold">Tentang Kami</p>
        <h2 class="mt-2 font-serif text-3xl font-semibold leading-tight md:text-4xl">Seni yang menyatukan,<br>budaya yang terus hidup</h2>
        <p class="mt-4 max-w-md leading-relaxed text-ink/75">Ni Pollok mempertemukan seniman dan pecinta seni untuk belajar, berkolaborasi, dan meneruskan kekayaan budaya Bali kepada generasi berikutnya.</p>
        <a href="{{ route('tentang') }}" class="btn btn-outline mt-6">Selengkapnya</a>
    </div>
</section>

{{-- Acara dan penampilan --}}
<section class="mx-auto mt-20 max-w-7xl px-6 lg:px-12">
    <p class="text-sm font-semibold tracking-wide text-gold">Acara &amp; Penampilan Kami</p>
    <div class="mt-2 flex flex-wrap items-end justify-between gap-3">
        <h2 class="font-serif text-3xl font-semibold md:text-4xl">Merayakan seni bersama</h2>
        <a href="{{ route('events.index') }}" class="text-sm font-semibold text-ink underline decoration-gold/60 underline-offset-4">Lihat semua acara &amp; penampilan</a>
    </div>

    <div class="mt-8 grid gap-5 md:grid-cols-3">
        @forelse($acara as $acaraItem)
            <a href="{{ route('events.index') }}" class="group relative flex h-48 flex-col justify-between overflow-hidden rounded-2xl bg-peach/40 p-5 text-ink transition hover:bg-peach/65">
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-cream px-3 py-1 text-xs font-medium text-ink">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                    {{ $acaraItem->tanggal->translatedFormat('d M Y') }}
                </span>
                <div class="flex items-end justify-between gap-3">
                    <h3 class="font-serif text-xl leading-snug">{{ $acaraItem->nama }}</h3>
                    <span class="inline-flex h-9 shrink-0 items-center justify-center rounded-full border border-ink/50 px-3 text-xs font-semibold transition group-hover:bg-ink group-hover:text-white">Detail</span>
                </div>
            </a>
        @empty
            <p class="text-ink/60 md:col-span-3">Belum ada acara atau penampilan yang tercatat.</p>
        @endforelse
    </div>
</section>

{{-- Dokumentasi --}}
<section class="mx-auto mt-24 max-w-7xl px-6 lg:px-12">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold tracking-wide text-gold">Dokumentasi Kami</p>
            <h2 class="mt-2 font-serif text-3xl font-semibold md:text-4xl">Momen di balik setiap karya</h2>
        </div>
        <a href="{{ route('galeri') }}" class="btn btn-outline">Lihat semua dokumentasi</a>
    </div>

    <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-4">
        @forelse($dokumentasi as $item)
            @include('publik._galeri-item', ['g' => $item])
        @empty
            <p class="col-span-full text-ink/60">Belum ada dokumentasi untuk ditampilkan.</p>
        @endforelse
    </div>
</section>

{{-- Ajakan workshop --}}
<section class="mx-auto mt-12 max-w-7xl px-6 lg:px-10">
    <div class="relative overflow-hidden rounded-3xl bg-ink px-8 py-10 text-white md:px-14 md:py-12">
        <div class="relative max-w-md">
            <h2 class="font-serif text-3xl font-medium leading-tight md:text-4xl">Ingin bergabung bersama Komunitas Seni Ni Pollok?</h2>
            <p class="mt-3 text-white/80">Daftarkan diri sebagai anggota atau ikuti workshop terbaru kami.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('register') }}" class="btn btn-cream">Daftar Anggota</a>
                <a href="{{ route('workshops.index') }}" class="btn btn-outline !border-white !text-white hover:!bg-white hover:!text-ink">Lihat Workshop</a>
            </div>
        </div>
    </div>
</section>
@endsection
