<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Pendaftaran Workshop {{ $reg->external_id }}</title>
    <style>
        @page { size: A5 portrait; margin: 15mm 14mm; }
        body { color: #202522; font: 10px DejaVu Sans, sans-serif; }
        .brand { color: #9b6846; font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase; }
        h1 { margin: 8px 0 4px; font-size: 22px; }
        .muted, .details td:first-child { color: #68706b; }
        .rule { margin: 15px 0; border-top: 1px dashed #a9aaa4; }
        table { width: 100%; border-collapse: collapse; }
        .details td { padding: 5px 0; vertical-align: top; }
        .details td:first-child { width: 38%; }
        .details td:last-child { text-align: right; font-weight: bold; }
        .total { margin-top: 14px; padding-top: 10px; border-top: 1px solid #c7c9c3; font-size: 14px; font-weight: bold; }
        .total span { float: right; }
        .status { margin-top: 12px; padding: 9px; background: #f5f1eb; font-weight: bold; text-align: center; }
        .note { margin-top: 12px; color: #68706b; font-size: 9px; line-height: 1.5; text-align: center; }
    </style>
</head>
<body>
    @php
        $workshop = $reg->workshop;
        $hargaSatuan = (int) $workshop->biaya;
        $total = $hargaSatuan * (int) $reg->jumlah_peserta;
        $gratis = $hargaSatuan <= 0;
        $paymentVerified = ! $gratis
            && $reg->status_pembayaran === 'paid'
            && $reg->paid_at !== null
            && filled($reg->xendit_invoice_id);
        $statusLabel = match (true) {
            $paymentVerified => 'PEMBAYARAN TERVERIFIKASI',
            $gratis && $reg->status_pembayaran === 'paid' => 'PENDAFTARAN GRATIS TERVERIFIKASI',
            $reg->status_pembayaran === 'expired' => 'PEMBAYARAN KEDALUWARSA',
            $reg->status_pembayaran === 'batal' => 'PENDAFTARAN DIBATALKAN',
            $reg->status_pembayaran === 'failed' => 'PEMBAYARAN GAGAL',
            $reg->status_pembayaran === 'refunded' => 'PEMBAYARAN DIREFUND',
            default => 'MENUNGGU PEMBAYARAN',
        };
    @endphp

    <div class="brand">Ni Pollok · Komunitas Seni</div>
    <h1>{{ $paymentVerified ? 'Bukti Pembayaran' : 'Bukti Pendaftaran Workshop' }}</h1>
    <div class="muted">Informasi pendaftaran workshop Ni Pollok</div>
    <div class="rule"></div>

    <table class="details">
        <tr><td>Nama peserta</td><td>{{ \Illuminate\Support\Str::title($reg->nama) }}</td></tr>
        <tr><td>Workshop</td><td>{{ $workshop->judul }}</td></tr>
        <tr><td>Tanggal pelaksanaan</td><td>{{ $workshop->tanggal->translatedFormat('d F Y') }}</td></tr>
        <tr><td>Lokasi</td><td>{{ $workshop->lokasi }}</td></tr>
        <tr><td>Jumlah peserta</td><td>{{ $reg->jumlah_peserta }} orang</td></tr>
        <tr><td>ID Pendaftaran</td><td>{{ $reg->external_id }}</td></tr>
        @if($paymentVerified)
            <tr><td>Tanggal pembayaran</td><td>{{ $reg->paid_at?->translatedFormat('d F Y, H.i') }} WITA</td></tr>
            <tr><td>Metode pembayaran</td><td>{{ $reg->payment_method ? \Illuminate\Support\Str::headline(str_replace('_', ' ', $reg->payment_method)) : 'Tidak tercatat' }}</td></tr>
            @if($reg->payment_channel)<tr><td>Kanal pembayaran</td><td>{{ $reg->payment_channel }}</td></tr>@endif
            @if($reg->xendit_invoice_id)<tr><td>ID invoice Xendit</td><td>{{ $reg->xendit_invoice_id }}</td></tr>@endif
        @endif
    </table>

    <div class="total">{{ $paymentVerified ? 'Total dibayar' : 'Total biaya' }} <span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
    <div class="status">{{ $statusLabel }}</div>
    @unless($paymentVerified || ($gratis && $reg->status_pembayaran === 'paid'))
        <p class="note">Dokumen ini merupakan bukti pendaftaran dan bukan bukti pembayaran. Pembayaran dinyatakan terverifikasi setelah konfirmasi Xendit diterima.</p>
    @endunless
</body>
</html>
