@extends('layouts.public')
@section('title', 'Dokumentasi - Ni Pollok')
@section('hero') @include('publik._banner', ['judul' => 'Dokumentasi', 'sub' => 'Foto dan video kegiatan serta penampilan Ni Pollok.']) @endsection
@section('content')
<section class="mx-auto max-w-7xl px-6 pt-14 lg:px-12">
    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
        @forelse($items as $g) @include('publik._galeri-item', ['g' => $g]) @empty
            <p class="col-span-full text-ink/60">Belum ada dokumentasi.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $items->links() }}</div>
</section>
@endsection
