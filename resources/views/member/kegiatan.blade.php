@extends('layouts.public')
@section('title', 'Kegiatan & Latihan')
@section('hero') @include('publik._banner', ['judul' => 'Kegiatan Anggota', 'sub' => 'Lihat jadwal kegiatan, latihan, dan pengumuman komunitas.']) @endsection
@section('content')
<section class="mx-auto max-w-7xl px-5 pb-16 sm:px-6 lg:px-12">
@if($errors->any())
    <div class="mb-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
@endif
<x-alert />
<details class="card group mb-6 p-0" @if(! $sudahMengisiKetersediaan || $errors->has('catatan')) open @endif>
    <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-3 rounded-2xl px-5 py-4 marker:hidden">
        <span>
            <span class="block font-serif text-lg font-semibold">Ketersediaan Latihan Rutin</span>
            <span class="mt-0.5 block text-sm text-ink/60">Pilih hari latihan yang biasanya bisa kamu ikuti.</span>
        </span>
        <span class="flex items-center gap-3">
            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $sudahMengisiKetersediaan ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $sudahMengisiKetersediaan ? 'Sudah diisi' : 'Perlu diisi' }}</span>
            <svg class="h-4 w-4 text-ink/60 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
        </span>
    </summary>
    <div class="border-t border-peach/70 px-4 pb-4 pt-3 sm:px-5">
    <p class="mb-3 text-xs text-ink/60">Catatan opsional, maksimal 150 karakter. Hari yang tidak dicentang berarti tidak bisa latihan.</p>
    <form method="POST" action="{{ route('member.ketersediaan.save') }}" class="space-y-3">
        @csrf
        <div class="grid gap-2 sm:grid-cols-2">
        @foreach($hariMingguan as $nomorHari => $namaHari)
            @php $isian = $ketersediaan->get($nomorHari); @endphp
            <div class="grid gap-2 rounded-xl border border-peach/80 bg-cream/50 p-2.5 sm:grid-cols-[105px_1fr] sm:items-center">
                <label class="flex items-center gap-2 text-sm font-semibold text-ink">
                    <input type="checkbox" name="bisa[{{ $nomorHari }}]" value="1" @checked(old('bisa.'.$nomorHari, $isian?->bisa ?? false)) class="h-4 w-4 rounded border-ink/30 accent-ink">
                    {{ $namaHari }}
                </label>
                <div>
                    <label for="catatan-{{ $nomorHari }}" class="sr-only">Catatan {{ $namaHari }} (opsional)</label>
                    <input id="catatan-{{ $nomorHari }}" name="catatan[{{ $nomorHari }}]" type="text" maxlength="150" value="{{ old('catatan.'.$nomorHari, $isian?->catatan) }}" placeholder="Catatan (opsional)" class="w-full rounded-lg border border-peach bg-white px-2.5 py-1.5 text-sm text-ink placeholder:text-ink/45 focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
                    @error('catatan.'.$nomorHari)<p class="mt-1 text-xs text-bata">{{ $message }}</p>@enderror
                </div>
            </div>
        @endforeach
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <button class="btn btn-primary">{{ $sudahMengisiKetersediaan ? 'Perbarui Ketersediaan' : 'Simpan Ketersediaan' }}</button>
        </div>
    </form>
    </div>
</details>
@unless($sudahMengisiKetersediaan)
    <div class="rounded-2xl border border-gold/30 bg-gold/10 p-5 text-sm text-ink/75">
        Jadwal kegiatan akan muncul di sini setelah kamu mengisi dan menyimpan ketersediaan untuk semua hari.
    </div>
@else
<div class="space-y-4">
    @forelse($activities as $a)
        @php
            $catatanHadir = $kehadiran->get($a->id);
            $belumLewat = $a->tanggal->gte(today());
        @endphp
        <div class="card">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gold">{{ $a->jenis }} &middot; {{ $a->tanggal->translatedFormat('l, d F Y') }}{{ $a->waktu_mulai ? ', '.substr($a->waktu_mulai, 0, 5) : '' }}</p>
                    <h3 class="font-serif text-xl font-semibold">{{ $a->judul }}</h3>
                    <p class="text-sm text-ink/60">{{ $a->lokasi }}</p>
                </div>
                @if($catatanHadir)<x-badge :status="$catatanHadir->status" />@endif
            </div>
            @if($a->deskripsi)<p class="mt-3 text-sm text-ink/80">{{ $a->deskripsi }}</p>@endif
            @if($a->pengumuman)<p class="mt-3 rounded-xl bg-gold/15 p-3 text-sm"><strong>Pengumuman:</strong> {{ $a->pengumuman }}</p>@endif
            @if($catatanHadir?->izin_dari_anggota)
                <p class="mt-3 rounded-xl bg-amber-50 p-3 text-sm text-amber-900"><strong>Izin dari Anda:</strong> {{ $catatanHadir->alasan_izin }}</p>
            @endif
            @if($belumLewat && ! $catatanHadir)
                <form method="POST" action="{{ route('member.kegiatan.izin', $a) }}" class="mt-4 rounded-xl border border-peach bg-cream/60 p-4">
                    @csrf
                    <label for="alasan-izin-{{ $a->id }}" class="mb-2 block text-sm font-semibold">Tidak bisa hadir?</label>
                    <textarea id="alasan-izin-{{ $a->id }}" name="alasan" rows="2" maxlength="500" required placeholder="Tuliskan alasan izin (maks. 500 karakter)" class="w-full rounded-xl border border-peach bg-white px-3 py-2 text-sm focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20"></textarea>
                    <button class="btn btn-outline btn-sm mt-3">Saya tidak bisa hadir</button>
                </form>
            @elseif($belumLewat && $catatanHadir?->izin_dari_anggota && ! $catatanHadir?->dicatat_pengurus)
                <form method="POST" action="{{ route('member.kegiatan.izin.cancel', $a) }}" class="mt-3">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline btn-sm">Batalkan pemberitahuan</button>
                </form>
            @endif
        </div>
    @empty
        <p class="text-ink/60">Belum ada kegiatan.</p>
    @endforelse
</div>
<div class="mt-6">{{ $activities->links() }}</div>
@endunless
</section>
@endsection
