<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel') - Ni Pollok</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="bg-cream font-sans text-ink antialiased">
@php
    $pengurus = auth()->user()->isPengurus();
    $menu = $pengurus ? [
        ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
        ['Anggota', 'admin.members.index', 'admin.members.*'],
        ['Iuran', 'admin.dues.index', 'admin.dues.*'],
        ['Keuangan', 'admin.finance.index', 'admin.finance.*'],
        ['Kegiatan & Latihan', 'admin.activities.index', 'admin.activities.*'],
        ['Workshop', 'admin.workshops.index', 'admin.workshops.*'],
        ['Acara & Penampilan', 'admin.events.index', 'admin.events.*'],
        ['Dokumentasi', 'admin.docs.index', 'admin.docs.*'],
    ] : [
        ['Beranda', 'member.dashboard', 'member.dashboard'],
        ['Iuran Saya', 'member.iuran', 'member.iuran*'],
        ['Kegiatan dan Latihan Anggota', 'member.kegiatan', 'member.kegiatan'],
        ['Keuangan Komunitas', 'member.keuangan', 'member.keuangan'],
    ];
@endphp
<div
    x-data="{ open: false, confirmOpen: false, confirmMessage: '', confirmForm: null }"
    @submit.capture="if ($event.target.matches('form[data-confirm]')) { $event.preventDefault(); confirmForm = $event.target; confirmMessage = confirmForm.dataset.confirm; confirmOpen = true; }"
    @keydown.escape.window="confirmOpen = false; confirmForm = null"
    class="min-h-screen lg:flex"
>
    <aside :class="open ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 w-64 max-w-[85vw] shrink-0 transform overflow-y-auto overscroll-contain bg-ink pb-5 text-white transition duration-300 lg:sticky lg:top-0 lg:h-screen lg:max-w-none lg:translate-x-0">
        <a href="{{ route('home') }}" class="flex h-24 flex-col items-center justify-center border-b border-white/10 px-5 text-center" aria-label="Ni Pollok - Beranda">
            <img src="{{ asset('images/logo.png') }}" alt="Ni Pollok" class="h-12 max-w-full object-contain brightness-0 invert">
            <span class="mt-1 text-[9px] uppercase tracking-[.45em] text-white/65">Komunitas Seni</span>
        </a>
        <p class="px-6 pb-3 pt-7 text-[11px] font-semibold uppercase tracking-[.14em] text-white/45">{{ $pengurus ? 'Panel Pengurus' : 'Area Anggota' }}</p>
        <nav class="space-y-1 px-3" aria-label="Navigasi panel">
            @foreach($menu as [$label, $route, $pattern])
                <a href="{{ route($route) }}" @click="open = false" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition {{ request()->routeIs($pattern) ? 'bg-white/15 font-semibold text-white shadow-sm' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                        @if(str_contains($route, 'dashboard'))
                            <rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>
                        @elseif(str_contains($route, 'members'))
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m13-11a3 3 0 1 1 0 6m3 5v-1.5a3.5 3.5 0 0 0-2.5-3.35M10 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/>
                        @elseif(str_contains($route, 'dues') || str_contains($route, 'iuran'))
                            <rect x="4" y="3" width="16" height="18" rx="2"/><path stroke-linecap="round" d="M8 7h8M8 11h8m-8 4h3m2 3h3"/>
                        @elseif(str_contains($route, 'finance') || str_contains($route, 'keuangan'))
                            <rect x="3.5" y="4" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7 8h10M7 12h2m3 0h2m3 0h.01M7 16h2m3 0h2m3 0h.01"/>
                        @elseif(str_contains($route, 'activities') || str_contains($route, 'kegiatan'))
                            <circle cx="12" cy="12" r="8.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                        @elseif(str_contains($route, 'workshop'))
                            <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 2.2 2.1 3-.2.9 2.9 2.6 1.5-1.1 2.8 1.1 2.8-2.6 1.5-.9 2.9-3-.2L12 21l-2.2-2.1-3 .2-.9-2.9-2.6-1.5 1.1-2.8-1.1-2.8 2.6-1.5.9-2.9 3 .2L12 3Z"/><circle cx="12" cy="12" r="3"/>
                        @elseif(str_contains($route, 'events'))
                            <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 1.4 5.6L19 10l-5.6 1.4L12 17l-1.4-5.6L5 10l5.6-1.4L12 3Zm6 12 .7 2.3L21 18l-2.3.7L18 21l-.7-2.3L15 18l2.3-.7L18 15Z"/>
                        @else
                            <rect x="3.5" y="4" width="17" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m5 17 4-4 3 3 3-4 4 5"/>
                        @endif
                    </svg>
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </nav>
    </aside>
    <div x-show="open" x-cloak x-transition.opacity @click="open = false" class="fixed inset-0 z-30 bg-ink/45 lg:hidden"></div>

    <div class="min-w-0 flex-1">
        <header class="flex min-h-14 items-center justify-between gap-3 border-b border-peach/70 bg-cream/90 px-4 py-2 sm:px-7 lg:justify-end lg:px-8">
            <button type="button" @click="open = true" class="flex h-10 w-10 items-center justify-center rounded-full text-ink hover:bg-ink/5 lg:hidden" aria-label="Buka navigasi">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <span class="min-w-0 flex-1 truncate text-xs font-semibold text-ink/75 lg:hidden">{{ $pengurus ? 'Panel Pengurus' : 'Area Anggota' }}</span>
            <div class="flex shrink-0 items-center gap-2 text-xs sm:gap-3 sm:text-sm">
                <span class="hidden max-w-[38vw] truncate font-medium text-ink/80 sm:inline lg:max-w-none">{{ $pengurus ? 'Pengurus Ni Pollok' : auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">@csrf<button class="inline-flex items-center gap-2 rounded-full border border-gold/60 px-3 py-2 text-xs font-semibold text-ink transition hover:bg-ink hover:text-white sm:px-4">Keluar <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 5H5v14h5m4-4 4-3-4-3m4 3H9"/></svg></button></form>
            </div>
        </header>
        <main class="min-w-0 px-4 pb-10 pt-6 sm:px-7 sm:pt-7 lg:px-10 lg:pt-8">
            <div class="mb-6">
                <span class="garis-emas"></span>
                <h1 class="break-words font-serif text-3xl font-semibold leading-tight text-ink sm:text-4xl">@yield('title', 'Panel')</h1>
                @hasSection('subtitle')<p class="mt-2 text-sm text-ink/70 sm:text-base">@yield('subtitle')</p>@endif
            </div>
            <x-alert />
            @yield('content')
        </main>
    </div>
    <div x-show="confirmOpen" x-cloak x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center bg-ink/55 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="confirmation-title" @click.self="confirmOpen = false; confirmForm = null">
        <section x-show="confirmOpen" x-transition class="w-full max-w-md rounded-2xl border border-peach/80 bg-white p-6 shadow-2xl sm:p-7">
            <div class="flex items-start gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-700" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/></svg>
                </span>
                <div class="min-w-0 flex-1">
                    <h2 id="confirmation-title" class="font-serif text-xl font-semibold text-ink">Konfirmasi tindakan</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink/70" x-text="confirmMessage"></p>
                </div>
            </div>
            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button type="button" @click="confirmOpen = false; confirmForm = null" class="btn btn-outline justify-center">Batal</button>
                <button type="button" @click="confirmForm.submit(); confirmOpen = false; confirmForm = null" class="btn btn-danger justify-center">Ya, lanjutkan</button>
            </div>
        </section>
    </div>
</div>
</body>
</html>
