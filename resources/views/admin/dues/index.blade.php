@extends('layouts.panel')
@section('title', 'Iuran Anggota')
@section('content')
<div class="grid gap-5 lg:grid-cols-3">
    <form method="POST" action="{{ route('admin.dues.generate') }}" class="card space-y-4">
        @csrf
        <h2 class="font-serif text-lg font-semibold">Buat tagihan iuran</h2>
        <x-input name="periode" label="Periode" type="month" :value="$periode" required />
        <x-input name="nominal" label="Nominal (Rp)" type="number" min="1000" :value="config('komunitas.iuran_default')" required />
        <button class="btn btn-primary w-full">Buat untuk semua anggota aktif</button>
        <p class="text-xs text-ink/50">Anggota yang sudah memiliki tagihan pada periode ini tidak akan dibuatkan ulang.</p>
    </form>

    <div class="lg:col-span-2">
        <form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
            <x-input name="periode" label="Periode" type="month" :value="$periode" />
            <x-select name="status" label="Status" :value="request('status')" kosong="Semua" :options="['belum_bayar' => 'Belum bayar', 'menunggu_verifikasi' => 'Menunggu verifikasi', 'lunas' => 'Lunas']" />
            <button class="btn btn-outline">Tampilkan</button>
        </form>
        <div class="mb-4 flex flex-wrap gap-2 text-sm">
            @foreach(['lunas', 'menunggu_verifikasi', 'belum_bayar'] as $s)
                <span class="flex items-center gap-2 rounded-full bg-white px-3 py-1 ring-1 ring-ink/10"><x-badge :status="$s" /> {{ $rekap[$s] ?? 0 }}</span>
            @endforeach
        </div>
        <div class="card overflow-x-auto p-0">
            <table class="tbl">
                <thead><tr><th>Anggota</th><th>Nominal</th><th>Status</th><th>Metode</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                @forelse($dues as $d)
                    <tr>
                        <td class="font-semibold">{{ $d->member->nama_lengkap }}</td>
                        <td><x-rupiah :nilai="$d->nominal" /></td>
                        <td><x-badge :status="$d->status" /></td>
                        <td>{{ $d->metode ?? '-' }}</td>
                        <td>
                            <div class="flex flex-wrap justify-end gap-2">
                                @if($d->bukti_path)<a href="{{ route('admin.dues.bukti', $d) }}" target="_blank" class="btn btn-outline btn-sm">Bukti</a>@endif
                                @if($d->status === 'menunggu_verifikasi')
                                    <form method="POST" action="{{ route('admin.dues.verifikasi', $d) }}">@csrf<button class="btn btn-primary btn-sm">Verifikasi</button></form>
                                    <form method="POST" action="{{ route('admin.dues.tolak', $d) }}">@csrf<button class="btn btn-danger btn-sm">Tolak</button></form>
                                @elseif($d->status === 'belum_bayar')
                                    <form method="POST" action="{{ route('admin.dues.tunai', $d) }}" onsubmit="return confirm('Catat pembayaran tunai?')">@csrf<button class="btn btn-primary btn-sm">Catat tunai</button></form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-ink/60">Belum ada tagihan pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $dues->links() }}</div>
    </div>
</div>
@endsection
