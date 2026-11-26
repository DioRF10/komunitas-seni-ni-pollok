@extends('layouts.public')
@section('title', 'Masuk - Ni Pollok')
@section('hero') @include('publik._banner', ['judul' => 'Masuk', 'sub' => 'Untuk pengurus dan anggota komunitas.']) @endsection
@section('content')
<section class="relative mx-auto -mt-10 max-w-md px-6">
    <div class="card">
        <x-alert />
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <x-input name="email" label="Email" type="email" required autofocus />
            <x-input name="password" label="Kata sandi" type="password" required />
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="rounded"> Ingat saya</label>
            <button class="btn btn-primary w-full">Masuk</button>
        </form>
        <p class="mt-5 text-center text-sm text-ink/70">Belum menjadi anggota? <a class="font-semibold text-ink underline" href="{{ route('register') }}">Daftar sekarang</a></p>
    </div>
</section>
@endsection
