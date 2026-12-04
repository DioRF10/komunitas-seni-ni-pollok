<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Komunitas Seni Ni Pollok')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none !important}</style>
    @yield('head')
</head>
<body x-data="{ imageModal: null, imageAlt: '', descriptionModal: null, eventModal: null }" @keydown.escape.window="imageModal = null; descriptionModal = null; eventModal = null" @open-image.window="imageModal = $event.detail.src; imageAlt = $event.detail.alt" @open-description.window="descriptionModal = $event.detail" @open-event-detail.window="eventModal = $event.detail" class="bg-cream font-sans text-ink antialiased">
@php
    $isMember = auth()->check() && auth()->user()->role === 'anggota';
    $nav = [
        ['Beranda', 'home', 'home'],
        ['Tentang', 'tentang', 'tentang'],
        ['Penampilan', 'events.index', 'events.*'], // halaman acara & penampilan (kegiatan internal tidak tampil ke publik)
        ['Workshop', 'workshops.index', 'workshop*'],
        ['Dokumentasi', 'galeri', 'galeri'],
    ];
    $memberNav = $isMember ? [
        ['Iuran Saya', 'member.iuran', 'member.iuran'],
        ['Kegiatan Anggota', 'member.kegiatan', 'member.kegiatan'],
        ['Keuangan Komunitas', 'member.keuangan', 'member.keuangan'],
    ] : [];
    $dashboard = auth()->check()
        ? route(auth()->user()->isPengurus() ? 'admin.dashboard' : 'home')
        : null;
    $dashboardLabel = $isMember ? 'Beranda' : 'Dashboard';
@endphp

<header x-data="{ open: false }" class="absolute inset-x-0 top-0 z-30 border-b {{ request()->routeIs('home') ? 'border-white/25' : 'border-peach/80' }} bg-transparent transition-colors">
    <div class="relative mx-auto max-w-7xl px-5 sm:px-6 lg:px-12">
        <div class="flex min-h-[76px] items-center justify-between gap-5">
            <a href="{{ route('home') }}" class="inline-flex shrink-0 items-center" aria-label="Komunitas Seni Ni Pollok — Beranda">
                <img src="{{ asset('images/logo.png') }}" alt="Komunitas Seni Ni Pollok" class="h-14 w-auto max-w-[190px] object-contain md:max-w-[220px] {{ request()->routeIs('home') ? 'brightness-0 invert' : '' }}">
            </a>

            <nav class="hidden flex-1 items-center justify-center gap-1 text-sm lg:flex">
                @foreach($nav as [$label, $route, $pattern])
                    <a href="{{ route($route) }}"
                       class="whitespace-nowrap rounded-full px-3.5 py-2 transition {{ request()->routeIs('home') ? (request()->routeIs($pattern) ? 'bg-white/15 font-semibold text-white' : 'text-white/85 hover:bg-white/10 hover:text-white') : (request()->routeIs($pattern) ? 'bg-ink/5 font-semibold text-ink' : 'text-ink/70 hover:bg-ink/5 hover:text-ink') }}">{{ $label }}</a>
                @endforeach
                @if($isMember)
                    <div x-data="{ memberOpen: false }" class="relative">
                        <button type="button" @click="memberOpen = !memberOpen" :aria-expanded="memberOpen.toString()" class="whitespace-nowrap rounded-full px-3.5 py-2 transition {{ request()->routeIs('home') ? 'text-white/85 hover:bg-white/10 hover:text-white' : 'text-ink/70 hover:bg-ink/5 hover:text-ink' }}">Fitur Anggota</button>
                        <div x-show="memberOpen" x-cloak @click.outside="memberOpen = false" class="absolute right-0 top-full z-40 mt-2 w-56 rounded-2xl border border-ink/10 bg-cream p-2 shadow-lg">
                            @foreach($memberNav as [$label, $route, $pattern])
                                <a href="{{ route($route) }}" class="block rounded-xl px-3 py-2.5 text-sm {{ request()->routeIs($pattern) ? 'bg-ink/5 font-semibold text-ink' : 'text-ink/75 hover:bg-white' }}">{{ $label }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </nav>

            <div class="hidden shrink-0 items-center gap-2 lg:flex">
                <a href="{{ $dashboard ?? route('login') }}" class="btn {{ request()->routeIs('home') ? 'bg-white/95 text-ink shadow-lg shadow-ink/10 ring-1 ring-white/60 hover:bg-peach' : 'btn-primary' }} !px-5 !py-2.5">{{ $dashboard ? $dashboardLabel : 'Masuk' }}</a>
                @unless($dashboard)
                    <a href="{{ route('register') }}" class="btn {{ request()->routeIs('home') ? 'border border-white/70 text-white hover:bg-white/25' : 'btn-outline' }} !px-4 !py-2.5">Daftar Anggota</a>
                @endunless
                @if($isMember)
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline !px-4 !py-2.5">Keluar</button></form>
                @endif
            </div>

            <button @click="open = !open" :aria-expanded="open.toString()" aria-label="Buka menu navigasi" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ request()->routeIs('home') ? 'text-white hover:bg-white/10' : 'text-ink hover:bg-ink/5' }} transition lg:hidden">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>

        <div x-show="open" x-cloak x-transition class="absolute inset-x-0 top-full border-x border-b border-ink/10 bg-cream p-4 shadow-lg lg:hidden">
            @foreach($nav as [$label, $route, $pattern])
                <a href="{{ route($route) }}" @click="open = false" class="block rounded-xl px-3 py-2.5 text-sm transition hover:bg-white {{ request()->routeIs($pattern) ? 'font-semibold text-gold' : 'text-ink/75' }}">{{ $label }}</a>
            @endforeach
            @foreach($memberNav as [$label, $route, $pattern])
                <a href="{{ route($route) }}" @click="open = false" class="block rounded-xl px-3 py-2.5 text-sm transition hover:bg-white {{ request()->routeIs($pattern) ? 'font-semibold text-gold' : 'text-ink/75' }}">{{ $label }}</a>
            @endforeach
            <a href="{{ $dashboard ?? route('login') }}" class="btn btn-primary mt-3 w-full">{{ $dashboard ? $dashboardLabel : 'Masuk' }}</a>
            @unless($dashboard)
                <a href="{{ route('register') }}" class="btn btn-outline mt-2 w-full">Daftar Anggota</a>
            @endunless
            @if($isMember)
                <form method="POST" action="{{ route('logout') }}" class="mt-2">@csrf<button class="btn btn-outline w-full">Keluar</button></form>
            @endif
        </div>
    </div>
</header>

@yield('hero')

<main>@yield('content')</main>

@if(session('showLoginModal'))
    @include('auth._login-modal')
@endif

<footer class="relative mt-12 overflow-hidden bg-ink text-white/80">
    <div class="relative mx-auto grid max-w-7xl gap-10 px-6 py-10 lg:grid-cols-4 lg:px-12">
        <div>
            <a href="{{ route('home') }}" class="inline-flex" aria-label="Komunitas Seni Ni Pollok â€” Beranda">
                <img src="{{ asset('images/logo.png') }}" alt="Komunitas Seni Ni Pollok" class="h-14 w-auto max-w-[220px] object-contain brightness-0 invert">
            </a>
            <p class="mt-4 max-w-xs text-sm">Komunitas seni yang berkomitmen melestarikan budaya dan mengembangkan potensi seni di lingkungan kami.</p>
            <div class="mt-5 flex gap-3 text-white">
                @if(config('komunitas.instagram'))
                    <a href="https://instagram.com/{{ config('komunitas.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/30 hover:bg-white/10">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                    </a>
                @endif
                @if(config('komunitas.youtube'))
                    <a href="{{ config('komunitas.youtube') }}" target="_blank" rel="noopener" aria-label="YouTube" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/30 hover:bg-white/10">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="M10 9.5v5l4.5-2.5z" fill="currentColor"/></svg>
                    </a>
                @endif
                @if(config('komunitas.email'))
                    <a href="mailto:{{ config('komunitas.email') }}" aria-label="Email" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/30 hover:bg-white/10">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
                    </a>
                @endif
            </div>
        </div>
        <div class="text-sm">
            <p class="mb-3 font-semibold text-white">Navigasi</p>
            <ul class="space-y-2">
                @foreach($nav as [$label, $route])
                    <li><a class="hover:text-white" href="{{ route($route) }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
        <div class="text-sm">
            <p class="mb-3 font-semibold text-white">Kontak</p>
            <ul class="space-y-2">
                @if(config('komunitas.whatsapp'))
                    <li><a class="hover:text-white" href="https://wa.me/{{ preg_replace('/\D+/', '', config('komunitas.whatsapp')) }}" target="_blank" rel="noopener">WhatsApp: {{ config('komunitas.whatsapp') }}</a></li>
                @else
                    <li>WhatsApp: Belum diatur</li>
                @endif
                @if(config('komunitas.email'))
                    <li><a class="hover:text-white" href="mailto:{{ config('komunitas.email') }}">Email: {{ config('komunitas.email') }}</a></li>
                @else
                    <li>Email: Belum diatur</li>
                @endif
            </ul>
        </div>
        <div class="text-sm">
            <p class="mb-3 font-semibold text-white">Alamat</p>
            <div class="flex gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                <p>{{ config('komunitas.alamat') }}</p>
            </div>
        </div>
    </div>
    <div class="relative mx-auto max-w-7xl border-t border-white/20 px-6 py-5 text-center text-xs text-white/70 lg:px-12">&copy; {{ date('Y') }} Komunitas Seni Ni Pollok. Semua hak dilindungi.</div>
</footer>
<div x-show="imageModal" x-cloak x-transition class="fixed inset-0 z-[60] flex items-center justify-center bg-ink/90 p-4 sm:p-8" role="dialog" aria-modal="true" aria-label="Pratinjau foto" @click.self="imageModal = null">
    <button type="button" @click="imageModal = null" aria-label="Tutup foto" class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center rounded-full bg-white/15 text-3xl leading-none text-white hover:bg-white/25">&times;</button>
    <img :src="imageModal" :alt="imageAlt" @click.stop class="max-h-[90vh] max-w-[96vw] object-contain shadow-2xl">
</div>
<div x-show="descriptionModal" x-cloak x-transition class="fixed inset-0 z-[60] flex items-center justify-center overflow-y-auto bg-ink/65 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="description-modal-title" @click.self="descriptionModal = null">
    <div class="relative max-h-[85vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-cream p-6 shadow-2xl sm:p-8">
        <button type="button" @click="descriptionModal = null" aria-label="Tutup keterangan" class="absolute right-4 top-4 flex h-10 w-10 items-center justify-center rounded-full bg-ink/5 text-2xl text-ink/70 hover:bg-ink/10">&times;</button>
        <p class="mb-2 text-xs font-semibold uppercase tracking-[.18em] text-gold">Keterangan dokumentasi</p>
        <h2 id="description-modal-title" class="pr-10 font-serif text-2xl font-semibold" x-text="descriptionModal?.title"></h2>
        <p class="mt-5 whitespace-pre-line text-sm leading-7 text-ink/75" x-text="descriptionModal?.text"></p>
    </div>
</div>
<div x-show="eventModal" x-cloak x-transition class="fixed inset-0 z-[60] flex items-center justify-center overflow-y-auto bg-ink/65 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="event-modal-title" @click.self="eventModal = null">
    <div class="relative w-full max-w-lg rounded-3xl border border-peach bg-cream p-6 shadow-2xl sm:p-8">
        <button type="button" @click="eventModal = null" aria-label="Tutup detail acara" class="absolute right-4 top-4 flex h-10 w-10 items-center justify-center rounded-full bg-ink/5 text-2xl text-ink/70 hover:bg-ink/10">&times;</button>
        <p class="mb-2 text-xs font-semibold uppercase tracking-[.16em] text-gold">Detail acara &amp; penampilan</p>
        <h2 id="event-modal-title" class="pr-10 font-serif text-2xl font-semibold text-ink" x-text="eventModal?.title"></h2>
        <span class="mt-3 inline-flex rounded-full bg-peach px-3 py-1 text-xs font-semibold text-ink" x-text="eventModal?.status"></span>
        <div class="mt-5 space-y-3 border-t border-peach pt-4 text-sm text-ink/75">
            <p class="flex items-start gap-2"><svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg><span x-text="eventModal?.date"></span></p>
            <p class="flex items-start gap-2"><svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg><span x-text="eventModal?.location"></span></p>
            <p x-show="eventModal?.type" class="flex items-start gap-2"><svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 1.7 5.3L19 10l-5.3 1.7L12 17l-1.7-5.3L5 10l5.3-1.7L12 3Z"/></svg><span x-text="eventModal?.type"></span></p>
        </div>
        <p x-show="eventModal?.description" class="mt-4 whitespace-pre-line border-t border-peach pt-4 text-sm leading-7 text-ink/70" x-text="eventModal?.description"></p>
    </div>
</div>
</body>
</html>
