@extends('layouts.public')
@section('title', 'Workshop - Ni Pollok')

@section('hero')
<section class="relative flex min-h-[350px] items-center overflow-hidden bg-ink pt-[76px] text-white">
    <img src="{{ asset('images/hero-dancer.jpg') }}" alt="Penari Bali tampil di panggung" class="absolute inset-0 h-full w-full object-cover object-[60%_center]">
    <div class="absolute inset-0 bg-gradient-to-r from-ink/85 via-ink/60 to-ink/20" aria-hidden="true"></div>
    <div class="relative mx-auto w-full max-w-7xl px-6 py-12 lg:px-12">
        <span class="mb-4 block h-0.5 w-12 bg-peach" aria-hidden="true"></span>
        <h1 class="font-serif text-4xl font-semibold md:text-5xl">Workshop</h1>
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
                    $statusLabel = ['dibuka' => 'Pendaftaran Dibuka', 'ditutup' => 'Pendaftaran Ditutup', 'selesai' => 'Selesai'][$w->status] ?? ucfirst($w->status);
                    $statusClass = ['dibuka' => 'bg-emerald-100 text-emerald-900', 'ditutup' => 'bg-amber-100 text-amber-950', 'selesai' => 'bg-stone-200 text-stone-700'][$w->status] ?? 'bg-stone-100 text-stone-700';
                @endphp
                <a href="{{ route('workshop.show', $w) }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-peach/70 bg-white/55 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
                    <div class="relative aspect-[16/9] overflow-hidden bg-peach/40">
                        <img src="{{ $image }}" alt="Foto {{ $w->judul }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                        <time datetime="{{ $w->tanggal->toDateString() }}" class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-cream/95 px-3 py-1.5 text-xs font-semibold text-ink shadow-sm">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>
                            {{ $w->tanggal->translatedFormat('d M Y') }}
                        </time>
                        <span class="absolute right-3 top-3 rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                    </div>
                    <div class="flex flex-1 flex-col p-4 sm:p-5">
                        <h2 class="font-serif text-lg font-semibold leading-snug text-ink">{{ $w->judul }}</h2>
                        <p class="mt-2 flex items-start gap-2 text-sm text-ink/70">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                            <span>{{ $w->lokasi }}</span>
                        </p>
                        @if($w->waktu_mulai || $w->waktu_selesai)
                            <p class="mt-2 text-sm text-ink/70">{{ $w->waktu_mulai ? substr($w->waktu_mulai, 0, 5) : '' }}{{ $w->waktu_mulai && $w->waktu_selesai ? '–' : '' }}{{ $w->waktu_selesai ? substr($w->waktu_selesai, 0, 5) : '' }} WITA</p>
                        @endif
                        <p class="mt-3 line-clamp-2 text-sm leading-relaxed text-ink/75">{{ $w->deskripsi }}</p>
                        <span class="mt-4 inline-flex w-fit items-center rounded-full bg-peach/50 px-3 py-1.5 text-sm font-bold text-ink">{{ $w->biaya > 0 ? 'Rp '.number_format($w->biaya, 0, ',', '.') : 'Gratis' }}</span>
                    </div>
                </a>
            @empty
                <p class="rounded-2xl border border-peach bg-white/50 px-5 py-10 text-center text-sm text-ink/65 sm:col-span-2 lg:col-span-3">{{ $q || $kategori ? 'Tidak ada workshop yang cocok dengan pencarian ini.' : 'Belum ada workshop.' }}</p>
            @endforelse
        </div>

        @if($workshops->hasPages())
            <div class="mt-8 flex flex-col items-center justify-between gap-4 sm:flex-row">
                <p class="text-sm text-ink/60">Menampilkan {{ $workshops->firstItem() }}–{{ $workshops->lastItem() }} dari {{ $workshops->total() }} hasil</p>
                <div>{{ $workshops->onEachSide(1)->links() }}</div>
            </div>
        @elseif($workshops->total())
            <p class="mt-7 text-center text-sm text-ink/60">Menampilkan {{ $workshops->total() }} workshop</p>
        @endif
    </div>
</section>
@endsection
