@extends('layouts.public')
@section('title', 'Status Pendaftaran - Ni Pollok')
@if($member->status === 'pending')
    @section('head')<meta http-equiv="refresh" content="30">@endsection
@endif
@section('hero')
<section class="mx-auto max-w-7xl px-5 pb-8 pt-28 sm:px-6 lg:px-12 lg:pt-36">
    <span class="mb-4 block h-0.5 w-12 bg-gold"></span>
    <h1 class="font-serif text-4xl font-bold text-ink sm:text-5xl">Status Pendaftaran</h1>
    <p class="mt-3 text-ink/65">Informasi terbaru mengenai pengajuan keanggotaan Anda.</p>
</section>
@endsection
@section('content')
<section class="mx-auto max-w-2xl px-5 pb-16 sm:px-6">
    <div class="rounded-2xl border border-ink/10 bg-white/80 p-6 shadow-sm sm:p-9">
        @if($member->status === 'pending')
            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-800" aria-hidden="true">…</div>
            <h2 class="font-serif text-2xl font-semibold text-ink">Menunggu verifikasi pengurus</h2>
            <p class="mt-3 leading-relaxed text-ink/70">Pendaftaran Anda sudah kami terima. Pengurus akan memeriksa data dan memberikan keputusan paling lama 1x24 jam. Halaman ini diperbarui otomatis setiap 30 detik.</p>
            <p class="mt-5 text-sm text-ink/70">Email akun: <strong class="text-ink">{{ $member->user?->email }}</strong></p>
            <p class="mt-2 text-sm text-ink/70">Simpan kata sandi yang Anda buat saat mendaftar. Kata sandi tidak akan ditampilkan atau dikirim kembali.</p>
        @elseif($member->status === 'aktif')
            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-800" aria-hidden="true">✓</div>
            <h2 class="font-serif text-2xl font-semibold text-ink">Pendaftaran Anda diterima</h2>
            <p class="mt-3 leading-relaxed text-ink/70">Selamat bergabung dengan Komunitas Seni Ni Pollok. Berikut informasi akun untuk masuk:</p>
            <dl class="mt-5 space-y-3 rounded-xl bg-peach/35 p-4 text-sm">
                <div><dt class="text-ink/60">Email</dt><dd class="font-semibold text-ink">{{ $member->user?->email }}</dd></div>
                <div><dt class="text-ink/60">Kata sandi</dt><dd class="font-semibold text-ink">Kata sandi yang Anda buat saat mendaftar</dd></div>
            </dl>
            <a href="{{ route('login') }}" class="btn btn-primary mt-6">Masuk ke akun</a>
        @else
            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-full bg-bata/10 text-bata" aria-hidden="true">!</div>
            <h2 class="font-serif text-2xl font-semibold text-ink">Pendaftaran belum dapat diterima</h2>
            <p class="mt-3 leading-relaxed text-ink/70">Mohon maaf, pengurus belum dapat menerima pendaftaran Anda saat ini. Silakan hubungi pengurus jika Anda memerlukan informasi lebih lanjut.</p>
        @endif
    </div>
</section>
@endsection
