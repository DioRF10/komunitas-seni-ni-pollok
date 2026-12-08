@extends('layouts.public')
@section('title', 'Iuran Saya')
@section('content')
<section class="bg-cream pb-16">
<div class="mx-auto max-w-7xl px-5 pt-28 sm:px-6 lg:px-12">
<div class="mb-8">
    <span class="garis-emas"></span>
    <h1 class="font-serif text-4xl font-semibold leading-tight tracking-tight md:text-5xl">Iuran Saya</h1>
    <p class="mt-2 text-lg leading-relaxed text-ink/85">Lihat status iuran dan kirim bukti pembayaran.</p>
</div>
<x-alert />
<div class="mb-6 flex flex-col gap-3 rounded-2xl border border-peach bg-peach/45 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
    <div>
        <p class="text-sm font-semibold text-ink/70">Total tagihan belum lunas</p>
        <p class="mt-1 font-serif text-3xl font-semibold text-ink"><x-rupiah :nilai="$totalBelumLunas" /></p>
    </div>
    <div class="sm:text-right">
        <p class="font-semibold text-ink">{{ $jumlahBulanBelumLunas }} bulan</p>
        <p class="mt-1 text-sm text-ink/65">Termasuk tagihan yang menunggu verifikasi.</p>
    </div>
</div>
<div class="card overflow-x-auto p-0">
    <table class="tbl">
        <thead><tr><th>Periode</th><th>Nominal</th><th>Status</th><th>Metode</th><th>Bukti pembayaran</th></tr></thead>
        <tbody>
        @forelse($dues as $d)
            <tr>
                <td class="font-semibold">{{ \Carbon\Carbon::createFromFormat('Y-m', $d->periode)->translatedFormat('F Y') }}</td>
                <td><x-rupiah :nilai="$d->nominal" /></td>
                <td><x-badge :status="$d->status" /></td>
                <td>{{ $d->metode ? ucfirst($d->metode) : '-' }}</td>
                <td>
                    @if($d->status === 'belum_bayar')
                        <form method="POST" action="{{ route('member.iuran.bayar', $d) }}" enctype="multipart/form-data" x-data="{ metode: '' }" class="flex min-w-48 flex-col items-start gap-2">
                            @csrf
                            <select name="metode" x-model="metode" required class="w-full rounded-lg border border-peach bg-white px-2.5 py-2 text-xs text-ink focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
                                <option value="">Pilih metode pembayaran</option>
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer</option>
                            </select>
                            @error('metode')<p class="text-xs text-bata">{{ $message }}</p>@enderror
                            <div x-show="metode === 'transfer'" x-cloak class="w-full">
                                <label class="mb-1 block text-xs text-ink/65">Unggah bukti transfer</label>
                                <input type="file" name="bukti" accept="image/*" :required="metode === 'transfer'" class="max-w-48 text-xs">
                            </div>
                            <button :disabled="!metode" class="btn btn-primary btn-sm disabled:cursor-not-allowed disabled:opacity-50"><span x-show="metode !== 'tunai'">Kirim Bukti</span><span x-show="metode === 'tunai'">Ajukan Tunai</span></button>
                        </form>
                        @error('bukti')<p class="mt-1 text-xs text-bata">{{ $message }}</p>@enderror
                    @elseif($d->status === 'menunggu_verifikasi')
                        <span class="text-xs text-ink/60">{{ $d->metode === 'tunai' ? 'Menunggu konfirmasi tunai' : 'Menunggu verifikasi transfer' }} oleh pengurus</span>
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
</div>
</section>
@endsection
