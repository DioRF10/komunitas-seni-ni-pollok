@extends('layouts.panel')
@section('title', $workshop->exists ? 'Ubah Workshop' : 'Tambah Workshop')
@section('content')
<form method="POST" action="{{ $workshop->exists ? route('admin.workshops.update', $workshop) : route('admin.workshops.store') }}" class="card max-w-2xl space-y-4">
    @csrf @if($workshop->exists) @method('PUT') @endif
    <x-input name="judul" label="Judul workshop" :value="$workshop->judul" required />
    <x-textarea name="deskripsi" label="Deskripsi" rows="4" :value="$workshop->deskripsi" required />
    <div class="grid gap-4 sm:grid-cols-2">
        <x-input name="tanggal" label="Tanggal" type="date" :value="$workshop->tanggal?->format('Y-m-d')" required />
        <x-input name="waktu_mulai" label="Waktu mulai" type="time" :value="substr($workshop->waktu_mulai ?? '', 0, 5)" />
    </div>
    <x-input name="lokasi" label="Lokasi" :value="$workshop->lokasi" required />
    <div class="grid gap-4 sm:grid-cols-3">
        <x-input name="biaya" label="Biaya (Rp, 0 = gratis)" type="number" min="0" :value="$workshop->biaya" required />
        <x-input name="kuota" label="Kuota (kosongkan = tanpa batas)" type="number" min="1" :value="$workshop->kuota" />
        <x-select name="status" label="Status" :value="$workshop->status" :options="['draft' => 'Draft (tersembunyi)', 'dibuka' => 'Dibuka', 'ditutup' => 'Ditutup', 'selesai' => 'Selesai']" />
    </div>
    <x-textarea name="pengumuman" label="Pengumuman untuk peserta" :value="$workshop->pengumuman" />
    <div class="flex gap-3"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.workshops.index') }}" class="btn btn-outline">Batal</a></div>
</form>
@endsection
