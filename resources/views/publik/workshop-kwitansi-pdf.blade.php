<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kwitansi {{ $reg->external_id }}</title>
    <style>
        @page { size: A5 portrait; margin: 18mm 15mm; }
        body { color: #202522; font: 12px DejaVu Sans, sans-serif; }
        .brand { color: #9b6846; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; }
        h1 { margin: 8px 0 4px; font-size: 23px; }
        .muted { color: #68706b; }
        .rule { margin: 18px 0; border-top: 1px dashed #a9aaa4; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 7px 0; vertical-align: top; }
        td:first-child { width: 42%; color: #68706b; }
        td:last-child { text-align: right; font-weight: bold; }
        .total { margin-top: 20px; padding-top: 14px; border-top: 1px solid #d7d7d1; font-size: 16px; font-weight: bold; }
        .paid { margin-top: 10px; color: #16804a; font-size: 11px; font-weight: bold; text-align: right; }
        footer { margin-top: 38px; color: #68706b; font-size: 10px; text-align: center; }
    </style>
</head>
<body>
    @php($workshop = $reg->workshop)
    <div class="brand">Ni Pollok · Komunitas Seni</div>
    <h1>Kwitansi Pembayaran</h1>
    <div class="muted">Bukti pembayaran pendaftaran workshop</div>
    <div class="rule"></div>

    <table>
        <tr><td>Nomor kwitansi</td><td>{{ $reg->external_id }}</td></tr>
        <tr><td>Workshop</td><td>{{ $workshop->judul }}</td></tr>
        <tr><td>Nama peserta</td><td>{{ $reg->nama }}</td></tr>
        <tr><td>Jumlah peserta</td><td>{{ $reg->jumlah_peserta }} orang</td></tr>
        <tr><td>Tanggal pembayaran</td><td>{{ $reg->paid_at?->translatedFormat('d F Y, H.i') }} WITA</td></tr>
    </table>

    <div class="total">Total dibayar <span style="float:right">Rp {{ number_format($workshop->biaya * $reg->jumlah_peserta, 0, ',', '.') }}</span></div>
    <div class="paid">STATUS PEMBAYARAN: LUNAS</div>
    <footer>Simpan dokumen ini sebagai bukti pembayaran.</footer>
</body>
</html>
