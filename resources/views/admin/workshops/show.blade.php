@extends('layouts.panel')
@section('title', 'Peserta Workshop')
@section('subtitle', 'Periksa pembayaran peserta workshop â€œ'.$workshop->judul.'â€.')
@section('content')
<div class="mb-5">
    <h2 class="font-serif text-2xl font-semibold">{{ $workshop->judul }}</h2>
    <p class="text-sm text-ink/60">{{ $workshop->tanggal->translatedFormat('d F Y') }} &middot; {{ $workshop->lokasi }} &middot; <a href="{{ route('admin.workshops.index') }}" class="underline">Kembali</a></p>
</div>
<div class="card overflow-x-auto p-0">
    <table class="tbl">
        <thead><tr><th>Peserta</th><th>Kontak</th><th>Pembayaran</th><th>Verifikasi Pembayaran</th></tr></thead>
        <tbody>
        @forelse($registrations as $r)
            <tr>
                <td><p class="font-semibold">{{ $r->nama }}</p><p class="text-xs text-ink/50">{{ $r->member_id ? 'Anggota' : 'Umum' }}</p></td>
                <td><p>{{ $r->no_whatsapp }}</p><p class="text-xs text-ink/50">{{ $r->email }}</p></td>
                <td><x-badge :status="$r->status_pembayaran" />@if($r->paid_at)<p class="mt-1 text-xs text-ink/50">{{ $r->paid_at->translatedFormat('d M Y H:i') }}</p>@endif</td>
                <td>
                    @if($r->terverifikasi)
                        <span class="text-sm font-semibold text-emerald-800">Sudah diverifikasi</span>
                    @else
                        <span class="text-sm text-ink/60">Belum diverifikasi</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="py-8 text-center text-ink/60">Belum ada pendaftar.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
