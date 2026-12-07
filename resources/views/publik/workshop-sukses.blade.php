@extends('layouts.public')
@section('title', 'Status Pendaftaran - Ni Pollok')
@section('hero')
<section class="relative flex min-h-[350px] items-center overflow-hidden bg-ink pt-[76px] text-white">
    <img src="{{ asset('images/hero-dancer.jpg') }}" alt="Penari Bali tampil di panggung" class="absolute inset-0 h-full w-full object-cover object-[60%_center]">
    <div class="absolute inset-0 bg-gradient-to-r from-ink/85 via-ink/60 to-ink/20" aria-hidden="true"></div>
    <div class="relative mx-auto w-full max-w-7xl px-6 py-12 lg:px-12">
        <span class="mb-4 block h-0.5 w-12 bg-peach" aria-hidden="true"></span>
        <h1 class="font-serif text-4xl font-semibold md:text-5xl">Workshop</h1>
        <p class="mt-3 max-w-lg text-sm leading-6 text-white/90 sm:text-base">Belajar seni dan budaya Bali bersama Ni Pollok. Tingkatkan keterampilan, kenali budaya, dan berkarya bersama.</p>
    </div>
</section>
@endsection
@section('content')
@php
    $workshop = $reg->workshop;
    $dibayar = $reg->status_pembayaran === 'paid';
    $dibatalkan = $reg->status_pembayaran === 'batal';
    $totalBiaya = (int) $workshop->biaya * (int) $reg->jumlah_peserta;
    $waktuWorkshop = $workshop->waktu_mulai ? substr($workshop->waktu_mulai, 0, 5) : null;
    if ($workshop->waktu_selesai) $waktuWorkshop .= ($waktuWorkshop ? '–' : '').substr($workshop->waktu_selesai, 0, 5);
@endphp
<section class="mx-auto max-w-6xl px-6 pb-14 pt-8 lg:px-12" x-data="{ kuitansiTerbuka: false }">
    <div class="mb-6">
        <span class="mb-3 block h-0.5 w-12 bg-gold" aria-hidden="true"></span>
        <h1 class="font-serif text-3xl font-semibold sm:text-4xl">Status Pendaftaran</h1>
        <p class="mt-2 text-sm text-ink/70 sm:text-base">Cek status pendaftaran workshop Anda di bawah ini.</p>
    </div>
    <div class="rounded-2xl border border-peach/80 bg-white/70 p-5 shadow-sm sm:p-8">
        <div class="border-b border-peach/70 pb-6">
            <div class="min-w-0">
                <h2 class="font-serif text-2xl font-semibold leading-snug sm:text-3xl">{{ $workshop->judul }}</h2>
                <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-sm text-ink/70">
                    <span class="inline-flex items-center gap-2"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>{{ $workshop->tanggal->translatedFormat('d M Y') }}</span>
                    <span aria-hidden="true" class="hidden sm:inline">|</span>
                    <span class="inline-flex items-center gap-2"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 22s7-7.1 7-13a7 7 0 1 0-14 0c0 5.9 7 13 7 13Zm0-10a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z"/></svg>{{ $workshop->lokasi }}</span>
                    @if($waktuWorkshop)<span aria-hidden="true" class="hidden sm:inline">|</span><span class="inline-flex items-center gap-2">{{ $waktuWorkshop }} WITA</span>@endif
                </div>
            </div>
        </div>

        <div class="mt-6 rounded-2xl bg-gradient-to-br from-peach/35 to-cream p-5 text-center sm:p-8">
            @if($dibayar)
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-600 text-white" aria-hidden="true"><svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                <h1 class="mt-3 font-serif text-2xl font-semibold sm:text-3xl">Pendaftaran Anda Berhasil!</h1>
                <p class="mx-auto mt-2 max-w-2xl leading-relaxed text-ink/70">Terima kasih telah mendaftar pada workshop ini. Berikut informasi status pendaftaran Anda.</p>
            @elseif($reg->status_pembayaran === 'pending')
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-amber-500 text-white" aria-hidden="true"><svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                <h1 class="mt-3 font-serif text-2xl font-semibold sm:text-3xl">Menunggu Pembayaran</h1>
                @if($reg->payment_url)
                    <p class="mx-auto mt-2 max-w-2xl leading-relaxed text-ink/70">Selesaikan pembayaran agar pendaftaran workshop Anda berhasil. Jika baru saja membayar, status akan diperbarui setelah pembayaran kami terima.</p>
                @else
                    <p class="mx-auto mt-2 max-w-2xl leading-relaxed text-ink/70">Pendaftaran Anda sudah tersimpan. Integrasi pembayaran belum diaktifkan, sehingga status saat ini menunggu pembayaran.</p>
                @endif
            @elseif($dibatalkan)
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-600 text-white" aria-hidden="true"><span class="text-3xl">!</span></div>
                <h1 class="mt-3 font-serif text-2xl font-semibold sm:text-3xl">Pendaftaran Dibatalkan</h1>
                <p class="mx-auto mt-2 max-w-2xl leading-relaxed text-ink/70">Pendaftaran dan tagihan ini sudah dibatalkan. Kuota telah tersedia kembali.</p>
            @else
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-600 text-white" aria-hidden="true"><span class="text-3xl">!</span></div>
                <h1 class="mt-3 font-serif text-2xl font-semibold sm:text-3xl">Tagihan Kedaluwarsa</h1>
                <p class="mx-auto mt-2 max-w-2xl leading-relaxed text-ink/70">Tagihan ini sudah kedaluwarsa. Silakan mendaftar kembali untuk mengikuti workshop.</p>
            @endif

            <div class="mt-6 grid gap-4 rounded-xl border border-peach/80 bg-white/70 p-4 text-left sm:grid-cols-2 sm:p-5 lg:grid-cols-3">
                <div><p class="text-sm text-ink/60">Nama Peserta</p><p class="mt-1 font-semibold">{{ \Illuminate\Support\Str::title($reg->nama) }}</p></div>
                <div><p class="text-sm text-ink/60">Email</p><p class="mt-1 break-all font-semibold">{{ $reg->email }}</p></div>
                <div><p class="text-sm text-ink/60">Nomor WhatsApp</p><p class="mt-1 font-semibold">{{ $reg->no_whatsapp }}</p></div>
                <div><p class="text-sm text-ink/60">Jumlah Peserta</p><p class="mt-1 font-semibold">{{ $reg->jumlah_peserta }} orang</p></div>
                <div><p class="text-sm text-ink/60">Biaya per Peserta</p><p class="mt-1 font-semibold">{{ $workshop->biaya > 0 ? 'Rp '.number_format($workshop->biaya, 0, ',', '.') : 'Gratis' }}</p></div>
                <div><p class="text-sm text-ink/60">Total Biaya</p><p class="mt-1 font-semibold">{{ $totalBiaya > 0 ? 'Rp '.number_format($totalBiaya, 0, ',', '.') : 'Gratis' }}</p></div>
                <div><p class="text-sm text-ink/60">Status Pembayaran</p>
                    @if($dibayar)<span class="mt-1 inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1 text-sm font-semibold text-emerald-800"><span aria-hidden="true">✓</span> Lunas</span>
                    @elseif($reg->status_pembayaran === 'pending')<x-badge :status="$reg->status_pembayaran" />
                    @elseif($dibatalkan)<x-badge status="batal" />
                    @else<x-badge :status="$reg->status_pembayaran" />@endif
                </div>
            </div>

            <div class="mt-6 flex flex-col items-center gap-3">
                @if($dibayar)
                    <button type="button" @click="kuitansiTerbuka = true" class="btn btn-primary inline-flex min-w-64 items-center justify-center gap-3"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5" stroke-linecap="round"/></svg>Lihat Kwitansi</button>
                    <p class="text-sm text-ink/60">Unduh kuitansi sebagai PDF, lalu cetak dari file PDF tersebut.</p>
                @elseif($reg->status_pembayaran === 'pending')
                    @if($reg->payment_url)<a href="{{ $reg->payment_url }}" class="btn btn-primary inline-flex min-w-64 justify-center">Lanjutkan Pembayaran <span class="ml-2" aria-hidden="true">→</span></a>@endif
                    <form method="POST" action="{{ route('workshop.cancel', $reg->external_id) }}" class="w-full max-w-xs">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-red-200 px-4 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-50">Batalkan Pendaftaran</button>
                    </form>
                    <a href="{{ route('workshop.show', $workshop) }}" class="text-sm font-semibold text-ink/70 underline">Kembali ke detail workshop</a>
                @else
                    <a href="{{ route('workshop.show', $workshop) }}" class="btn btn-primary inline-flex min-w-64 justify-center">Daftar Ulang <span class="ml-2" aria-hidden="true">→</span></a>
                @endif
                @error('cancel')<p class="max-w-md rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <aside class="mt-6 flex gap-4 rounded-2xl bg-peach/45 p-5 sm:items-center sm:px-6">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-ink text-xl font-bold text-white" aria-hidden="true">i</span>
        <div><h2 class="font-semibold">Informasi Penting</h2><p class="mt-1 text-sm leading-relaxed text-ink/70">Jika terdapat kendala, silakan hubungi kami melalui kontak yang tersedia di halaman <a href="{{ route('kontak') }}" class="font-medium text-ink underline">Kontak</a>.</p></div>
    </aside>

    @if($dibayar)
        <div x-cloak x-show="kuitansiTerbuka" x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-ink/60 p-4" role="dialog" aria-modal="true" aria-labelledby="judul-kuitansi" @click.self="kuitansiTerbuka = false" @keydown.escape.window="kuitansiTerbuka = false">
            <div x-show="kuitansiTerbuka" x-transition class="my-auto w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl sm:p-8" @click.stop>
                <div class="text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-600 text-white"><span class="text-2xl">✓</span></div>
                    <h2 id="judul-kuitansi" class="mt-3 font-serif text-2xl font-semibold">Kuitansi Pembayaran</h2>
                    <p class="mt-1 text-sm text-ink/60">Ni Pollok · Komunitas Seni</p>
                </div>
                <div class="my-6 border-y border-dashed border-ink/20 py-5">
                    <p class="text-xs uppercase tracking-wider text-ink/50">Workshop</p><p class="mt-1 font-semibold">{{ $workshop->judul }}</p>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between gap-4"><dt class="text-ink/60">Nomor pendaftaran</dt><dd class="text-right font-medium">{{ $reg->external_id }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-ink/60">Nama peserta</dt><dd class="text-right font-medium">{{ $reg->nama }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-ink/60">Jumlah peserta</dt><dd class="text-right font-medium">{{ $reg->jumlah_peserta }} orang</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-ink/60">Tanggal pembayaran</dt><dd class="text-right font-medium">{{ $reg->paid_at?->translatedFormat('d F Y, H.i') }} WITA</dd></div>
                    </dl>
                </div>
                <div class="flex justify-between text-lg font-bold"><span>Total dibayar</span><span>Rp {{ number_format($workshop->biaya * $reg->jumlah_peserta, 0, ',', '.') }}</span></div>
                <p class="mt-2 text-center text-xs text-emerald-700">Status pembayaran: LUNAS</p>
                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row">
                    <button type="button" @click="kuitansiTerbuka = false" class="w-full rounded-xl border border-ink/20 px-4 py-3 text-sm font-semibold hover:bg-cream sm:flex-1">Tutup</button>
                    <a href="{{ route('workshop.kwitansi', $reg->external_id) }}" target="_blank" rel="noopener" class="btn btn-primary inline-flex w-full items-center justify-center sm:flex-1">Lihat PDF</a>
                </div>
            </div>
        </div>
    @endif

</section>
@endsection
