@extends('layouts.public')
@section('title', 'Daftar Anggota - Ni Pollok')
@section('hero') @include('publik._banner', ['judul' => 'Daftar Anggota', 'sub' => 'Pendaftaran akan diperiksa dan disetujui oleh pengurus.']) @endsection
@section('content')
<section class="relative mx-auto -mt-10 max-w-xl px-6">
    <div class="card">
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <x-input name="nama_lengkap" label="Nama lengkap" required />
            <x-input name="email" label="Email" type="email" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-input name="password" label="Kata sandi" type="password" required />
                <x-input name="password_confirmation" label="Ulangi kata sandi" type="password" required />
            </div>
            <x-textarea name="alamat" label="Alamat" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-input name="no_whatsapp" label="Nomor WhatsApp" placeholder="08xxxxxxxxxx" required />
                <x-input name="tanggal_lahir" label="Tanggal lahir" type="date" required />
            </div>
            <x-input name="minat_seni" label="Bidang / minat seni" placeholder="mis. tari, tabuh, tembang" />
            <button class="btn btn-primary w-full">Kirim Pendaftaran</button>
        </form>
        <p class="mt-5 text-center text-sm text-ink/70">Sudah punya akun? <a class="font-semibold text-ink underline" href="{{ route('login') }}">Masuk</a></p>
    </div>
</section>
@endsection
