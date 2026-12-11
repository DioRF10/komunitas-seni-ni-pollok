@extends('layouts.panel')
@section('title', $workshop->exists ? 'Ubah Workshop' : 'Tambah Workshop')
@section('subtitle', $workshop->exists ? 'Perbarui informasi dan jadwal workshop.' : 'Tambahkan workshop agar dapat dilihat dan diikuti peserta.')
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $workshop->exists ? route('admin.workshops.update', $workshop) : route('admin.workshops.store') }}" class="card max-w-2xl space-y-4">
    @csrf @if($workshop->exists) @method('PUT') @endif
    <x-input name="judul" label="Judul workshop" :value="$workshop->judul" required />
    <x-textarea name="deskripsi" label="Deskripsi" rows="4" :value="$workshop->deskripsi" required />
    <div class="grid gap-4 sm:grid-cols-2">
        <x-input name="tanggal" label="Tanggal mulai workshop" type="date" :value="$workshop->tanggal?->format('Y-m-d')" required />
        <x-input name="tanggal_selesai" label="Tanggal selesai workshop (opsional)" type="date" :value="$workshop->tanggal_selesai?->format('Y-m-d')" />
        <x-input name="tanggal_buka_pendaftaran" label="Tanggal buka pendaftaran (opsional)" type="date" :value="$workshop->tanggal_buka_pendaftaran?->format('Y-m-d')" />
        <x-input name="tanggal_tutup_pendaftaran" label="Tanggal tutup pendaftaran (opsional)" type="date" :value="$workshop->tanggal_tutup_pendaftaran?->format('Y-m-d')" />
        <x-input name="waktu_mulai" label="Waktu mulai" type="time" :value="substr($workshop->waktu_mulai ?? '', 0, 5)" />
        <x-input name="waktu_selesai" label="Waktu selesai" type="time" :value="substr($workshop->waktu_selesai ?? '', 0, 5)" />
    </div>
    <div>
        <label for="foto" class="mb-1 block text-sm font-medium">Foto workshop</label>
        <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-ink/15 bg-white px-3 py-2 text-sm">
        <p class="mt-1 text-xs text-ink/60">Format JPG, PNG, atau WebP. Maksimal 5 MB.</p>
        @if($workshop->foto_path)<img src="{{ asset('storage/'.$workshop->foto_path) }}" alt="Foto workshop saat ini" class="mt-3 h-36 w-56 rounded-xl object-cover">@endif
        @error('foto')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <x-input name="lokasi" label="Lokasi" :value="$workshop->lokasi" required />
    <div class="grid gap-4 sm:grid-cols-3">
        <x-input name="biaya" label="Biaya (Rp, 0 = gratis)" type="number" min="0" :value="$workshop->biaya" required />
        <x-input name="kuota" label="Kuota (kosongkan = tanpa batas)" type="number" min="1" :value="$workshop->kuota" />
        <x-select name="status" label="Status" :value="$workshop->status" :options="['dibuka' => 'Aktif', 'ditutup' => 'Aktif (status otomatis)', 'selesai' => 'Aktif (status otomatis)', 'draft' => 'Draft (tersembunyi)', 'dibatalkan' => 'Dibatalkan']" />
    </div>
    <x-textarea name="pengumuman" label="Pengumuman untuk peserta" :value="$workshop->pengumuman" />
    <x-textarea name="yang_didapat" label="Apa yang didapat peserta (satu poin per baris)" rows="5" :value="$workshop->yang_didapat" placeholder="Teknik dasar tari Legong&#10;Sertifikat peserta&#10;Materi latihan" />
    <div class="flex flex-col gap-3 sm:flex-row"><button class="btn btn-primary w-full sm:w-auto">Simpan</button><a href="{{ route('admin.workshops.index') }}" class="btn btn-outline w-full sm:w-auto">Batal</a></div>
</form>
@endsection
