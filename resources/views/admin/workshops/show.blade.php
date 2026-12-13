@extends('layouts.panel')
@section('title', 'Peserta Workshop')
@section('subtitle', 'Kelola pembayaran dan kehadiran peserta untuk workshop “'.$workshop->judul.'”.')
@section('content')
<div class="mb-5">
    <h2 class="font-serif text-2xl font-semibold">{{ $workshop->judul }}</h2>
    <p class="text-sm text-ink/60">{{ $workshop->tanggal->translatedFormat('d F Y') }} &middot; {{ $workshop->lokasi }} &middot; <a href="{{ route('admin.workshops.index') }}" class="underline">Kembali</a></p>
</div>
<div class="card overflow-x-auto p-0">
    <table class="tbl">
        <thead><tr><th>Peserta</th><th>Kontak</th><th>Pembayaran</th><th>Verifikasi</th><th>Hadir</th></tr></thead>
        <tbody>
        @forelse($registrations as $r)
            <tr>
                <td><p class="font-semibold">{{ $r->nama }}</p><p class="text-xs text-ink/50">{{ $r->member_id ? 'Anggota' : 'Umum' }}</p></td>
                <td><p>{{ $r->no_whatsapp }}</p><p class="text-xs text-ink/50">{{ $r->email }}</p></td>
                <td><x-badge :status="$r->status_pembayaran" />@if($r->paid_at)<p class="mt-1 text-xs text-ink/50">{{ $r->paid_at->translatedFormat('d M Y H:i') }}</p>@endif</td>
                <td>
                    @if($r->terverifikasi)<span class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-800"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-100" aria-hidden="true">✓</span>Sudah diperiksa</span>
                    @elseif($r->status_pembayaran === 'paid')
                        <form method="POST" action="{{ route('admin.registrations.verifikasi', $r) }}">@csrf<button class="btn btn-primary btn-sm">Tandai sudah diperiksa</button></form>
                    @else<span class="text-xs text-ink/50">-</span>@endif
                </td>
                <td>
                    @if($r->terverifikasi)
                        <form method="POST" action="{{ route('admin.registrations.hadir', $r) }}">@csrf<button class="btn {{ $r->hadir ? 'btn-primary' : 'btn-outline' }} btn-sm">{{ $r->hadir ? 'Hadir' : 'Tandai hadir' }}</button></form>
                    @else<span class="text-xs text-ink/50">-</span>@endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="py-8 text-center text-ink/60">Belum ada pendaftar.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
