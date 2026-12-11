@extends('layouts.panel')
@section('title', $event->exists ? 'Ubah Acara' : 'Tambah Acara')
@section('subtitle', $event->exists ? 'Perbarui informasi acara dan penampilan.' : 'Tambahkan acara atau penampilan komunitas.')
@section('content')
<form method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" class="card max-w-2xl space-y-4">
    @csrf @if($event->exists) @method('PUT') @endif
    <x-input name="nama" label="Nama acara / penampilan" :value="$event->nama" placeholder="mis. Pekan Kesenian Bali" required />
    <div class="grid gap-4 sm:grid-cols-2">
        <x-input name="tanggal" label="Tanggal" type="date" :value="$event->tanggal?->format('Y-m-d')" required />
        <x-select name="status" label="Status" :value="$event->status" :options="['rencana' => 'Direncanakan', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'batal' => 'Dibatalkan']" />
    </div>
    <x-input name="lokasi" label="Lokasi" :value="$event->lokasi" required />
    <x-input name="jenis_penampilan" label="Jenis penampilan" :value="$event->jenis_penampilan" placeholder="mis. tari, tabuh, drama" required />
    <x-textarea name="deskripsi" label="Deskripsi" :value="$event->deskripsi" />
    <div>
        <p class="mb-2 text-sm font-medium">Anggota yang terlibat</p>
        <div class="grid max-h-56 gap-1 overflow-y-auto rounded-xl border border-ink/15 p-3 sm:grid-cols-2">
            @forelse($members as $m)
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="member_ids[]" value="{{ $m->id }}" @checked(in_array($m->id, old('member_ids', $terpilih))) class="rounded"> {{ $m->nama_lengkap }}</label>
            @empty
                <p class="text-sm text-ink/50">Belum ada anggota aktif.</p>
            @endforelse
        </div>
    </div>
    <div class="flex flex-col gap-3 sm:flex-row"><button class="btn btn-primary w-full sm:w-auto">Simpan</button><a href="{{ route('admin.events.index') }}" class="btn btn-outline w-full sm:w-auto">Batal</a></div>
</form>
@endsection
