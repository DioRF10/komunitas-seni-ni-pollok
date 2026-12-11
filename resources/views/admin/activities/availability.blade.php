@extends('layouts.panel')
@section('title', 'Rekap Ketersediaan Latihan')
@section('subtitle', 'Lihat hari latihan yang dapat diikuti anggota untuk membantu menyusun jadwal rutin.')
@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <p class="max-w-2xl text-sm text-ink/65">Rekap anggota aktif yang sudah mengisi ketersediaan. Persentase dihitung dari {{ $sudahMengisi->count() }} anggota yang telah mengisi, bukan seluruh anggota aktif. Rekap ini hanya bahan pertimbangan dan tidak membuat jadwal otomatis.</p>
    <a href="{{ route('admin.activities.index') }}" class="btn btn-outline">Kembali ke Kegiatan</a>
</div>

<div class="mb-5 flex flex-wrap gap-3 text-sm">
    <span class="rounded-full bg-emerald-50 px-3 py-1.5 font-medium text-emerald-800">Sudah mengisi: {{ $sudahMengisi->count() }}</span>
    <span class="rounded-full bg-amber-50 px-3 py-1.5 font-medium text-amber-800">Belum mengisi: {{ $belumMengisi->count() }}</span>
</div>

<div class="grid gap-4 lg:grid-cols-2">
    @foreach($rekap as $hari)
        <article class="card {{ $hari['palingCocok'] ? 'border-2 border-gold' : '' }}">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-serif text-xl font-semibold">{{ $hari['nama'] }}</h2>
                    <p class="mt-1 text-sm text-ink/65">Bisa: <strong>{{ $hari['jumlahBisa'] }}</strong> dari {{ $sudahMengisi->count() }} anggota ({{ $hari['persentase'] }}%)</p>
                </div>
                @if($hari['palingCocok'])<span class="rounded-full bg-gold/20 px-3 py-1 text-xs font-bold text-ink">Paling cocok</span>@endif
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <h3 class="mb-2 text-xs font-bold uppercase tracking-wide text-emerald-800">Bisa ({{ $hari['jumlahBisa'] }})</h3>
                    <ul class="space-y-2 text-sm">
                        @forelse($hari['bisa'] as $isian)
                            <li><span class="font-medium">{{ $isian->member->nama_lengkap }}</span>@if($isian->catatan)<span class="block text-xs text-ink/60">{{ $isian->catatan }}</span>@endif</li>
                        @empty<li class="text-ink/50">Belum ada anggota.</li>@endforelse
                    </ul>
                </div>
                <div>
                    <h3 class="mb-2 text-xs font-bold uppercase tracking-wide text-bata">Tidak bisa ({{ $hari['jumlahTidakBisa'] }})</h3>
                    <ul class="space-y-2 text-sm">
                        @forelse($hari['tidakBisa'] as $isian)
                            <li><span class="font-medium">{{ $isian->member->nama_lengkap }}</span>@if($isian->catatan)<span class="block text-xs text-ink/60">{{ $isian->catatan }}</span>@endif</li>
                        @empty<li class="text-ink/50">Belum ada anggota.</li>@endforelse
                    </ul>
                </div>
            </div>
        </article>
    @endforeach
</div>

<section class="card mt-5">
    <h2 class="font-serif text-lg font-semibold">Anggota aktif yang belum mengisi</h2>
    @if($belumMengisi->isEmpty())
        <p class="mt-2 text-sm text-ink/60">Semua anggota aktif sudah mengisi.</p>
    @else
        <ul class="mt-3 grid gap-2 text-sm sm:grid-cols-2 lg:grid-cols-3">
            @foreach($belumMengisi as $member)<li>{{ $member->nama_lengkap }}</li>@endforeach
        </ul>
    @endif
</section>
@endsection
