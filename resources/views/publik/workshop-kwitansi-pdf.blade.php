<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Pembayaran {{ $reg->external_id }}</title>
    <style>
        @page { size: A5 portrait; margin: 15mm 14mm; }
        body { color: #202522; font: 10px DejaVu Sans, sans-serif; }
        .brand { color: #9b6846; font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase; }
        h1 { margin: 8px 0 4px; font-size: 22px; }
        .muted, .label { color: #68706b; }
        .rule { margin: 15px 0; border-top: 1px dashed #a9aaa4; }
        table { width: 100%; border-collapse: collapse; }
        .details td { padding: 5px 0; vertical-align: top; }
        .details td:first-child { width: 38%; color: #68706b; }
        .details td:last-child { text-align: right; font-weight: bold; }
        .items { margin-top: 15px; }
        .items th, .items td { padding: 8px 6px; border-bottom: 1px solid #e1e2dd; text-align: left; }
        .items th { background: #f5f1eb; color: #68706b; font-size: 9px; }
        .items td:last-child, .items th:last-child { text-align: right; }
        .total { margin-top: 14px; padding-top: 10px; border-top: 1px solid #c7c9c3; font-size: 14px; font-weight: bold; }
        .total span { float: right; }
        .paid { margin-top: 8px; color: #16804a; font-size: 10px; font-weight: bold; text-align: right; }
    </style>
</head>
<body>
    @php
        $workshop = $reg->workshop;
        $hargaSatuan = (int) $workshop->biaya;
        $totalBayar = $hargaSatuan * $reg->jumlah_peserta;
    @endphp

    <div class="brand">Ni Pollok · Komunitas Seni</div>
    <h1>Bukti Pembayaran</h1>
    <div class="muted">Pendaftaran workshop Ni Pollok</div>
    <div class="rule"></div>

    <table class="details">
        <tr><td>Diterima oleh</td><td>Komunitas Seni Ni Pollok</td></tr>
        <tr><td>Nama peserta</td><td>{{ \Illuminate\Support\Str::title($reg->nama) }}</td></tr>
        <tr><td>Workshop</td><td>{{ $workshop->judul }}</td></tr>
        <tr><td>Tanggal pelaksanaan</td><td>{{ $workshop->tanggal->translatedFormat('d F Y') }}</td></tr>
        <tr><td>Lokasi</td><td>{{ $workshop->lokasi }}</td></tr>
        <tr><td>Tanggal pembayaran</td><td>{{ $reg->paid_at?->translatedFormat('d F Y, H.i') }} WITA</td></tr>
        <tr><td>Metode pembayaran</td><td>{{ $reg->payment_method ? \Illuminate\Support\Str::headline(str_replace('_', ' ', $reg->payment_method)) : 'Tidak tercatat' }}</td></tr>
        @if($reg->payment_channel)<tr><td>Kanal pembayaran</td><td>{{ $reg->payment_channel }}</td></tr>@endif
        <tr><td>ID Pendaftaran</td><td>{{ $reg->external_id }}</td></tr>
        @if($reg->xendit_invoice_id)<tr><td>ID invoice Xendit</td><td>{{ $reg->xendit_invoice_id }}</td></tr>@endif
    </table>

    <table class="items">
        <thead><tr><th>Rincian</th><th>Perhitungan</th><th>Jumlah</th></tr></thead>
        <tbody>
            <tr>
                <td>Biaya workshop</td>
                <td>Rp {{ number_format($hargaSatuan, 0, ',', '.') }} × {{ $reg->jumlah_peserta }} peserta</td>
                <td>Rp {{ number_format($totalBayar, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total">Total dibayar <span>Rp {{ number_format($totalBayar, 0, ',', '.') }}</span></div>
    <div class="paid">STATUS PEMBAYARAN: LUNAS</div>
</body>
</html>
