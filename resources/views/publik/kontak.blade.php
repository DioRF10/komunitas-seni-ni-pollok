@extends('layouts.public')
@section('title', 'Kontak - Ni Pollok')
@section('hero') @include('publik._banner', ['judul' => 'Kontak', 'sub' => 'Temui dan hubungi Komunitas Seni Ni Pollok.']) @endsection
@section('content')
<section class="mx-auto grid max-w-4xl gap-6 px-6 pt-14 md:grid-cols-2 lg:px-0">
    <div class="card">
        <h2 class="font-serif text-xl font-semibold">Alamat</h2>
        <p class="mt-2 text-ink/75">{{ config('komunitas.alamat') }}</p>
    </div>
    <div class="card">
        <h2 class="font-serif text-xl font-semibold">Hubungi Kami</h2>
        <ul class="mt-2 space-y-2 text-ink/75">
            @if(config('komunitas.whatsapp'))<li>WhatsApp: <a class="underline" href="https://wa.me/{{ config('komunitas.whatsapp') }}" target="_blank" rel="noopener">{{ config('komunitas.whatsapp') }}</a></li>@endif
            @if(config('komunitas.instagram'))<li>Instagram: <a class="underline" href="https://instagram.com/{{ config('komunitas.instagram') }}" target="_blank" rel="noopener">&#64;{{ config('komunitas.instagram') }}</a></li>@endif
            @if(! config('komunitas.whatsapp') && ! config('komunitas.instagram'))<li class="text-ink/50">Isi KOMUNITAS_WHATSAPP dan KOMUNITAS_INSTAGRAM pada file .env.</li>@endif
        </ul>
    </div>
</section>
@endsection
