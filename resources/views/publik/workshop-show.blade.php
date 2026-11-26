@extends('layouts.public')
@section('title', $workshop->judul.' - Ni Pollok')
@section('hero') @include('publik._banner', ['judul' => $workshop->judul, 'sub' => $workshop->tanggal->translatedFormat('l, d F Y').($workshop->waktu_mulai ? ' · '.substr($workshop->waktu_mulai, 0, 5).' WITA' : '').' · '.$workshop->lokasi]) @endsection
@section('content')
@php
    $sisa = $workshop->sisaKuota();
    $penuh = $sisa !== null && $sisa <= 0;
    $user = auth()->user();
@endphp
<section class="mx-auto grid max-w-6xl gap-8 px-6 pt-14 lg:grid-cols-3 lg:px-12">
    <div class="space-y-6 lg:col-span-2">
        <div class="card">
            <h2 class="font-serif text-2xl font-semibold">Tentang workshop</h2>
            <p class="mt-3 whitespace-pre-line text-ink/80">{{ $workshop->deskripsi }}</p>
        </div>
        @if($workshop->pengumuman)
            <div class="rounded-2xl bg-gold/15 p-6 ring-1 ring-gold/30">
                <h3 class="font-semibold">Pengumuman</h3>
                <p class="mt-2 whitespace-pre-line text-sm text-ink/80">{{ $workshop->pengumuman }}</p>
            </div>
        @endif
    </div>

    <aside class="card h-fit">
        <p class="text-sm text-ink/60">Biaya pendaftaran</p>
        <p class="font-serif text-3xl font-semibold">{{ $workshop->biaya > 0 ? 'Rp '.number_format($workshop->biaya, 0, ',', '.') : 'Gratis' }}</p>
        @if($sisa !== null)<p class="mt-1 text-sm text-ink/60">Sisa kuota: {{ $sisa }} dari {{ $workshop->kuota }}</p>@endif

        @if($workshop->status !== 'dibuka')
            <p class="mt-5 rounded-xl bg-ink/5 p-3 text-sm">Pendaftaran workshop ini sedang <strong>{{ $workshop->status }}</strong>.</p>
        @elseif($penuh)
            <p class="mt-5 rounded-xl bg-ink/5 p-3 text-sm">Kuota sudah penuh.</p>
        @else
            <form method="POST" action="{{ route('workshop.register', $workshop) }}" class="mt-5 space-y-4">
                @csrf
                <x-input name="nama" label="Nama lengkap" :value="optional($user?->member)->nama_lengkap" required />
                <x-input name="email" label="Email" type="email" :value="$user?->email" required />
                <x-input name="no_whatsapp" label="Nomor WhatsApp" :value="optional($user?->member)->no_whatsapp" placeholder="08xxxxxxxxxx" required />
                <button class="btn btn-primary w-full">{{ $workshop->biaya > 0 ? 'Daftar & Bayar' : 'Daftar' }}</button>
                @if($workshop->biaya > 0)
                    <p class="text-xs text-ink/50">Pembayaran melalui Xendit. Pada tahap pengembangan ini, pembayaran berjalan dalam mode uji coba (simulasi) dan tidak memotong dana sebenarnya.</p>
                @endif
            </form>
        @endif
    </aside>
</section>
@endsection
