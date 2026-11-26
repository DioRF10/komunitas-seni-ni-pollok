@extends('layouts.public')
@section('title', 'Acara & Penampilan - Ni Pollok')
@section('hero') @include('publik._banner', ['judul' => 'Acara & Penampilan', 'sub' => 'Jejak penampilan Ni Pollok, termasuk Pekan Kesenian Bali (PKB).']) @endsection
@section('content')
<section class="mx-auto max-w-7xl px-6 pt-14 lg:px-12">
    <div class="grid gap-6 md:grid-cols-3">
        @forelse($events as $e)
            <article class="card">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gold">{{ $e->tanggal->translatedFormat('d F Y') }}</p>
                    <x-badge :status="$e->status" />
                </div>
                <h3 class="mt-2 font-serif text-xl font-semibold">{{ $e->nama }}</h3>
                <p class="mt-1 text-sm text-ink/60">{{ $e->jenis_penampilan }} &middot; {{ $e->lokasi }}</p>
                @if($e->deskripsi)<p class="mt-3 text-sm text-ink/75">{{ $e->deskripsi }}</p>@endif
            </article>
        @empty
            <p class="text-ink/60 md:col-span-3">Belum ada acara yang tercatat.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $events->links() }}</div>
</section>
@endsection
