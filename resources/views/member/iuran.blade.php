@extends('layouts.public')
@section('title', 'Iuran Saya')
@section('hero') @include('publik._banner', ['judul' => 'Iuran Saya', 'sub' => 'Lihat status iuran dan kirim bukti pembayaran.']) @endsection
@section('content')
<section class="mx-auto max-w-7xl px-5 pb-16 sm:px-6 lg:px-12">
<x-alert />
<div class="card overflow-x-auto p-0">
    <table class="tbl">
        <thead><tr><th>Periode</th><th>Nominal</th><th>Status</th><th>Metode</th><th>Bukti pembayaran</th></tr></thead>
        <tbody>
        @forelse($dues as $d)
            <tr>
                <td class="font-semibold">{{ \Carbon\Carbon::createFromFormat('Y-m', $d->periode)->translatedFormat('F Y') }}</td>
                <td><x-rupiah :nilai="$d->nominal" /></td>
                <td><x-badge :status="$d->status" /></td>
                <td>{{ $d->metode ?? '-' }}</td>
                <td>
                    @if($d->status === 'belum_bayar')
                        <form method="POST" action="{{ route('member.iuran.bayar', $d) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
                            @csrf
                            <input type="file" name="bukti" accept="image/*" required class="max-w-48 text-xs">
                            <button class="btn btn-primary btn-sm">Kirim</button>
                        </form>
                        @error('bukti')<p class="mt-1 text-xs text-bata">{{ $message }}</p>@enderror
                    @elseif($d->status === 'menunggu_verifikasi')<span class="text-xs text-ink/60">Menunggu verifikasi pengurus</span>
                    @else<span class="text-xs text-ink/60">Lunas {{ $d->paid_at?->translatedFormat('d M Y') }}</span>@endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="py-8 text-center text-ink/60">Belum ada tagihan iuran.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<p class="mt-4 text-sm text-ink/60">Iuran dapat dibayar tunai kepada pengurus, atau melalui transfer bank lalu unggah bukti transfer di atas. Pengurus akan memverifikasinya.</p>
</section>
@endsection
