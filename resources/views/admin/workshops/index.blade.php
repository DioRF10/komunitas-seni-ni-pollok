@extends('layouts.panel')
@section('title', 'Workshop')
@section('subtitle', 'Kelola informasi workshop dan pantau pendaftaran peserta.')
@section('content')
<div class="mb-5 flex flex-col gap-2 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.workshops.verify-payment') }}" class="btn btn-outline w-full sm:w-auto">Verifikasi Pembayaran</a>
    <a href="{{ route('admin.workshops.create') }}" class="btn btn-primary w-full sm:w-auto">+ Tambah Workshop</a>
</div>
<div class="card overflow-x-auto p-0">
    <table class="tbl">
        <thead><tr><th>Tanggal</th><th>Workshop</th><th>Biaya</th><th>Peserta (lunas/total)</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        @forelse($workshops as $w)
            <tr>
                <td class="whitespace-nowrap">{{ $w->tanggal->translatedFormat('d M Y') }}</td>
                <td><p class="font-semibold">{{ $w->judul }}</p><p class="text-xs text-ink/50">{{ $w->lokasi }}</p></td>
                <td>{{ $w->biaya > 0 ? 'Rp '.number_format($w->biaya, 0, ',', '.') : 'Gratis' }}</td>
                <td>{{ $w->lunas_count }} / {{ $w->total_count }}{{ $w->kuota ? ' (kuota '.$w->kuota.')' : '' }}</td>
                <td><x-badge :status="$w->statusPendaftaran()" /></td>
                <td>
                    <div class="flex flex-wrap justify-end gap-2">
                        <a href="{{ route('admin.workshops.show', $w) }}" class="btn btn-primary btn-sm">Peserta</a>
                        <a href="{{ route('admin.workshops.edit', $w) }}" class="btn btn-outline btn-sm">Ubah</a>
                        <form method="POST" action="{{ route('admin.workshops.destroy', $w) }}" onsubmit="return confirm('Hapus workshop beserta data pendaftarnya?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-8 text-center text-ink/60">Belum ada workshop.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $workshops->links() }}</div>
@endsection
