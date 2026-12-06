@extends('layouts.public')
@section('title', $workshop->judul.' - Ni Pollok')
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
    $sisa = $workshop->sisaKuota();
    $penuh = $sisa !== null && $sisa <= 0;
    $user = auth()->user();
    $judulWorkshop = mb_strtolower($workshop->judul);
    $kategori = str_contains($judulWorkshop, 'tari') ? 'Tari' : (str_contains($judulWorkshop, 'wayang') || str_contains($judulWorkshop, 'rupa') || str_contains($judulWorkshop, 'lukis') || str_contains($judulWorkshop, 'kerajinan') ? 'Seni Rupa' : (str_contains($judulWorkshop, 'karawitan') || str_contains($judulWorkshop, 'gamelan') || str_contains($judulWorkshop, 'tabuh') ? 'Karawitan' : 'Seni'));
@endphp
<section class="mx-auto grid max-w-6xl items-start gap-6 px-6 pb-14 pt-8 lg:grid-cols-[1.8fr_1fr] lg:px-12">
    <div class="space-y-5">
        <a href="{{ route('workshops.index') }}" class="inline-flex items-center gap-2 rounded-full bg-peach/70 px-4 py-2 text-sm font-semibold text-ink transition hover:bg-peach"><span aria-hidden="true">&#8592;</span> Kembali ke Workshop</a>
        <div class="relative aspect-[16/9] overflow-hidden rounded-2xl bg-peach/50 shadow-sm">
            <img src="{{ $workshop->foto_path ? asset('storage/'.$workshop->foto_path) : asset('images/hero-dancer.jpg') }}" alt="Foto {{ $workshop->judul }}" class="h-full w-full object-cover">
            <span class="absolute bottom-3 left-3 rounded-full bg-ink/80 px-4 py-2 text-sm font-semibold text-white">{{ $workshop->tanggal->translatedFormat('d M Y') }}</span>
            <span class="absolute bottom-3 left-36 rounded-full bg-amber-200 px-4 py-2 text-sm font-semibold text-ink">{{ ['dibuka' => 'Berlangsung', 'ditutup' => 'Pendaftaran Ditutup', 'selesai' => 'Selesai'][$workshop->status] ?? ucfirst($workshop->status) }}</span>
        </div>
        <div>
            <h2 class="font-serif text-3xl font-semibold">{{ $workshop->judul }}</h2>
            <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-ink/75">
                <span>{{ $workshop->lokasi }}</span><span class="hidden text-gold/70 sm:inline">|</span>
                @if($workshop->waktu_mulai || $workshop->waktu_selesai)
                    <span>{{ $workshop->waktu_mulai ? substr($workshop->waktu_mulai, 0, 5) : '' }}{{ $workshop->waktu_mulai && $workshop->waktu_selesai ? '–' : '' }}{{ $workshop->waktu_selesai ? substr($workshop->waktu_selesai, 0, 5) : '' }} WITA</span><span class="hidden text-gold/70 sm:inline">|</span>
                @endif
                @if($workshop->kuota)<span>Kuota {{ $workshop->kuota }} Orang</span>@endif
            </div>
        </div>
        <div class="rounded-2xl bg-peach/35 p-5 sm:p-6">
            <h3 class="font-serif text-xl font-semibold">Tentang Workshop</h3>
            <p class="mt-3 whitespace-pre-line leading-relaxed text-ink/80">{{ $workshop->deskripsi }}</p>
        </div>
        <p class="flex items-center gap-4 font-semibold">Kategori <span class="rounded-full bg-peach px-5 py-2 text-sm">{{ $kategori }}</span></p>
        @if($workshop->yang_didapat)
            <div>
                <h3 class="font-semibold">Apa yang Didapat</h3>
                <ul class="mt-3 space-y-2 pl-1 text-sm text-ink/80">
                    @foreach(preg_split('/\r\n|\r|\n/', $workshop->yang_didapat) as $item)
                        @if(trim($item) !== '')<li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-gold"></span><span>{{ trim($item) }}</span></li>@endif
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <aside class="h-fit overflow-hidden rounded-2xl bg-white shadow-lg shadow-ink/10 ring-1 ring-ink/5 lg:sticky lg:top-6">
        <div class="flex items-center gap-4 bg-ink px-5 py-5 text-white">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-white/20 text-2xl" aria-hidden="true">&#9998;</span>
            <div><h2 class="font-serif text-xl font-semibold">Daftar Workshop</h2><p class="mt-1 text-xs text-white/75">Isi formulir berikut untuk mendaftar ke workshop ini.</p></div>
        </div>
        <div class="space-y-4 p-5">
            @if($workshop->status !== 'dibuka')
                <p class="rounded-xl bg-ink/5 p-3 text-sm">Pendaftaran workshop ini sedang <strong>{{ $workshop->status }}</strong>.</p>
            @elseif($penuh)
                <p class="rounded-xl bg-ink/5 p-3 text-sm">Kuota sudah penuh.</p>
            @else
                <form method="POST" action="{{ route('workshop.register', $workshop) }}" class="space-y-4" x-data="{ jumlah: {{ (int) old('jumlah_peserta', 1) }}, maksimum: {{ $sisa ?? 99 }}, modalKonfirmasi: false, terkonfirmasi: false, nama: @js(old('nama', optional($user?->member)->nama_lengkap)), email: @js(old('email', $user?->email)), whatsapp: @js(old('no_whatsapp', optional($user?->member)->no_whatsapp)), biaya: {{ (int) $workshop->biaya }} }" @submit="if (!terkonfirmasi) { $event.preventDefault(); modalKonfirmasi = true }" @keydown.escape.window="modalKonfirmasi = false">
                    @csrf
                    <x-input name="nama" label="Nama lengkap" x-model="nama" placeholder="Masukkan nama lengkap" required />
                    <x-input name="email" label="Email" type="email" x-model="email" placeholder="nama@email.com" required />
                    <x-input name="no_whatsapp" label="Nomor WhatsApp" x-model="whatsapp" placeholder="08xxxxxxxxxx" required />
                    <div>
                        <label class="mb-1 block text-sm font-medium text-ink">Jumlah Peserta <span class="text-bata">*</span></label>
                        <div class="flex items-center justify-between rounded-xl border border-peach bg-cream/40 p-1.5">
                            <button type="button" @click="jumlah = Math.max(1, jumlah - 1)" class="h-9 w-9 rounded-xl bg-peach/70 font-bold hover:bg-peach" aria-label="Kurangi jumlah peserta">−</button>
                            <span class="font-semibold" x-text="jumlah"></span>
                            <input type="hidden" name="jumlah_peserta" :value="jumlah">
                            <button type="button" @click="jumlah = Math.min(maksimum, jumlah + 1)" class="h-9 w-9 rounded-xl bg-peach/70 font-bold hover:bg-peach" aria-label="Tambah jumlah peserta">+</button>
                        </div>
                        @error('jumlah_peserta')<p class="mt-1 text-xs text-bata">{{ $message }}</p>@enderror
                    </div>
                    <p class="text-sm text-ink/70">Biaya per peserta <strong>{{ $workshop->biaya > 0 ? 'Rp '.number_format($workshop->biaya, 0, ',', '.') : 'Gratis' }}</strong></p>
                    <button type="submit" class="btn btn-primary w-full">{{ $workshop->biaya > 0 ? 'Daftar dan Bayar' : 'Daftar Sekarang' }}</button>
                    @if($workshop->biaya > 0)<p class="text-xs text-ink/50">Pembayaran melalui Xendit. Pada tahap pengembangan ini, pembayaran berjalan dalam mode uji coba (simulasi).</p>@endif

                    <div x-cloak x-show="modalKonfirmasi" x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-ink/60 p-4" role="dialog" aria-modal="true" aria-labelledby="judul-konfirmasi-workshop" @click.self="modalKonfirmasi = false">
                        <div x-show="modalKonfirmasi" x-transition class="my-auto w-full max-w-lg rounded-2xl bg-white shadow-2xl" @click.stop>
                            <div class="rounded-t-2xl bg-ink px-6 py-5 text-white">
                                <h2 id="judul-konfirmasi-workshop" class="font-serif text-xl font-semibold">Konfirmasi Pendaftaran</h2>
                                <p class="mt-1 text-sm text-white/75">Periksa kembali rincian data dan biaya workshop.</p>
                            </div>
                            <div class="space-y-4 p-6">
                                <div class="rounded-xl bg-cream p-4">
                                    <p class="font-semibold">{{ $workshop->judul }}</p>
                                    <p class="mt-1 text-sm text-ink/70">{{ $workshop->tanggal->translatedFormat('d M Y') }} · {{ $workshop->lokasi }}</p>
                                </div>
                                <dl class="space-y-3 text-sm">
                                    <div class="flex justify-between gap-4"><dt class="text-ink/60">Nama</dt><dd class="text-right font-medium" x-text="nama || '-'" ></dd></div>
                                    <div class="flex justify-between gap-4"><dt class="text-ink/60">Email</dt><dd class="break-all text-right font-medium" x-text="email || '-'" ></dd></div>
                                    <div class="flex justify-between gap-4"><dt class="text-ink/60">WhatsApp</dt><dd class="text-right font-medium" x-text="whatsapp || '-'" ></dd></div>
                                    <div class="flex justify-between gap-4"><dt class="text-ink/60">Jumlah peserta</dt><dd class="text-right font-medium"><span x-text="jumlah"></span> orang</dd></div>
                                </dl>
                                <div class="border-t border-ink/10 pt-4">
                                    <div class="flex justify-between gap-4 text-sm text-ink/70"><span>Biaya per peserta</span><span x-text="biaya > 0 ? 'Rp ' + new Intl.NumberFormat('id-ID').format(biaya) : 'Gratis'"></span></div>
                                    <div class="mt-2 flex justify-between gap-4 text-base font-bold"><span>Total biaya</span><span class="text-bata" x-text="biaya > 0 ? 'Rp ' + new Intl.NumberFormat('id-ID').format(biaya * jumlah) : 'Gratis'"></span></div>
                                </div>
                                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row">
                                    <button type="button" @click="modalKonfirmasi = false" class="w-full rounded-xl border border-ink/20 px-4 py-3 text-sm font-semibold transition hover:bg-cream sm:flex-1">Periksa Kembali</button>
                                    <button type="button" @click="terkonfirmasi = true; $el.closest('form').requestSubmit()" class="btn btn-primary w-full sm:flex-1">{{ $workshop->biaya > 0 ? 'Konfirmasi, Daftar dan Bayar' : 'Konfirmasi Pendaftaran' }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </aside>
</section>
@endsection
