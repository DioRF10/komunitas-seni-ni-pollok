@extends('layouts.panel')
@section('title', 'Kehadiran')
@section('subtitle', 'Catat kehadiran anggota untuk kegiatan “'.$activity->judul.'”.')
@section('content')
<div class="mb-5">
    <h2 class="font-serif text-2xl font-semibold">{{ $activity->judul }}</h2>
    <p class="text-sm text-ink/60">{{ $activity->tanggal->translatedFormat('l, d F Y') }} &middot; {{ $activity->lokasi }}</p>
</div>
<form method="POST" action="{{ route('admin.activities.attendance.save', $activity) }}">
    @csrf
    <div class="card overflow-x-auto p-0">
        <table class="tbl">
            <thead><tr><th>Anggota</th><th>Alasan izin</th><th>Hadir</th><th>Izin</th><th>Alpa</th></tr></thead>
            <tbody>
            @forelse($members as $m)
                @php $catatan = $current->get($m->id); $now = $catatan?->status ?? 'hadir'; @endphp
                <tr>
                    <td class="font-semibold">{{ $m->nama_lengkap }}@if($catatan?->izin_dari_anggota)<span class="mt-1 block text-xs font-medium text-amber-800">Izin dari anggota</span>@elseif($catatan?->hadir_dari_anggota)<span class="mt-1 block text-xs font-medium text-emerald-800">Konfirmasi hadir dari anggota</span>@endif</td>
                    <td class="max-w-xs text-sm text-ink/70">{{ $catatan?->izin_dari_anggota ? $catatan->alasan_izin : '—' }}</td>
                    @foreach(['hadir', 'izin', 'alpa'] as $s)
                        <td><input type="radio" name="status[{{ $m->id }}]" value="{{ $s }}" @checked($now === $s) class="h-4 w-4 accent-ink"></td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="5" class="py-8 text-center text-ink/60">Belum ada anggota aktif.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5 flex flex-col gap-3 sm:flex-row"><button class="btn btn-primary w-full sm:w-auto">Simpan Kehadiran</button><a href="{{ route('admin.activities.index') }}" class="btn btn-outline w-full sm:w-auto">Kembali</a></div>
</form>
@endsection
