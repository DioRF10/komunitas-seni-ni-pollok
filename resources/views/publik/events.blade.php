@extends('layouts.public')
@section('title', 'Acara & Penampilan - Ni Pollok')

@section('hero')
<section class="relative overflow-hidden bg-cream pb-7 pt-28 md:pt-32">
    <div class="pointer-events-none absolute -right-12 bottom-0 h-52 w-72 rounded-tl-[100%] bg-gradient-to-tl from-peach/50 to-transparent" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-6 lg:px-12">
        <span class="garis-emas"></span>
        <h1 class="font-serif text-4xl font-semibold md:text-5xl">Acara &amp; Penampilan</h1>
        <p class="mt-3 max-w-2xl text-ink/70">Jejak penampilan Ni Pollok, termasuk Pekan Kesenian Bali (PKB).</p>
    </div>
</section>
@endsection

@section('content')
<section class="bg-cream pb-12 pt-2">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        @if($upcomingEvent)
            @php
                $upcomingStatus = ['rencana' => 'Acara Terdekat', 'berlangsung' => 'Sedang Berlangsung'][$upcomingEvent->status] ?? 'Acara Terdekat';
                $upcomingDate = $upcomingEvent->tanggal->translatedFormat('j F Y');
            @endphp
            <article class="mb-8 flex flex-col gap-4 rounded-3xl border border-peach bg-peach/45 p-5 sm:flex-row sm:items-center sm:gap-5 sm:px-6 sm:py-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-peach text-ink">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="16" rx="2"/><path stroke-linecap="round" d="M8 3v4m8-4v4M4 10h16m-8 3v4m-2-2h4"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="inline-flex rounded-full bg-gold/20 px-3 py-1 text-xs font-semibold text-ink">{{ $upcomingStatus }}</span>
                    <div class="mt-1.5 flex flex-col gap-x-4 gap-y-1 sm:flex-row sm:flex-wrap sm:items-center">
                        <h2 class="font-serif text-lg font-semibold text-ink sm:text-xl">{{ $upcomingEvent->nama }}</h2>
                        <span class="hidden text-ink/35 sm:inline" aria-hidden="true">|</span>
                        <span class="inline-flex items-center gap-1.5 text-sm text-ink/70"><svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>{{ $upcomingDate }}</span>
                        <span class="inline-flex items-center gap-1.5 text-sm text-ink/70"><svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>{{ $upcomingEvent->lokasi }}</span>
                    </div>
                </div>
                <button type="button" class="btn btn-primary shrink-0" @click="$dispatch('open-event-detail', { title: @js($upcomingEvent->nama), status: @js($upcomingStatus), date: @js($upcomingDate), location: @js($upcomingEvent->lokasi), type: @js($upcomingEvent->jenis_penampilan), description: @js($upcomingEvent->deskripsi) })">Lihat Detail <span aria-hidden="true">→</span></button>
            </article>
        @endif

        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-serif text-2xl font-semibold text-ink">Daftar Acara &amp; Penampilan</h2>
            <form method="GET" action="{{ route('events.index') }}" class="w-full sm:w-auto">
                <label for="urut" class="sr-only">Urutkan acara</label>
                <select id="urut" name="urut" onchange="this.form.submit()" class="w-full cursor-pointer rounded-full border border-peach bg-white/55 px-4 py-2.5 text-sm font-medium text-ink focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20 sm:min-w-36">
                    <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                    <option value="terlama" @selected($sort === 'terlama')>Terlama</option>
                </select>
            </form>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($events as $e)
                @php
                    $statusLabel = ['rencana' => 'Direncanakan', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'batal' => 'Dibatalkan'][$e->status] ?? ucfirst($e->status);
                    $statusClass = ['rencana' => 'bg-amber-200/70 text-amber-950', 'berlangsung' => 'bg-emerald-200/70 text-emerald-950', 'selesai' => 'bg-stone-200 text-stone-700', 'batal' => 'bg-red-200/70 text-red-900'][$e->status] ?? 'bg-stone-100 text-stone-700';
                    $eventDate = $e->tanggal->translatedFormat('j F Y');
                @endphp
                <article class="flex min-h-48 flex-col rounded-2xl border border-peach/80 bg-white/55 p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-gold/40 hover:shadow-md sm:p-5">
                    <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                    <p class="mt-4 inline-flex items-center gap-2 text-sm text-ink/75">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>
                        {{ $eventDate }}
                    </p>
                    <h3 class="mt-2 font-serif text-lg font-semibold leading-snug text-ink">{{ $e->nama }}</h3>
                    <p class="mt-2 flex items-start gap-2 text-sm text-ink/70">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                        <span>{{ $e->lokasi }}</span>
                    </p>
                    <div class="mt-auto border-t border-peach/70 pt-3">
                        <button type="button" class="group/link inline-flex items-center gap-2 rounded-full bg-peach/45 px-3 py-1.5 text-xs font-semibold text-ink/80 transition hover:bg-ink hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2" @click="$dispatch('open-event-detail', { title: @js($e->nama), status: @js($statusLabel), date: @js($eventDate), location: @js($e->lokasi), type: @js($e->jenis_penampilan), description: @js($e->deskripsi) })">Baca selengkapnya <span aria-hidden="true" class="transition-transform group-hover/link:translate-x-0.5">→</span></button>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-peach bg-white/45 px-5 py-10 text-center text-sm text-ink/70 sm:col-span-2 lg:col-span-3">Belum ada acara yang tercatat.</div>
            @endforelse
        </div>

        @if($events->hasPages())
            <div class="mt-7 flex justify-center">{{ $events->onEachSide(1)->links() }}</div>
        @endif
    </div>
</section>
@endsection
