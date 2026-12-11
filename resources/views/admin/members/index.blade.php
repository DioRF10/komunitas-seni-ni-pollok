@extends('layouts.panel')
@section('title', 'Anggota')
@section('subtitle', 'Kelola pendaftaran, status keanggotaan, dan data anggota komunitas.')
@section('content')
<div class="mb-5 flex flex-wrap items-end justify-between gap-3">
    <form method="GET" class="flex flex-wrap items-end gap-3">
        <x-input name="q" label="Cari" :value="request('q')" placeholder="Nama / WhatsApp" />
        <x-select name="status" label="Status" :value="request('status')" kosong="Semua" :options="['pending' => 'Menunggu', 'aktif' => 'Aktif', 'nonaktif' => 'Nonaktif', 'ditolak' => 'Ditolak']" />
        <button class="btn btn-outline">Filter</button>
    </form>
    <a href="{{ route('admin.members.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
</div>
<div class="card overflow-x-auto p-0">
    <table class="tbl">
        <thead><tr><th>Nama</th><th>WhatsApp</th><th>Minat seni</th><th>Status</th><th>Hadir</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        @forelse($members as $m)
            <tr>
                <td><p class="font-semibold">{{ $m->nama_lengkap }}</p><p class="text-xs text-ink/50">{{ $m->user?->email }}</p></td>
                <td>{{ $m->no_whatsapp }}</td>
                <td>{{ $m->minat_seni ?? '-' }}</td>
                <td><x-badge :status="$m->status" /></td>
                <td>{{ $m->hadir_count }}</td>
                <td>
                    <div class="flex flex-wrap justify-end gap-2">
                        @if($m->status === 'pending')
                            <form method="POST" action="{{ route('admin.members.approve', $m) }}">@csrf<button class="btn btn-primary btn-sm">Setujui</button></form>
                            <form method="POST" action="{{ route('admin.members.reject', $m) }}" onsubmit="return confirm('Tolak pendaftaran ini?')">@csrf<button class="btn btn-danger btn-sm">Tolak</button></form>
                        @endif
                        <a href="{{ route('admin.members.edit', $m) }}" class="btn btn-outline btn-sm">Ubah</a>
                        <form method="POST" action="{{ route('admin.members.destroy', $m) }}" onsubmit="return confirm('Hapus anggota beserta riwayatnya?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-8 text-center text-ink/60">Tidak ada data anggota.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $members->links() }}</div>
@endsection
