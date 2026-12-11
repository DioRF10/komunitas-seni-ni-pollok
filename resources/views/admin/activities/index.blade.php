@extends('layouts.panel')
@section('title', 'Kegiatan & Latihan')
@section('subtitle', 'Atur jadwal kegiatan dan latihan, lalu pantau kehadiran anggota.')
@section('content')
<div class="mb-5 flex flex-wrap justify-end gap-2"><a href="{{ route('admin.activities.availability') }}" class="btn btn-outline">Rekap Ketersediaan Latihan</a><a href="{{ route('admin.activities.create') }}" class="btn btn-primary">+ Tambah Kegiatan</a></div>
<div class="card overflow-x-auto p-0">
    <table class="tbl">
        <thead><tr><th>Tanggal</th><th>Kegiatan</th><th>Jenis</th><th>Hadir</th><th>Izin</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        @forelse($activities as $a)
            <tr>
                <td class="whitespace-nowrap">{{ $a->tanggal->translatedFormat('d M Y') }}{{ $a->waktu_mulai ? ', '.substr($a->waktu_mulai, 0, 5) : '' }}</td>
                <td><p class="font-semibold">{{ $a->judul }}</p><p class="text-xs text-ink/50">{{ $a->lokasi }}</p></td>
                <td class="capitalize">{{ $a->jenis }}</td>
                <td>{{ $a->hadir_count }}</td>
                <td>{{ $a->izin_anggota_count }}</td>
                <td>
                    <div class="flex flex-wrap justify-end gap-2">
                        <a href="{{ route('admin.activities.attendance', $a) }}" class="btn btn-primary btn-sm">Kehadiran</a>
                        <a href="{{ route('admin.activities.edit', $a) }}" class="btn btn-outline btn-sm">Ubah</a>
                        <form method="POST" action="{{ route('admin.activities.destroy', $a) }}" onsubmit="return confirm('Hapus kegiatan ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-8 text-center text-ink/60">Belum ada kegiatan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $activities->links() }}</div>
@endsection
