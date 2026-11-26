@extends('layouts.public')
@section('title', 'Status Pendaftaran - Ni Pollok')
@section('hero') @include('publik._banner', ['judul' => 'Status Pendaftaran']) @endsection
@section('content')
<section class="relative mx-auto -mt-10 max-w-xl px-6">
    <div class="card space-y-3">
        <p class="text-sm text-ink/60">{{ $reg->workshop->judul }}</p>
        <p class="font-serif text-2xl font-semibold">{{ $reg->nama }}</p>
        <div class="flex items-center gap-2 text-sm">Pembayaran: <x-badge :status="$reg->status_pembayaran" /></div>

        @if($reg->status_pembayaran === 'paid')
            <p class="rounded-xl bg-emerald-50 p-3 text-sm text-emerald-800">Pendaftaran berhasil. Sampai jumpa pada {{ $reg->workshop->tanggal->translatedFormat('d F Y') }} di {{ $reg->workshop->lokasi }}. Pengurus akan memverifikasi kehadiran Anda.</p>
        @elseif($reg->status_pembayaran === 'pending')
            <p class="rounded-xl bg-amber-50 p-3 text-sm text-amber-800">Pembayaran belum kami terima. Jika baru saja membayar, muat ulang halaman ini beberapa saat lagi.</p>
            @if($reg->payment_url)<a href="{{ $reg->payment_url }}" class="btn btn-primary">Lanjutkan Pembayaran</a>@endif
        @else
            <p class="rounded-xl bg-red-50 p-3 text-sm text-red-800">Tagihan sudah kedaluwarsa. Silakan mendaftar ulang.</p>
            <a href="{{ route('workshop.show', $reg->workshop_id) }}" class="btn btn-primary">Daftar Ulang</a>
        @endif
    </div>
</section>
@endsection
