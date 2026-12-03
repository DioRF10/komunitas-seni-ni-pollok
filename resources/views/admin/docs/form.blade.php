@extends('layouts.panel')
@section('title', $doc->exists ? 'Ubah Dokumentasi' : 'Unggah Dokumentasi')
@section('content')
@php
    $photoPaths = $doc->file_paths !== null ? $doc->file_paths : ($doc->file_path && $doc->tipe === 'foto' ? [$doc->file_path] : []);
    $formType = old('tipe', $doc->tipe);
@endphp

<div class="mx-auto max-w-4xl" x-data="{ tipe: @js($formType), remaining: {{ max(0, 7 - count($photoPaths)) }}, removed: 0, available() { return Math.min(7, this.remaining + this.removed) } }">
    <div class="mb-6">
        <p class="text-sm text-ink/60">{{ $doc->exists ? 'Perbarui informasi dan media dokumentasi.' : 'Tambahkan momen kegiatan ke galeri dokumentasi.' }}</p>
    </div>

    <form method="POST" action="{{ $doc->exists ? route('admin.docs.update', $doc) : route('admin.docs.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf @if($doc->exists) @method('PUT') @endif

        <section class="rounded-2xl border border-ink/10 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gold/10 text-sm font-bold text-gold">01</span>
                <div><h2 class="font-serif text-lg font-semibold">Informasi dokumentasi</h2><p class="mt-0.5 text-sm text-ink/55">Isi judul dan keterangan yang akan dilihat pengunjung.</p></div>
            </div>
            <div class="space-y-4">
                <x-input name="judul" label="Judul dokumentasi" :value="$doc->judul" placeholder="Contoh: Latihan tari menjelang pementasan" required />
                <x-textarea name="deskripsi" label="Keterangan" :value="$doc->deskripsi" rows="4" placeholder="Ceritakan kegiatan, waktu, atau hal menarik dari dokumentasi ini." />
                <div class="max-w-xs">
                    <x-select name="tipe" label="Jenis media" :value="$doc->tipe" :options="['foto' => 'Foto', 'video' => 'Video']" x-model="tipe" />
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-ink/10 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gold/10 text-sm font-bold text-gold">02</span>
                <div><h2 class="font-serif text-lg font-semibold">Berkas media</h2><p class="mt-0.5 text-sm text-ink/55">Pilih foto atau video sesuai jenis media yang dipilih.</p></div>
            </div>

            <div x-show="tipe === 'foto'" x-cloak class="space-y-4">
                <div class="rounded-xl border border-dashed border-ink/20 bg-cream/60 p-4 sm:p-5">
                    <label for="files" class="block text-sm font-semibold">Tambah foto</label>
                    <p class="mt-1 text-sm text-ink/55">JPG, PNG, atau WebP. Maksimal 7 foto untuk satu dokumentasi, masing-masing hingga 50 MB.</p>
                    <input id="files" type="file" name="files[]" accept="image/jpeg,image/png,image/webp" multiple class="mt-4 block w-full rounded-lg text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-ink file:px-4 file:py-2.5 file:font-medium file:text-white hover:file:bg-ink/85">
                    <p class="mt-2 text-xs text-ink/55">Kamu masih bisa menambahkan <span class="font-semibold text-ink" x-text="available()"></span> foto.</p>
                    @error('files')<p class="mt-2 text-xs text-bata">{{ $message }}</p>@enderror
                    @error('files.*')<p class="mt-2 text-xs text-bata">{{ $message }}</p>@enderror
                </div>

                @if($photoPaths)
                    <div>
                        <div class="mb-2 flex items-center justify-between gap-2">
                            <p class="text-sm font-semibold">Foto yang sudah tersimpan</p>
                            <p class="text-xs text-ink/55">Centang foto yang ingin dihapus</p>
                        </div>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                            @foreach($photoPaths as $index => $path)
                                <label class="relative block cursor-pointer overflow-hidden rounded-xl border border-ink/10 bg-cream">
                                    <img src="{{ asset('storage/'.$path) }}" alt="Foto dokumentasi {{ $index + 1 }}" class="aspect-[4/3] w-full object-cover">
                                    <span class="flex items-center gap-2 border-t border-ink/10 px-3 py-2 text-xs font-medium text-ink/75">
                                        <input type="checkbox" name="remove_photos[]" value="{{ $path }}" @change="removed += $event.target.checked ? 1 : -1" class="rounded border-ink/25 text-bata focus:ring-bata/30">
                                        Hapus foto {{ $index + 1 }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div x-show="tipe === 'video'" x-cloak class="space-y-4">
                <div class="rounded-xl border border-dashed border-ink/20 bg-cream/60 p-4 sm:p-5">
                    <label for="file" class="block text-sm font-semibold">Unggah video</label>
                    <p class="mt-1 text-sm text-ink/55">Format MP4 atau WebM, maksimal 50 MB.</p>
                    <input id="file" type="file" name="file" accept="video/mp4,video/webm" class="mt-4 block w-full rounded-lg text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-ink file:px-4 file:py-2.5 file:font-medium file:text-white hover:file:bg-ink/85">
                    @error('file')<p class="mt-2 text-xs text-bata">{{ $message }}</p>@enderror
                    @if($doc->tipe === 'video' && $doc->file_path)<p class="mt-2 text-xs text-ink/60">Video saat ini tersimpan. Pilih berkas baru jika ingin menggantinya.</p>@endif
                </div>
                <div class="text-center text-xs font-semibold uppercase tracking-wider text-ink/40">atau</div>
                <x-input name="video_url" label="Tautan video" type="url" :value="$doc->video_url" placeholder="https://www.youtube.com/watch?v=..." />
                <p class="-mt-2 text-xs text-ink/55">Gunakan tautan publik dari YouTube atau layanan video lain.</p>
            </div>
        </section>

        <section class="rounded-2xl border border-ink/10 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gold/10 text-sm font-bold text-gold">03</span>
                <div><h2 class="font-serif text-lg font-semibold">Kategori dan publikasi</h2><p class="mt-0.5 text-sm text-ink/55">Hubungkan dengan kegiatan dan atur apakah dokumentasi tampil di galeri publik.</p></div>
            </div>
            <div class="grid gap-4 sm:grid-cols-3">
                <x-select name="activity_id" label="Kegiatan" :value="$doc->activity_id" kosong="Tidak terkait" :options="$activities->pluck('judul', 'id')->all()" />
                <x-select name="workshop_id" label="Workshop" :value="$doc->workshop_id" kosong="Tidak terkait" :options="$workshops->pluck('judul', 'id')->all()" />
                <x-select name="event_id" label="Acara" :value="$doc->event_id" kosong="Tidak terkait" :options="$events->pluck('nama', 'id')->all()" />
            </div>
            <label class="mt-5 flex cursor-pointer items-start gap-3 rounded-xl border border-ink/10 bg-cream/50 p-4">
                <input type="checkbox" name="publik" value="1" @checked(old('publik', $doc->publik)) class="mt-0.5 rounded border-ink/25 text-gold focus:ring-gold/30">
                <span><span class="block text-sm font-semibold">Tampilkan di galeri publik</span><span class="mt-0.5 block text-xs text-ink/55">Jika tidak dicentang, dokumentasi hanya terlihat di panel admin.</span></span>
            </label>
        </section>

        <div class="flex flex-col-reverse gap-3 pb-4 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.docs.index') }}" class="btn btn-outline justify-center">Batal</a>
            <button class="btn btn-primary justify-center">{{ $doc->exists ? 'Simpan perubahan' : 'Simpan dokumentasi' }}</button>
        </div>
    </form>
</div>
@endsection
