@extends('layouts.panel')
@section('title', $doc->exists ? 'Ubah Dokumentasi' : 'Unggah Dokumentasi')
@section('content')
<form method="POST" action="{{ $doc->exists ? route('admin.docs.update', $doc) : route('admin.docs.store') }}" enctype="multipart/form-data" class="card max-w-2xl space-y-4">
    @csrf @if($doc->exists) @method('PUT') @endif
    <x-input name="judul" label="Judul" :value="$doc->judul" required />
    <x-textarea name="deskripsi" label="Keterangan" :value="$doc->deskripsi" />
    <x-select name="tipe" label="Jenis" :value="$doc->tipe" :options="['foto' => 'Foto', 'video' => 'Video']" />
    <div>
        <label for="file" class="mb-1 block text-sm font-medium">Berkas (jpg, png, webp, mp4, webm — maks 50 MB)</label>
        <input id="file" type="file" name="file" accept="image/*,video/mp4,video/webm" class="block w-full text-sm">
        @error('file')<p class="mt-1 text-xs text-bata">{{ $message }}</p>@enderror
        @if($doc->file_path)<p class="mt-1 text-xs text-ink/50">Berkas saat ini tersimpan. Pilih berkas baru untuk menggantinya.</p>@endif
    </div>
    <x-input name="video_url" label="atau tautan video (YouTube dsb.)" type="url" :value="$doc->video_url" />
    <div class="grid gap-4 sm:grid-cols-3">
        <x-select name="activity_id" label="Kegiatan" :value="$doc->activity_id" kosong="-" :options="$activities->pluck('judul', 'id')->all()" />
        <x-select name="workshop_id" label="Workshop" :value="$doc->workshop_id" kosong="-" :options="$workshops->pluck('judul', 'id')->all()" />
        <x-select name="event_id" label="Acara" :value="$doc->event_id" kosong="-" :options="$events->pluck('nama', 'id')->all()" />
    </div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="publik" value="1" @checked(old('publik', $doc->publik)) class="rounded"> Tampilkan di galeri publik</label>
    <div class="flex gap-3"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.docs.index') }}" class="btn btn-outline">Batal</a></div>
</form>
@endsection
