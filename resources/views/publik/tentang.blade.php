@extends('layouts.public')
@section('title', 'Tentang - Ni Pollok')
@section('hero') @include('publik._banner', ['judul' => 'Tentang Ni Pollok', 'sub' => 'Komunitas seni dan budaya Bali di Denpasar.']) @endsection
@section('content')
<section class="mx-auto max-w-4xl space-y-6 px-6 pt-14 text-lg leading-relaxed text-ink/80 lg:px-0">
    <p>Komunitas Seni Ni Pollok adalah komunitas yang bergerak dalam bidang seni dan budaya Bali. Kami menjadi ruang bagi masyarakat untuk belajar, berkarya, berbagi, dan mengembangkan kegiatan seni.</p>
    <p>Anggota berlatih secara rutin, tampil dalam berbagai acara termasuk Pekan Kesenian Bali (PKB), dan komunitas berencana membuka workshop seni dan budaya yang dapat diikuti oleh anggota maupun masyarakat umum.</p>
    <p>Melalui website ini, kegiatan komunitas dikelola secara terstruktur, sementara dokumentasi dan informasi acara dapat diakses oleh siapa saja.</p>
    <div class="grid gap-4 pt-4 sm:grid-cols-3">
        <div class="card text-center"><p class="font-serif text-xl font-semibold">Berlatih</p><p class="mt-1 text-sm text-ink/70">Sesi latihan rutin anggota</p></div>
        <div class="card text-center"><p class="font-serif text-xl font-semibold">Tampil</p><p class="mt-1 text-sm text-ink/70">Acara dan penampilan seni</p></div>
        <div class="card text-center"><p class="font-serif text-xl font-semibold">Berbagi</p><p class="mt-1 text-sm text-ink/70">Workshop terbuka untuk umum</p></div>
    </div>
</section>
@endsection
