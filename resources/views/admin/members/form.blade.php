@extends('layouts.panel')
@section('title', $member->exists ? 'Ubah Anggota' : 'Tambah Anggota')
@section('content')
<form method="POST" action="{{ $member->exists ? route('admin.members.update', $member) : route('admin.members.store') }}" class="card max-w-2xl space-y-4">
    @csrf @if($member->exists) @method('PUT') @endif
    <x-input name="nama_lengkap" label="Nama lengkap" :value="$member->nama_lengkap" required />
    @unless($member->exists)
        <div class="grid gap-4 sm:grid-cols-2">
            <x-input name="email" label="Email (untuk login)" type="email" required />
            <x-input name="password" label="Kata sandi awal" type="password" required />
        </div>
    @endunless
    <x-textarea name="alamat" label="Alamat" :value="$member->alamat" required />
    <div class="grid gap-4 sm:grid-cols-2">
        <x-input name="no_whatsapp" label="Nomor WhatsApp" :value="$member->no_whatsapp" required />
        <x-input name="tanggal_lahir" label="Tanggal lahir" type="date" :value="$member->tanggal_lahir?->format('Y-m-d')" required />
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <x-input name="minat_seni" label="Bidang / minat seni" :value="$member->minat_seni" />
        <x-select name="status" label="Status keanggotaan" :value="$member->status" :options="['pending' => 'Pending', 'aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']" />
    </div>
    <div class="flex gap-3"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.members.index') }}" class="btn btn-outline">Batal</a></div>
</form>
@endsection
