@extends('layouts.public')
@section('title', 'Acara & Penampilan - Ni Pollok')

@section('hero')
<section class="relative flex min-h-[350px] items-center overflow-hidden bg-ink pt-[76px] text-white">
    <img src="{{ asset('images/hero-dancer.jpg') }}" alt="Penari Bali tampil di panggung" class="absolute inset-0 h-full w-full object-cover object-[60%_center] sepia-[.28]">
    <div class="absolute inset-0 bg-gradient-to-r from-[#3b2519]/90 via-[#593923]/70 to-[#704a30]/45" aria-hidden="true"></div>
    <div class="relative mx-auto w-full max-w-7xl px-6 py-12 lg:px-12">
        <span class="mb-4 block h-0.5 w-12 bg-peach" aria-hidden="true"></span>
        <h1 class="break-words font-serif text-3xl font-semibold sm:text-4xl md:text-5xl">Acara &amp; Penampilan</h1>
        <p class="mt-3 max-w-2xl text-white/90">Jejak penampilan Ni Pollok, termasuk Pekan Kesenian Bali (PKB).</p>
    </div>
</section>
@endsection

@section('content')
<section class="bg-cream pb-14 pt-8 sm:pt-10">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        @if($upcomingEvent)
            @php
                $upcomingStatus = ['rencana' => 'Acara Terdekat', 'berlangsung' => 'Sedang Berlangsung'][$upcomingEvent->status] ?? 'Acara Terdekat';
                $upcomingDate = $upcomingEvent->tanggal->translatedFormat('j F Y');
            @endphp
            <article class="relative mb-10 flex flex-col gap-4 overflow-hidden rounded-3xl bg-peach/45 p-5 shadow-sm sm:flex-row sm:items-center sm:gap-5 sm:px-6 sm:py-5">
                <div class="relative flex h-14 w-14 shrink-0 items-center justify-center text-ink">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="16" rx="2"/><path stroke-linecap="round" d="M8 3v4m8-4v4M4 10h16m-8 3v4m-2-2h4"/></svg>
                </div>
                <div class="relative min-w-0 flex-1">
                    <span class="inline-flex rounded-full bg-gold/20 px-3 py-1 text-xs font-semibold text-ink">{{ $upcomingStatus }}</span>
                    <div class="mt-1.5 flex flex-col gap-x-4 gap-y-1 sm:flex-row sm:flex-wrap sm:items-center">
                        <h2 class="font-serif text-lg font-semibold text-ink sm:text-xl">{{ $upcomingEvent->nama }}</h2>
                        <span class="hidden text-ink/35 sm:inline" aria-hidden="true">|</span>
                        <span class="inline-flex items-center gap-1.5 text-sm text-ink/70"><svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>{{ $upcomingDate }}</span>
                        <span class="inline-flex items-center gap-1.5 text-sm text-ink/70"><svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>{{ $upcomingEvent->lokasi }}</span>
                    </div>
                </div>
                <button type="button" class="group/link inline-flex shrink-0 items-center gap-2 rounded-full px-1.5 py-1.5 text-sm font-semibold text-ink/80 transition hover:text-gold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2" @click="$dispatch('open-event-detail', { title: @js($upcomingEvent->nama), status: @js($upcomingStatus), date: @js($upcomingDate), location: @js($upcomingEvent->lokasi), type: @js($upcomingEvent->jenis_penampilan), description: @js($upcomingEvent->deskripsi) })">Baca selengkapnya <span aria-hidden="true" class="transition-transform group-hover/link:translate-x-0.5">→</span></button>
            </article>
        @endif

        <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold tracking-wide text-gold">Jadwal dan cerita panggung</p>
                <h2 class="mt-1 font-serif text-2xl font-semibold text-ink sm:text-3xl">Daftar Acara &amp; Penampilan</h2>
                <p class="mt-1 text-sm text-ink/60">{{ $events->total() }} acara tercatat</p>
            </div>
            <form method="GET" action="{{ route('events.index') }}" class="w-full sm:w-auto">
                <label for="urut" class="sr-only">Urutkan acara</label>
                <select id="urut" name="urut" onchange="this.form.submit()" class="w-full cursor-pointer rounded-full border border-peach bg-white/55 px-4 py-2.5 text-sm font-medium text-ink focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20 sm:min-w-36">
                    <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                    <option value="terlama" @selected($sort === 'terlama')>Terlama</option>
                </select>
            </form>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($events as $e)
                @php
                    $statusLabel = ['rencana' => 'Direncanakan', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'batal' => 'Dibatalkan'][$e->status] ?? ucfirst($e->status);
                    $statusClass = ['rencana' => 'bg-amber-200/70 text-amber-950', 'berlangsung' => 'bg-emerald-200/70 text-emerald-950', 'selesai' => 'bg-stone-200 text-stone-700', 'batal' => 'bg-red-200/70 text-red-900'][$e->status] ?? 'bg-stone-100 text-stone-700';
                    $eventDate = $e->tanggal->translatedFormat('j F Y');
                @endphp
                <article class="group relative isolate flex min-h-[290px] flex-col justify-between overflow-hidden rounded-2xl bg-ink p-4 text-white shadow-md transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:min-h-[320px] sm:p-5">
                    <img src="{{ asset('images/tentang-komunitas.jpeg') }}" alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 -z-20 h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-ink/50 via-ink/15 to-ink/90" aria-hidden="true"></div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold shadow-sm backdrop-blur-sm {{ $statusClass }}">{{ $statusLabel }}</span>
                        <time datetime="{{ $e->tanggal->toDateString() }}" class="inline-flex items-center gap-1.5 rounded-full bg-ink/30 px-3 py-1.5 text-xs font-medium text-white backdrop-blur-sm">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>
                            {{ $eventDate }}
                        </time>
                    </div>
                    <div>
                    <h3 class="mt-4 font-serif text-xl font-semibold leading-snug text-white">{{ $e->nama }}</h3>
                    <p class="mt-2 flex items-start gap-2 text-sm leading-relaxed text-white/80">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-peach" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                        <span>{{ $e->lokasi }}</span>
                    </p>
                    <div class="mt-auto flex items-center justify-between gap-3 pt-4">
                        <span class="rounded-full border border-white/35 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white backdrop-blur-sm">{{ $e->jenis_penampilan }}</span>
                        <button type="button" class="btn btn-cream btn-sm shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white" @click="$dispatch('open-event-detail', { title: @js($e->nama), status: @js($statusLabel), date: @js($eventDate), location: @js($e->lokasi), type: @js($e->jenis_penampilan), description: @js($e->deskripsi) })">Detail</button>
                    </div>
                    </div>
                </article>
            @empty
                <div class="rounded-3xl bg-white/65 px-5 py-14 text-center shadow-sm sm:col-span-2 lg:col-span-3">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center text-gold" aria-hidden="true">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>
                    </span>
                    <p class="mt-4 font-serif text-xl font-semibold text-ink">Belum ada acara yang tercatat</p>
                    <p class="mt-1 text-sm text-ink/60">Kunjungi kembali untuk melihat jadwal penampilan berikutnya.</p>
                </div>
            @endforelse
        </div>

        @if($events->hasPages())
            <div class="mt-7 flex justify-center">{{ $events->onEachSide(1)->links() }}</div>
        @endif
    </div>
</section>
@endsection
