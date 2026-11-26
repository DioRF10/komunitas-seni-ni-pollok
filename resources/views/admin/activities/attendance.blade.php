@extends('layouts.panel')
@section('title', 'Kehadiran')
@section('content')
<div class="mb-5">
    <h2 class="font-serif text-2xl font-semibold">{{ $activity->judul }}</h2>
    <p class="text-sm text-ink/60">{{ $activity->tanggal->translatedFormat('l, d F Y') }} &middot; {{ $activity->lokasi }}</p>
</div>
<form method="POST" action="{{ route('admin.activities.attendance.save', $activity) }}">
    @csrf
    <div class="card overflow-x-auto p-0">
        <table class="tbl">
            <thead><tr><th>Anggota</th><th>Hadir</th><th>Izin</th><th>Alpa</th></tr></thead>
            <tbody>
            @forelse($members as $m)
                @php $now = $current[$m->id] ?? 'hadir'; @endphp
                <tr>
                    <td class="font-semibold">{{ $m->nama_lengkap }}</td>
                    @foreach(['hadir', 'izin', 'alpa'] as $s)
                        <td><input type="radio" name="status[{{ $m->id }}]" value="{{ $s }}" @checked($now === $s) class="h-4 w-4 accent-ink"></td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="4" class="py-8 text-center text-ink/60">Belum ada anggota aktif.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5 flex gap-3"><button class="btn btn-primary">Simpan Kehadiran</button><a href="{{ route('admin.activities.index') }}" class="btn btn-outline">Kembali</a></div>
</form>
@endsection
