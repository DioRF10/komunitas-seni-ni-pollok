@extends('layouts.panel')
@section('title', $activity->exists ? 'Ubah Kegiatan' : 'Tambah Kegiatan')
@section('subtitle', $activity->exists ? 'Perbarui jadwal dan informasi kegiatan atau latihan.' : 'Buat jadwal kegiatan atau latihan untuk anggota.')
@section('content')
<form method="POST" action="{{ $activity->exists ? route('admin.activities.update', $activity) : route('admin.activities.store') }}" class="card max-w-2xl space-y-4">
    @csrf @if($activity->exists) @method('PUT') @endif
    <x-input name="judul" label="Judul" :value="$activity->judul" required />
    <div class="grid gap-4 sm:grid-cols-3">
        <x-select name="jenis" label="Jenis" :value="$activity->jenis" :options="['latihan' => 'Sesi latihan', 'kegiatan' => 'Kegiatan']" />
        <x-input name="tanggal" label="Tanggal" type="date" :value="$activity->tanggal?->format('Y-m-d')" required />
        <x-input name="waktu_mulai" label="Waktu mulai" type="time" :value="substr($activity->waktu_mulai ?? '', 0, 5)" />
    </div>
    <x-input name="lokasi" label="Lokasi" :value="$activity->lokasi" required />
    <x-textarea name="deskripsi" label="Deskripsi" :value="$activity->deskripsi" />
    <x-textarea name="pengumuman" label="Pengumuman untuk anggota" :value="$activity->pengumuman" />
    <div class="flex flex-col gap-3 sm:flex-row"><button class="btn btn-primary w-full sm:w-auto">Simpan</button><a href="{{ route('admin.activities.index') }}" class="btn btn-outline w-full sm:w-auto">Batal</a></div>
</form>
@endsection
