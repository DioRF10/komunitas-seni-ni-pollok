@extends('layouts.public')
@section('title', 'Workshop - Ni Pollok')
@section('hero') @include('publik._banner', ['judul' => 'Workshop', 'sub' => 'Belajar seni dan budaya Bali bersama Ni Pollok. Terbuka untuk anggota maupun masyarakat.']) @endsection
@section('content')
<section class="mx-auto max-w-7xl px-6 pt-14 lg:px-12">
    <div class="grid gap-6 md:grid-cols-3">
        @forelse($workshops as $w)
            <a href="{{ route('workshop.show', $w) }}" class="card block transition hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gold">{{ $w->tanggal->translatedFormat('d F Y') }}</p>
                    <x-badge :status="$w->status" />
                </div>
                <h3 class="mt-2 font-serif text-xl font-semibold">{{ $w->judul }}</h3>
                <p class="mt-1 text-sm text-ink/60">{{ $w->lokasi }}</p>
                <p class="mt-3 line-clamp-3 text-sm text-ink/75">{{ $w->deskripsi }}</p>
                <p class="mt-4 text-sm font-semibold">{{ $w->biaya > 0 ? 'Rp '.number_format($w->biaya, 0, ',', '.') : 'Gratis' }}</p>
            </a>
        @empty
            <p class="text-ink/60 md:col-span-3">Belum ada workshop.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $workshops->links() }}</div>
</section>
@endsection
