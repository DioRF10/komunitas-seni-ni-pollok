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
        ['Kegiatan', 'member.kegiatan', 'member.kegiatan'],
        ['Keuangan Komunitas', 'member.keuangan', 'member.keuangan'],
    ];
@endphp
<div x-data="{ open: false }" class="min-h-screen lg:flex">
    <aside :class="open ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-64 transform bg-ink text-white transition lg:static lg:translate-x-0">
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-6 py-6"><x-logo /><span class="font-serif text-xl">Ni Pollok</span></a>
        <p class="px-6 pb-2 text-xs uppercase tracking-wider text-white/40">{{ $pengurus ? 'Panel Pengurus' : 'Area Anggota' }}</p>
        <nav class="space-y-1 px-3">
            @foreach($menu as [$label, $route, $pattern])
                <a href="{{ route($route) }}" class="block rounded-xl px-4 py-2.5 text-sm {{ request()->routeIs($pattern) ? 'bg-white/15 font-semibold' : 'text-white/75 hover:bg-white/10' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </aside>
    <div x-show="open" x-cloak @click="open = false" class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

    <div class="min-w-0 flex-1">
        <header class="flex items-center justify-between border-b border-ink/10 bg-white px-5 py-3">
            <button @click="open = true" class="lg:hidden" aria-label="Menu"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg></button>
            <h1 class="font-serif text-xl font-semibold">@yield('title', 'Panel')</h1>
            <div class="flex items-center gap-3 text-sm">
                <span class="hidden text-ink/70 sm:inline">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline btn-sm">Keluar</button></form>
            </div>
        </header>
        <main class="p-5 lg:p-8">
            <x-alert />
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
