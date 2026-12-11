@extends('layouts.panel')
@section('title', $member->exists ? 'Ubah Anggota' : 'Tambah Anggota')
@section('subtitle', $member->exists ? 'Perbarui informasi anggota komunitas.' : 'Tambahkan data anggota baru ke sistem komunitas.')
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
        <x-input name="tempat_lahir" label="Tempat lahir" :value="$member->tempat_lahir" />
        <x-select name="jenis_kelamin" label="Jenis kelamin" :value="$member->jenis_kelamin" :options="['laki_laki' => 'Laki-laki', 'perempuan' => 'Perempuan']" kosong="Belum diisi" />
        <x-input name="minat_seni" label="Bidang / minat seni" :value="$member->minat_seni" />
        <x-select name="status" label="Status keanggotaan" :value="$member->status" :options="['pending' => 'Menunggu', 'aktif' => 'Aktif', 'nonaktif' => 'Nonaktif', 'ditolak' => 'Ditolak']" />
    </div>
    <x-textarea name="alasan_bergabung" label="Alasan bergabung" :value="$member->alasan_bergabung" rows="4" />
    @if ($member->exists)
        <div class="rounded-xl bg-cream/70 p-4 text-sm">
            <p class="font-semibold">Persetujuan pendaftaran</p>
            <p class="mt-2">Aturan komunitas: {{ $member->persetujuan_aturan ? 'Disetujui' : 'Belum tercatat' }}</p>
            <p>Penggunaan data pribadi: {{ $member->persetujuan_data_pribadi ? 'Disetujui' : 'Belum tercatat' }}</p>
        </div>
    @endif
    <div class="flex flex-col gap-3 sm:flex-row"><button class="btn btn-primary w-full sm:w-auto">Simpan</button><a href="{{ route('admin.members.index') }}" class="btn btn-outline w-full sm:w-auto">Batal</a></div>
</form>
@endsection
