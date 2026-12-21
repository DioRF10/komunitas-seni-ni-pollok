@extends('layouts.panel')
@section('title', 'Verifikasi Pembayaran Workshop')
@section('subtitle', 'Cari ID Pendaftaran pada kwitansi untuk memeriksa status pembayaran peserta.')
@section('content')
<div class="mx-auto max-w-4xl space-y-5">
    <form method="GET" action="{{ route('admin.workshops.verify-payment') }}" class="card">
        <label for="external_id" class="mb-2 block text-sm font-semibold">ID Pendaftaran Workshop</label>
        <div class="flex flex-col gap-3 sm:flex-row">
            <input
                id="external_id"
                name="external_id"
                type="search"
                value="{{ $externalId }}"
                maxlength="100"
                placeholder="Contoh: WS-1-HJEHSPYR"
                class="min-h-11 w-full rounded-xl border border-peach bg-white px-4 py-2.5 font-mono text-sm uppercase tracking-wide text-ink placeholder:font-sans placeholder:normal-case placeholder:tracking-normal placeholder:text-ink/40 focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20"
                required
            >
            <button class="btn btn-primary min-h-11 shrink-0 px-7">Cari</button>
        </div>
        <p class="mt-2 text-xs text-ink/55">Masukkan ID persis seperti yang tercantum pada kwitansi peserta.</p>
    </form>

    @if($externalId !== '' && ! $registration)
        <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-900" role="alert">
            ID Pendaftaran <strong class="font-mono">{{ $externalId }}</strong> tidak terdaftar.
        </div>
    @endif

    @if($registration)
        @php
            $workshop = $registration->workshop;
            $totalPembayaran = (int) $workshop->biaya * (int) $registration->jumlah_peserta;
            $metodePembayaran = $registration->payment_method
                ? \Illuminate\Support\Str::headline(str_replace('_', ' ', $registration->payment_method))
                : ($totalPembayaran === 0 ? 'Tidak diperlukan' : 'Belum tercatat');
        @endphp
        <section class="overflow-hidden rounded-2xl border border-peach/80 bg-white shadow-sm">
            <div class="border-b border-peach/70 px-5 py-4 sm:px-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-ink/50">ID Pendaftaran</p>
                        <p class="mt-1 font-mono text-sm font-bold tracking-wide text-ink">{{ $registration->external_id }}</p>
                    </div>
                    <div class="inline-flex w-fit items-center rounded-full border px-3.5 py-2 text-sm font-bold {{ $statusClass }}">
                        {{ $statusLabel }}
                    </div>
                </div>
            </div>

            <dl class="grid gap-x-8 sm:grid-cols-2">
                <div class="border-b border-peach/50 px-5 py-4 sm:px-6">
                    <dt class="text-xs font-medium text-ink/55">Nama Peserta</dt>
                    <dd class="mt-1 font-semibold">{{ $registration->nama }}</dd>
                </div>
                <div class="border-b border-peach/50 px-5 py-4 sm:px-6">
                    <dt class="text-xs font-medium text-ink/55">Workshop</dt>
                    <dd class="mt-1 font-semibold">{{ $workshop->judul }}</dd>
                </div>
                <div class="border-b border-peach/50 px-5 py-4 sm:px-6">
                    <dt class="text-xs font-medium text-ink/55">Tanggal Pelaksanaan</dt>
                    <dd class="mt-1 font-semibold">{{ $workshop->tanggal->translatedFormat('d F Y') }}@if($workshop->tanggal_selesai && ! $workshop->tanggal_selesai->isSameDay($workshop->tanggal)) – {{ $workshop->tanggal_selesai->translatedFormat('d F Y') }}@endif</dd>
                </div>
                <div class="border-b border-peach/50 px-5 py-4 sm:px-6">
                    <dt class="text-xs font-medium text-ink/55">Lokasi</dt>
                    <dd class="mt-1 font-semibold">{{ $workshop->lokasi }}</dd>
                </div>
                <div class="border-b border-peach/50 px-5 py-4 sm:px-6">
                    <dt class="text-xs font-medium text-ink/55">Jumlah Peserta</dt>
                    <dd class="mt-1 font-semibold">{{ $registration->jumlah_peserta }} orang</dd>
                </div>
                <div class="border-b border-peach/50 px-5 py-4 sm:px-6">
                    <dt class="text-xs font-medium text-ink/55">Total Pembayaran</dt>
                    <dd class="mt-1 font-semibold">Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</dd>
                </div>
                <div class="border-b border-peach/50 px-5 py-4 sm:px-6">
                    <dt class="text-xs font-medium text-ink/55">Metode Pembayaran</dt>
                    <dd class="mt-1 font-semibold">{{ $metodePembayaran }}</dd>
                </div>
                <div class="border-b border-peach/50 px-5 py-4 sm:px-6">
                    <dt class="text-xs font-medium text-ink/55">Kanal Pembayaran</dt>
                    <dd class="mt-1 font-semibold">{{ $registration->payment_channel ?: ($totalPembayaran === 0 ? 'Tidak diperlukan' : 'Belum tercatat') }}</dd>
                </div>
                <div class="px-5 py-4 sm:px-6">
                    <dt class="text-xs font-medium text-ink/55">Tanggal Pembayaran</dt>
                    <dd class="mt-1 font-semibold">{{ $registration->paid_at ? $registration->paid_at->translatedFormat('d F Y, H.i').' WITA' : 'Belum dibayar' }}</dd>
                </div>
            </dl>

            <div class="flex flex-col gap-3 border-t border-peach/60 bg-cream/50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                @if($registration->terverifikasi)
                    <p class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-800">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100" aria-hidden="true">✓</span>
                        Pembayaran sudah terverifikasi. Tidak perlu diperiksa lagi.
                    </p>
                @elseif($registration->status_pembayaran === 'paid')
                    <p class="text-sm text-ink/65">Tandai setelah bukti pembayaran selesai diperiksa.</p>
                    <form method="POST" action="{{ route('admin.registrations.verifikasi', $registration) }}">
                        @csrf
                        <button class="btn btn-primary w-full sm:w-auto">Verifikasi pembayaran</button>
                    </form>
                @else
                    <p class="text-sm text-ink/60">Tanda pemeriksaan tersedia setelah pembayaran berstatus lunas.</p>
                @endif
            </div>

            <p class="border-t border-peach/60 bg-cream/50 px-5 py-3 text-xs leading-relaxed text-ink/60 sm:px-6">
                Status dibaca dari database. Pembayaran workshop berbayar hanya ditandai terverifikasi jika status lunas, tanggal pembayaran, dan ID invoice Xendit tercatat setelah konfirmasi webhook.
            </p>
        </section>
    @endif
</div>
@endsection
