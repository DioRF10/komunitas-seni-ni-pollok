@extends('layouts.public')
@section('title', 'Komunitas Seni Ni Pollok - Bersama, Berkarya, Melestarikan Budaya')

@section('hero')
<section class="relative flex min-h-[560px] items-center justify-center overflow-hidden bg-ink sm:min-h-[640px] md:min-h-[700px]">
    <img src="{{ asset('images/hero-ni-pollok.png') }}" alt="Penari Bali tampil dengan busana tradisional di depan gerbang pura" class="absolute inset-0 h-full w-full object-cover object-[58%_center]">
    <div class="absolute inset-0 bg-gradient-to-b from-ink/55 via-ink/45 to-ink/65" aria-hidden="true"></div>

    <div class="relative mx-auto w-full max-w-5xl px-6 pb-12 pt-28 text-center sm:px-10 md:pt-32">
        <p class="mx-auto inline-flex items-center gap-3 text-xs font-bold tracking-[0.18em] text-white/90 sm:text-sm">
            <span class="h-px w-7 bg-white/70"></span> KOMUNITAS SENI NI POLLOK <span class="h-px w-7 bg-white/70"></span>
        </p>
        <h1 class="mx-auto mt-6 max-w-4xl font-sans text-3xl font-bold leading-[1.08] tracking-[-0.035em] text-white sm:text-5xl md:text-6xl lg:text-7xl">Ruang untuk berkarya,<br class="hidden sm:block"> merawat budaya Bali</h1>
        <p class="mx-auto mt-6 max-w-2xl text-base leading-7 text-white/85 sm:text-lg sm:leading-8">Bertumbuh bersama seniman dan pecinta seni, menjaga tradisi, dan membawa budaya Bali ke generasi berikutnya.</p>
        <div class="mt-9 flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('events.index') }}" class="btn btn-cream !px-7 !py-3.5">Jelajahi Kegiatan</a>
            <a href="{{ route('tentang') }}" class="rounded-full border border-white/60 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Kenali Ni Pollok</a>
        </div>
    </div>
</section>
@endsection

@section('content')
{{--
<div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-ink/55 p-4 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="login-modal-title">
    <div class="relative my-auto max-h-[90vh] w-full max-w-sm overflow-y-auto rounded-3xl bg-cream p-5 shadow-2xl ring-1 ring-white/50 sm:p-6">
        <a href="{{ route('home') }}" aria-label="Tutup form masuk" class="absolute right-5 top-5 flex h-9 w-9 items-center justify-center rounded-full text-ink/70 transition hover:bg-ink/5 hover:text-ink">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg>
        </a>
        <div class="mb-4 text-center">
            <img src="{{ asset('images/logo.png') }}" alt="Ni Pollok" class="mx-auto h-14 w-auto max-w-[210px] object-contain">
            <h2 id="login-modal-title" class="mt-2 text-xl font-bold text-ink">Masuk ke Akun Anda</h2>
        </div>
        <x-alert />
        <form method="POST" action="{{ route('login') }}" class="space-y-2.5">
            @csrf
            <x-input name="email" label="Email" type="email" required autofocus />
            <div x-data="{ showPassword: false }">
                <label for="login-password" class="mb-1 block text-sm font-medium text-ink">Kata sandi</label>
                <div class="relative">
                    <input id="login-password" name="password" :type="showPassword ? 'text' : 'password'" required autocomplete="current-password" class="w-full rounded-xl border border-ink/20 bg-white px-4 py-2.5 pr-12 text-sm outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
                    <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" class="absolute inset-y-0 right-0 flex items-center px-4 text-ink/60 hover:text-ink">
                        <svg x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg x-show="showPassword" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.9 5.2A9.8 9.8 0 0 1 12 5c6 0 9.5 7 9.5 7a16 16 0 0 1-3 3.8M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.5 7 9.5 7c1.2 0 2.3-.3 3.3-.8"/></svg>
                    </button>
                </div>
                @error('password')<p class="mt-1 text-xs text-bata">{{ $message }}</p>@enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-ink/75"><input type="checkbox" name="remember" class="rounded"> Ingat saya</label>
            <button class="btn btn-primary w-full">Masuk</button>
        </form>
        <div class="my-4 border-t border-ink/10"></div>
        <div class="space-y-2 text-xs leading-relaxed text-ink/70">
            <p><span class="font-semibold text-ink">Anggota:</span> masuk dengan email dan kata sandi yang digunakan saat mendaftar.</p>
            <p><span class="font-semibold text-ink">Pengurus:</span> gunakan akun resmi yang diberikan administrator komunitas.</p>
        </div>
    </div>
</div>
--}}
{{-- Tentang kami --}}
<section class="relative mx-auto grid max-w-7xl items-center gap-10 px-6 pt-14 lg:grid-cols-2 lg:px-12 lg:pt-20">
    <img src="{{ asset('images/tentang-komunitas.jpeg') }}" alt="Penampilan komunitas seni Ni Pollok di atas panggung" loading="lazy" class="h-56 w-full rounded-2xl object-cover object-center md:h-64">

    <div class="relative">
        <p class="text-sm font-semibold tracking-wide text-gold">Tentang Kami</p>
        <h2 class="mt-2 font-serif text-3xl font-semibold leading-tight md:text-4xl">Seni yang menyatukan,<br>budaya yang terus hidup</h2>
        <p class="mt-4 max-w-md leading-relaxed text-ink/75">Ni Pollok mempertemukan seniman dan pecinta seni untuk belajar, berkolaborasi, dan meneruskan kekayaan budaya Bali kepada generasi berikutnya.</p>
        <a href="{{ route('tentang') }}" class="btn btn-outline mt-6">Selengkapnya</a>
    </div>
</section>

{{-- Acara dan penampilan --}}
<section class="mx-auto mt-14 max-w-7xl px-5 sm:mt-20 sm:px-6 lg:px-12">
    <p class="text-sm font-semibold tracking-wide text-gold">Acara &amp; Penampilan Kami</p>
    <div class="mt-2 flex flex-wrap items-end justify-between gap-3">
        <h2 class="font-serif text-3xl font-semibold md:text-4xl">Merayakan seni bersama</h2>
        <a href="{{ route('events.index') }}" class="btn btn-outline">Lihat semua acara &amp; penampilan</a>
    </div>

    <div class="mt-8 grid gap-5 md:grid-cols-3">
        @forelse($acara as $acaraItem)
            @php
                $statusLabel = ['rencana' => 'Direncanakan', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'batal' => 'Dibatalkan'][$acaraItem->status] ?? ucfirst($acaraItem->status);
                $statusClass = ['rencana' => 'bg-amber-200/70 text-amber-950', 'berlangsung' => 'bg-emerald-200/70 text-emerald-950', 'selesai' => 'bg-stone-200 text-stone-700', 'batal' => 'bg-red-200/70 text-red-900'][$acaraItem->status] ?? 'bg-stone-100 text-stone-700';
                $eventDate = $acaraItem->tanggal->translatedFormat('j F Y');
            @endphp
            <article class="group relative isolate flex min-h-[270px] flex-col justify-between overflow-hidden rounded-2xl bg-ink p-4 text-white shadow-md transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:min-h-[300px] sm:p-5">
                <img src="{{ asset('images/tentang-komunitas.jpeg') }}" alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 -z-20 h-full w-full object-cover transition duration-500 group-hover:scale-105">
                <div class="absolute inset-0 -z-10 bg-gradient-to-b from-ink/45 via-ink/15 to-ink/90" aria-hidden="true"></div>
                <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-semibold shadow-sm backdrop-blur-sm {{ $statusClass }}">{{ $statusLabel }}</span>
                <div>
                    <p class="inline-flex items-center gap-2 text-sm font-medium text-white/85">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>
                        {{ $eventDate }}
                    </p>
                    <h3 class="mt-2 font-serif text-xl font-semibold leading-snug text-white">{{ $acaraItem->nama }}</h3>
                    <p class="mt-2 flex items-start gap-2 text-sm text-white/80">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                        <span>{{ $acaraItem->lokasi }}</span>
                    </p>
                    <button type="button" class="group/link mt-3 inline-flex items-center gap-2 rounded-full border border-white/40 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white" @click="$dispatch('open-event-detail', { title: @js($acaraItem->nama), status: @js($statusLabel), date: @js($eventDate), location: @js($acaraItem->lokasi), type: @js($acaraItem->jenis_penampilan), description: @js($acaraItem->deskripsi) })">Baca selengkapnya <span aria-hidden="true" class="transition-transform group-hover/link:translate-x-0.5">→</span></button>
                </div>
            </article>
        @empty
            <p class="text-ink/60 md:col-span-3">Belum ada acara atau penampilan yang tercatat.</p>
        @endforelse
    </div>
</section>

{{-- Dokumentasi --}}
<section class="mx-auto mt-16 max-w-7xl px-5 sm:mt-24 sm:px-6 lg:px-12">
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
@guest
<section class="mx-auto mt-12 max-w-7xl px-6 lg:px-10">
    <div class="relative isolate overflow-hidden rounded-3xl bg-ink px-8 py-10 text-white md:px-14 md:py-12">
        <img src="{{ asset('images/latihan-tari-bali-studio.png') }}" alt="" aria-hidden="true" class="absolute inset-0 -z-20 h-full w-full object-cover object-[center_42%]">
        <div class="absolute inset-0 -z-10 bg-ink/75" aria-hidden="true"></div>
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
@endguest
@endsection
