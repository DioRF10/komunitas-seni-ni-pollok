@extends('layouts.panel')
@section('title', 'Acara & Penampilan')
@section('subtitle', 'Kelola jadwal acara, jenis penampilan, dan anggota yang terlibat.')
@section('content')
<div class="mb-5 flex justify-end"><a href="{{ route('admin.events.create') }}" class="btn btn-primary w-full sm:w-auto">+ Tambah Acara</a></div>
<div class="card overflow-x-auto p-0">
    <table class="tbl">
        <thead><tr><th>Tanggal</th><th>Acara</th><th>Jenis penampilan</th><th>Anggota terlibat</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        @forelse($events as $e)
            <tr>
                <td class="whitespace-nowrap">{{ $e->tanggal->translatedFormat('d M Y') }}</td>
                <td><p class="font-semibold">{{ $e->nama }}</p><p class="text-xs text-ink/50">{{ $e->lokasi }}</p></td>
                <td>{{ $e->jenis_penampilan }}</td>
                <td>{{ $e->members_count }}</td>
                <td><x-badge :status="$e->status" /></td>
                <td>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.events.edit', $e) }}" class="btn btn-outline btn-sm">Ubah</a>
                        <form method="POST" action="{{ route('admin.events.destroy', $e) }}" onsubmit="return confirm('Hapus acara ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-8 text-center text-ink/60">Belum ada acara.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $events->links() }}</div>
@endsection
