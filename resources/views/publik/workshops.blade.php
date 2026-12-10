@extends('layouts.public')
@section('title', 'Workshop - Ni Pollok')

@section('hero')
<section class="relative flex min-h-[350px] items-center overflow-hidden bg-ink pt-[76px] text-white">
    <img src="{{ asset('images/hero-dancer.jpg') }}" alt="Penari Bali tampil di panggung" class="absolute inset-0 h-full w-full object-cover object-[60%_center]">
    <div class="absolute inset-0 bg-gradient-to-r from-ink/85 via-ink/60 to-ink/20" aria-hidden="true"></div>
    <div class="relative mx-auto w-full max-w-7xl px-6 py-12 lg:px-12">
        <span class="mb-4 block h-0.5 w-12 bg-peach" aria-hidden="true"></span>
        <h1 class="font-serif text-3xl font-semibold sm:text-4xl md:text-5xl">Workshop</h1>
        <p class="mt-3 max-w-lg text-sm leading-6 text-white/90 sm:text-base">Belajar seni dan budaya Bali bersama Ni Pollok. Tingkatkan keterampilan, kenali budaya, dan berkarya bersama.</p>
    </div>
</section>
@endsection

@section('content')
<section class="bg-cream pb-12 pt-9 sm:pt-10">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <nav aria-label="Filter kategori workshop" class="flex flex-wrap gap-2">
                @php
                    $categories = ['' => 'Semua', 'Tari' => 'Tari', 'Seni Rupa' => 'Seni Rupa', 'Karawitan' => 'Karawitan'];
                @endphp
                @foreach($categories as $value => $label)
                    <a href="{{ route('workshops.index', array_filter(['kategori' => $value ?: null, 'q' => $q ?: null])) }}" @class([
                        'inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold transition',
                        'bg-ink text-white shadow-sm' => $kategori === $value || (! $kategori && ! $value),
                        'bg-peach/45 text-ink hover:bg-peach' => $kategori !== $value && ($kategori || $value),
                    ])>{{ $label }}</a>
                @endforeach
            </nav>

            <form method="GET" action="{{ route('workshops.index') }}" class="relative w-full sm:max-w-xs">
                @if($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
                <label for="q" class="sr-only">Cari workshop</label>
                <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/60" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 4.5 4.5"/></svg>
                <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Cari workshop..." class="w-full rounded-full border border-peach bg-white/60 py-2.5 pl-11 pr-4 text-sm text-ink placeholder:text-ink/50 focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
            </form>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($workshops as $w)
                @php
                    $judulWorkshop = mb_strtolower($w->judul);
                    $image = $w->foto_path ? asset('storage/'.$w->foto_path) : asset(match (true) {
                        str_contains($judulWorkshop, 'wayang') => 'images/wayang-puppets.jpg',
                        str_contains($judulWorkshop, 'rupa'), str_contains($judulWorkshop, 'lukis'), str_contains($judulWorkshop, 'kerajinan') => 'images/pottery-wheel.jpg',
                        str_contains($judulWorkshop, 'gamelan'), str_contains($judulWorkshop, 'tabuh'), str_contains($judulWorkshop, 'karawitan') => 'images/balinese-painting.jpg',
                        default => 'images/hero-dancer.jpg',
                    });
                    $statusKey = $w->statusPendaftaran();
                    $statusLabel = $w->labelStatusPendaftaran();
                    $statusClass = ['pendaftaran_dibuka' => 'bg-emerald-100 text-emerald-900', 'segera_dibuka' => 'bg-sky-100 text-sky-900', 'berlangsung' => 'bg-sky-100 text-sky-900', 'kuota_penuh' => 'bg-amber-100 text-amber-950', 'pendaftaran_ditutup' => 'bg-amber-100 text-amber-950', 'selesai' => 'bg-stone-200 text-stone-700', 'dibatalkan' => 'bg-red-100 text-red-900'][$statusKey] ?? 'bg-stone-100 text-stone-700';
                @endphp
                <article class="group relative h-[360px] overflow-hidden rounded-2xl bg-ink shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg sm:h-[380px]">
                    <img src="{{ $image }}" alt="Foto {{ $w->judul }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                    <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/65 to-transparent"></div>
                    <div class="absolute inset-x-3 top-3 flex flex-wrap items-start justify-between gap-2">
                        <time datetime="{{ $w->tanggal->toDateString() }}" class="inline-flex items-center gap-1.5 rounded-full bg-cream px-3 py-1.5 text-xs font-bold text-ink shadow-sm">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>
                            {{ $w->tanggal->translatedFormat('d M Y') }}
                        </time>
                        <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                    </div>
                    <div class="absolute inset-x-0 bottom-0 p-4 text-white sm:p-5">
                        <h2 class="break-words font-serif text-xl font-semibold leading-snug">{{ $w->judul }}</h2>
                        <p class="mt-2 flex items-start gap-2 text-sm text-white/90">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                            <span>{{ $w->lokasi }}</span>
                        </p>
                        @if($w->waktu_mulai || $w->waktu_selesai)
                            <p class="mt-1 text-sm text-white/90">{{ $w->waktu_mulai ? substr($w->waktu_mulai, 0, 5) : '' }}@if($w->waktu_mulai && $w->waktu_selesai)&#8211;@endif{{ $w->waktu_selesai ? substr($w->waktu_selesai, 0, 5) : '' }} WITA</p>
                        @endif
                        <div class="mt-3 flex items-center justify-between gap-3">
                            <span class="font-bold">{{ $w->biaya > 0 ? 'Rp '.number_format($w->biaya, 0, ',', '.') : 'Gratis' }}</span>
                            <a href="{{ route('workshop.show', $w) }}" class="btn rounded-full bg-cream px-4 py-2 text-sm font-bold text-ink transition hover:bg-peach">Daftar</a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="rounded-2xl border border-peach bg-white/50 px-5 py-10 text-center text-sm text-ink/65 sm:col-span-2 lg:col-span-3">{{ $q || $kategori ? 'Tidak ada workshop yang cocok dengan pencarian ini.' : 'Belum ada workshop.' }}</p>
            @endforelse
        </div>

        @if($workshops->hasPages())
            <div class="mt-8 flex flex-col items-center justify-between gap-4 sm:flex-row">
                <p class="text-sm text-ink/60">Menampilkan {{ $workshops->firstItem() }}ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Å“{{ $workshops->lastItem() }} dari {{ $workshops->total() }} hasil</p>
                <div>{{ $workshops->onEachSide(1)->links() }}</div>
            </div>
        @elseif($workshops->total())
            <p class="mt-7 text-center text-sm text-ink/60">Menampilkan {{ $workshops->total() }} workshop</p>
        @endif
    </div>
</section>
@endsection
