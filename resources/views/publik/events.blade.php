@extends('layouts.public')
@section('title', 'Acara & Penampilan - Ni Pollok')

@section('content')
@php
    $fotoAcara = ['hero-ni-pollok.png', 'bali-temple-gate.jpg', 'hero-dancer.jpg', 'balinese-painting.jpg', 'wayang-puppets.jpg', 'hero-ni-pollok.png'];
@endphp

<section class="relative isolate overflow-hidden bg-cream">
    <div class="absolute inset-0 -z-10">
        <img src="{{ asset('images/hero-dancer.jpg') }}" alt="" class="absolute inset-y-0 right-0 h-full w-full object-cover object-[65%_35%] sm:w-[72%]">
        <div class="absolute inset-0 bg-gradient-to-r from-cream via-cream/95 to-cream/10"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-cream/70 via-transparent to-cream/20"></div>
    </div>
    <div class="mx-auto flex min-h-[330px] max-w-7xl items-center px-6 pb-10 pt-28 lg:px-12">
        <div class="max-w-xl">
            <span class="garis-emas"></span>
            <h1 class="font-serif text-4xl font-semibold leading-tight tracking-tight md:text-5xl">Acara &amp; Penampilan</h1>
            <p class="mt-2 text-base leading-relaxed text-ink/75 md:text-lg">Jejak penampilan Ni Pollok, termasuk Pekan Kesenian Bali (PKB).</p>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 pb-8 pt-7 lg:px-12">
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($events as $e)
            @php
                $statusLabel = ['rencana' => 'Direncanakan', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'batal' => 'Dibatalkan'][$e->status] ?? ucfirst($e->status);
                $statusClass = ['rencana' => 'bg-amber-100 text-amber-800', 'berlangsung' => 'bg-emerald-100 text-emerald-800', 'selesai' => 'bg-stone-200 text-stone-700', 'batal' => 'bg-red-100 text-red-800'][$e->status] ?? 'bg-stone-100 text-stone-700';
                $foto = $fotoAcara[$loop->index % count($fotoAcara)];
            @endphp
            <article class="overflow-hidden rounded-2xl border border-peach/80 bg-white/35 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <img src="{{ asset('images/'.$foto) }}" alt="Dokumentasi penampilan {{ $e->nama }}" class="h-40 w-full object-cover sm:h-44">
                <div class="p-4">
                    <div class="flex items-center justify-between gap-2">
                        <p class="inline-flex items-center gap-2 text-sm text-ink/70">
                            <svg class="h-4 w-4 shrink-0 text-ink/75" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>
                            {{ $e->tanggal->translatedFormat('j F Y') }}
                        </p>
                        <span class="inline-flex shrink-0 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                    </div>
                    <h2 class="mt-2 font-serif text-lg font-semibold leading-snug">{{ $e->nama }}</h2>
                    <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-ink/65">
                        <span class="inline-flex items-center gap-1">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                            {{ $e->lokasi }}
                        </span>
                        <span aria-hidden="true">|</span>
                        <span class="inline-flex items-center gap-1">
                            <svg class="h-3.5 w-3.5 shrink-0 text-gold" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 4 5v6c0 5.1 3.4 9.8 8 11 4.6-1.2 8-5.9 8-11V5l-8-3Zm0 4a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm0 12.2a7 7 0 0 1-4.5-2.7c.1-1.5 3-2.3 4.5-2.3s4.4.8 4.5 2.3a7 7 0 0 1-4.5 2.7Z"/></svg>
                            {{ $e->jenis_penampilan }}
                        </span>
                    </div>
                    @if($e->deskripsi)<p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $e->deskripsi }}</p>@endif
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-peach bg-peach/45 px-5 py-6 text-center text-sm font-medium text-ink/75 sm:col-span-2 lg:col-span-3">
                Belum ada acara yang tercatat.
            </div>
        @endforelse
    </div>
    @if($events->hasPages())
        <div class="mt-7">{{ $events->links() }}</div>
    @endif
</section>
@endsection