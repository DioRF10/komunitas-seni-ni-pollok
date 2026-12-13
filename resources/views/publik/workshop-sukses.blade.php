@extends('layouts.public')
@section('title', 'Status Pendaftaran - Ni Pollok')
@section('hero')
@if(in_array($reg->status_pembayaran, ['pending', 'paid'], true))
<div class="h-[76px] bg-cream"></div>
@else
<section class="relative flex min-h-[350px] items-center overflow-hidden bg-ink pt-[76px] text-white">
    <img src="{{ asset('images/hero-dancer.jpg') }}" alt="Penari Bali tampil di panggung" class="absolute inset-0 h-full w-full object-cover object-[60%_center]">
    <div class="absolute inset-0 bg-gradient-to-r from-ink/85 via-ink/60 to-ink/20" aria-hidden="true"></div>
    <div class="relative mx-auto w-full max-w-7xl px-6 py-12 lg:px-12">
        <span class="mb-4 block h-0.5 w-12 bg-peach" aria-hidden="true"></span>
        <h1 class="font-serif text-3xl font-semibold sm:text-4xl md:text-5xl">Workshop</h1>
        <p class="mt-3 max-w-lg text-sm leading-6 text-white/90 sm:text-base">Belajar seni dan budaya Bali bersama Ni Pollok. Tingkatkan keterampilan, kenali budaya, dan berkarya bersama.</p>
    </div>
</section>
@endif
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
@if(session('email_notice'))
    <div class="mx-auto mt-4 max-w-6xl px-5 sm:px-6 lg:px-8">
        <div class="rounded-xl border border-peach/80 bg-white px-4 py-3 text-sm text-ink/75" role="status">{{ session('email_notice') }}</div>
    </div>
@endif
@if(in_array($reg->status_pembayaran, ['pending', 'paid'], true))
<section class="mx-auto max-w-6xl px-5 pb-12 pt-5 sm:px-6 lg:px-8" x-data="{ copied: false, copyCode() { navigator.clipboard.writeText(@js($reg->external_id)).then(() => { this.copied = true; setTimeout(() => this.copied = false, 1800) }) } }">
    <div class="grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_264px]">
        <main class="space-y-4">
            <section class="rounded-2xl border border-peach/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-ink/65">Kode Pendaftaran</p>
                        <div class="mt-1 flex items-center gap-2">
                            <code class="rounded bg-cream px-2 py-1 text-xs font-semibold tracking-wide">{{ $reg->external_id }}</code>
                            <button type="button" @click="copyCode" class="inline-flex items-center gap-1 text-xs font-semibold text-ink/70 hover:text-ink" aria-label="Salin kode pendaftaran">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"/></svg>
                                <span x-text="copied ? 'Tersalin' : 'Salin'">Salin</span>
                            </button>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $dibayar ? 'bg-emerald-100 text-emerald-900' : 'bg-amber-100 text-amber-900' }}">
                        @if($dibayar)
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Pembayaran Berhasil
                        @else
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2" stroke-linecap="round"/></svg>
                            Menunggu Pembayaran
                        @endif
                    </span>
                </div>

                <div class="my-4 border-t border-peach/70"></div>
                <ol class="grid grid-cols-1 gap-3 text-xs leading-5 sm:grid-cols-3 sm:gap-2 sm:leading-4">
                    <li class="flex items-center gap-2">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-emerald-800"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 4 4L19 6"/></svg></span>
                        <span><strong class="block">1. Pendaftaran Diterima</strong><span class="text-ink/60">Data tersimpan</span></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $dibayar ? 'text-emerald-800' : 'border border-amber-300 text-amber-900' }}">
                            @if($dibayar)<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 4 4L19 6"/></svg>@else<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h3"/></svg>@endif
                        </span>
                        <span><strong class="block {{ $dibayar ? 'text-emerald-900' : 'text-amber-900' }}">2. Pembayaran</strong><span class="text-ink/60">{{ $dibayar ? 'Lunas · '.$reg->paid_at?->translatedFormat('d M Y') : 'Menunggu pelunasan' }}</span></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $dibayar ? 'text-emerald-800' : 'text-ink/55' }}">
                            @if($dibayar)<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 4 4L19 6"/></svg>@else<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l2.5 1.5"/></svg>@endif
                        </span>
                        <span><strong class="block">3. Terkonfirmasi</strong><span class="text-ink/60">{{ $dibayar ? 'Kursi Anda diamankan' : 'Siap mengikuti sesi' }}</span></span>
                    </li>
                </ol>
                <div class="mt-4 flex gap-2 rounded-xl px-3.5 py-3 text-xs leading-5 {{ $dibayar ? 'bg-emerald-50 text-emerald-900' : 'bg-[#fbf1ec] text-ink/80' }}">
                    @if($dibayar)<svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round"/></svg>@else<span class="shrink-0 text-amber-700" aria-hidden="true">⌛</span>@endif
                    <p>@if($dibayar)Pembayaran Anda telah kami terima dan diverifikasi. Tunjukkan kode pendaftaran kepada panitia saat hadir di {{ $workshop->lokasi }}.@elseif($reg->payment_url)Selesaikan pembayaran agar pendaftaran workshop Anda berhasil. Jika baru saja membayar, status akan diperbarui otomatis setelah pembayaran kami terima.@else Pendaftaran Anda sudah tersimpan. Tautan pembayaran belum tersedia.@endif</p>
                </div>
            </section>

            <section class="rounded-2xl border border-peach/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex gap-3.5 border-b border-peach/70 pb-4">
                    <img src="{{ $workshop->foto_path ? asset('storage/'.$workshop->foto_path) : asset('images/hero-dancer.jpg') }}" alt="Foto {{ $workshop->judul }}" class="h-[76px] w-[96px] shrink-0 rounded-xl object-cover">
                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-gold">Workshop Terdaftar</p>
                        <h2 class="mt-1 font-serif text-xl leading-tight sm:text-2xl">{{ $workshop->judul }}</h2>
                        <div class="mt-2 flex flex-wrap gap-x-3 gap-y-1.5 text-[11px] text-ink/75 sm:text-xs">
                            <span class="inline-flex items-center gap-1"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>{{ $workshop->tanggal->translatedFormat('d M Y') }}</span>
                            <span class="inline-flex items-center gap-1"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $workshop->lokasi }}</span>
                            @if($waktuWorkshop)<span class="inline-flex items-center gap-1"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>{{ $waktuWorkshop }} WITA</span>@endif
                        </div>
                    </div>
                </div>
                <div class="pt-4">
                    <h3 class="text-sm font-semibold">Detail Peserta</h3>
                    <dl class="mt-3 grid gap-x-6 gap-y-3 sm:grid-cols-2">
                        <div><dt class="text-[10px] font-semibold uppercase tracking-wide text-ink/60">Nama Peserta</dt><dd class="mt-1 text-xs font-semibold">{{ \Illuminate\Support\Str::title($reg->nama) }}</dd></div>
                        <div><dt class="text-[10px] font-semibold uppercase tracking-wide text-ink/60">Email</dt><dd class="mt-1 break-all text-xs font-semibold">{{ $reg->email }}</dd></div>
                        <div><dt class="text-[10px] font-semibold uppercase tracking-wide text-ink/60">Nomor WhatsApp</dt><dd class="mt-1 text-xs font-semibold">{{ $reg->no_whatsapp }}</dd></div>
                        <div><dt class="text-[10px] font-semibold uppercase tracking-wide text-ink/60">Jumlah Peserta</dt><dd class="mt-1 text-xs font-semibold">{{ $reg->jumlah_peserta }} orang</dd></div>
                    </dl>
                </div>
            </section>
        </main>

        <aside class="space-y-4">
            <section class="rounded-2xl border border-peach/80 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold">Ringkasan Pembayaran</h2>
                <p class="mt-1 text-xs text-ink/60">{{ $dibayar ? 'Pembayaran telah lunas terverifikasi.' : 'Periksa rincian biaya sebelum melanjutkan.' }}</p>
                <div class="my-4 border-t border-peach/70"></div>
                <div class="space-y-2.5 text-xs">
                    <div class="flex justify-between gap-3"><span class="text-ink/65">Biaya per Peserta</span><span>Rp {{ number_format($workshop->biaya, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between gap-3"><span class="text-ink/65">Jumlah Peserta</span><span>{{ $reg->jumlah_peserta }} orang</span></div>
                    @if($dibayar)
                        <div class="flex justify-between gap-3"><span class="text-ink/65">Metode Pembayaran</span><span class="text-right">{{ $reg->payment_method ? \Illuminate\Support\Str::headline(str_replace('_', ' ', $reg->payment_method)) : 'Belum tersedia' }}{{ $reg->payment_channel ? ' · '.$reg->payment_channel : '' }}</span></div>
                        <div class="flex justify-between gap-3"><span class="text-ink/65">Status</span><span class="font-semibold text-emerald-700">Lunas</span></div>
                    @endif
                </div>
                <div class="my-3 border-t border-peach/70"></div>
                <div class="flex items-center justify-between gap-3 text-sm font-bold"><span>{{ $dibayar ? 'Total Dibayar' : 'Total Biaya' }}</span><span class="text-base">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</span></div>
                @if($dibayar)
                    <a href="{{ route('workshop.kwitansi', $reg->external_id) }}" target="_blank" rel="noopener" class="btn btn-primary mt-4 inline-flex w-full items-center justify-center gap-2 text-xs">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5" stroke-linecap="round"/></svg>
                        Lihat Bukti Pembayaran
                    </a>
                @elseif($reg->payment_url)
                    <a href="{{ $reg->payment_url }}" class="btn btn-primary mt-4 inline-flex w-full items-center justify-center gap-2 text-xs">Lanjutkan Pembayaran <span aria-hidden="true">→</span></a>
                @endif
                @if(!$dibayar)
                <form method="POST" action="{{ route('workshop.cancel', $reg->external_id) }}" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full rounded-full border border-red-300 px-4 py-2.5 text-xs font-semibold text-red-700 transition hover:bg-red-50">Batalkan Pendaftaran</button>
                </form>
                @error('cancel')<p class="mt-2 rounded-lg bg-red-50 p-2.5 text-xs text-red-800">{{ $message }}</p>@enderror
                @endif
                <a href="{{ route('workshop.show', $workshop) }}" class="mt-3 flex items-center justify-center gap-1 text-[11px] text-ink/65 underline underline-offset-2">← Kembali ke detail workshop</a>
            </section>

            <section class="rounded-2xl border border-peach/70 bg-[#f5ece7] p-4">
                <h2 class="flex items-center gap-2 text-xs font-semibold"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01" stroke-linecap="round"/></svg>Informasi Penting</h2>
                <p class="mt-1 pl-6 text-[11px] leading-4 text-ink/70">@if($dibayar)Tunjukkan bukti pembayaran atau kode pendaftaran kepada panitia saat hadir di {{ $workshop->lokasi }}. @elseJika terdapat kendala, silakan hubungi kami melalui WhatsApp atau email di footer.@endif</p>
            </section>
        </aside>
    </div>
</section>
@else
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
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full text-emerald-700" aria-hidden="true"><svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                <h1 class="mt-3 font-serif text-2xl font-semibold sm:text-3xl">Pendaftaran Anda Berhasil!</h1>
                <p class="mx-auto mt-2 max-w-2xl leading-relaxed text-ink/70">Terima kasih telah mendaftar pada workshop ini. Berikut informasi status pendaftaran Anda.</p>
            @elseif($reg->status_pembayaran === 'pending')
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full text-amber-700" aria-hidden="true"><svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                <h1 class="mt-3 font-serif text-2xl font-semibold sm:text-3xl">Menunggu Pembayaran</h1>
                @if($reg->payment_url)
                    <p class="mx-auto mt-2 max-w-2xl leading-relaxed text-ink/70">Selesaikan pembayaran agar pendaftaran workshop Anda berhasil. Jika sudah membayar tetapi status belum berubah, tekan “Periksa status pembayaran”.</p>
                @else
                    <p class="mx-auto mt-2 max-w-2xl leading-relaxed text-ink/70">Pendaftaran Anda sudah tersimpan. Integrasi pembayaran belum diaktifkan, sehingga status saat ini menunggu pembayaran.</p>
                @endif
            @elseif($dibatalkan)
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full text-3xl text-red-700" aria-hidden="true"><span>!</span></div>
                <h1 class="mt-3 font-serif text-2xl font-semibold sm:text-3xl">Pendaftaran Dibatalkan</h1>
                <p class="mx-auto mt-2 max-w-2xl leading-relaxed text-ink/70">Pendaftaran dan tagihan ini sudah dibatalkan. Kuota telah tersedia kembali.</p>
            @else
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full text-3xl text-red-700" aria-hidden="true"><span>!</span></div>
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
                    <button type="button" @click="kuitansiTerbuka = true" class="btn btn-primary inline-flex w-full items-center justify-center gap-3 sm:w-auto sm:min-w-64"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5" stroke-linecap="round"/></svg>Lihat Bukti Pembayaran</button>
                    <p class="text-sm text-ink/60">Lihat bukti pembayaran sebagai PDF, lalu unduh atau cetak dari pratinjau PDF.</p>
                @elseif($reg->status_pembayaran === 'pending')
                    @if($reg->payment_url)<a href="{{ $reg->payment_url }}" class="btn btn-primary inline-flex w-full justify-center sm:w-auto sm:min-w-64">Lanjutkan Pembayaran <span class="ml-2" aria-hidden="true">→</span></a>@endif
                    @if($reg->xendit_invoice_id)<a href="{{ route('workshop.sukses', $reg->external_id) }}" class="btn btn-outline inline-flex w-full justify-center sm:w-auto">Periksa status pembayaran</a>@endif
                    <form method="POST" action="{{ route('workshop.cancel', $reg->external_id) }}" class="w-full max-w-xs">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-red-200 px-4 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-50">Batalkan Pendaftaran</button>
                    </form>
                    <a href="{{ route('workshop.show', $workshop) }}" class="text-sm font-semibold text-ink/70 underline">Kembali ke detail workshop</a>
                @else
                    <a href="{{ route('workshop.show', $workshop) }}" class="btn btn-primary inline-flex w-full justify-center sm:w-auto sm:min-w-64">Daftar Ulang <span class="ml-2" aria-hidden="true">→</span></a>
                @endif
                @error('cancel')<p class="max-w-md rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <aside class="mt-6 flex gap-4 rounded-2xl bg-peach/45 p-5 sm:items-center sm:px-6">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-xl font-bold text-ink" aria-hidden="true">i</span>
        <div><h2 class="font-semibold">Informasi Penting</h2><p class="mt-1 text-sm leading-relaxed text-ink/70">Jika terdapat kendala, silakan hubungi kami melalui WhatsApp atau email di footer.</p></div>
    </aside>

    @if($dibayar)
        <div x-cloak x-show="kuitansiTerbuka" x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-ink/60 p-4" role="dialog" aria-modal="true" aria-labelledby="judul-kuitansi" @click.self="kuitansiTerbuka = false" @keydown.escape.window="kuitansiTerbuka = false">
            <div x-show="kuitansiTerbuka" x-transition class="my-auto w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl sm:p-8" @click.stop>
                <div class="text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full text-emerald-700"><span class="text-2xl">✓</span></div>
                    <h2 id="judul-kuitansi" class="mt-3 font-serif text-2xl font-semibold">Bukti Pembayaran</h2>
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
                    <a href="{{ route('workshop.kwitansi', $reg->external_id) }}" target="_blank" rel="noopener" class="btn btn-primary inline-flex w-full items-center justify-center sm:flex-1">Lihat Bukti Pembayaran</a>
                </div>
            </div>
        </div>
    @endif

</section>
@endif
@endsection
