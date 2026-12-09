<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Konfirmasi Workshop Ni Pollok</title>
</head>
<body style="margin:0;background:#faf4ed;color:#38251b;font-family:Arial,sans-serif;line-height:1.6">
    <main style="max-width:600px;margin:32px auto;padding:32px;background:#fff;border-radius:16px">
        <p style="margin:0;color:#9b6846;font-size:12px;letter-spacing:1.5px;text-transform:uppercase">Komunitas Seni Ni Pollok</p>
        <h1 style="margin:12px 0;font-size:24px">
            @if($paymentVerified)
                Pembayaran terverifikasi
            @elseif($freeRegistration)
                Pendaftaran berhasil
            @else
                Pendaftaran workshop diterima
            @endif
        </h1>
        <p>Halo {{ $registration->nama }},</p>
        @if($paymentVerified)
            <p>Pembayaran Anda untuk workshop <strong>{{ $registration->workshop->judul }}</strong> sudah terkonfirmasi. PDF bukti pembayaran terlampir pada email ini.</p>
        @elseif($freeRegistration)
            <p>Pendaftaran Anda untuk workshop <strong>{{ $registration->workshop->judul }}</strong> berhasil. Workshop ini tidak dikenakan biaya. Bukti pendaftaran PDF terlampir.</p>
        @else
            <p>Pendaftaran Anda untuk workshop <strong>{{ $registration->workshop->judul }}</strong> berhasil dicatat dan menunggu pembayaran. Bukti pendaftaran PDF terlampir.</p>
        @endif

        <table style="width:100%;margin:20px 0;border-collapse:collapse">
            <tr><td style="padding:6px 0;color:#68706b">ID Pendaftaran</td><td style="padding:6px 0;text-align:right;font-weight:bold">{{ $registration->external_id }}</td></tr>
            <tr><td style="padding:6px 0;color:#68706b">Tanggal</td><td style="padding:6px 0;text-align:right">{{ $registration->workshop->tanggal->translatedFormat('d F Y') }}</td></tr>
            <tr><td style="padding:6px 0;color:#68706b">Lokasi</td><td style="padding:6px 0;text-align:right">{{ $registration->workshop->lokasi }}</td></tr>
            <tr><td style="padding:6px 0;color:#68706b">Jumlah peserta</td><td style="padding:6px 0;text-align:right">{{ $registration->jumlah_peserta }} orang</td></tr>
            <tr><td style="padding:6px 0;color:#68706b">Total</td><td style="padding:6px 0;text-align:right;font-weight:bold">Rp {{ number_format((int) $registration->workshop->biaya * (int) $registration->jumlah_peserta, 0, ',', '.') }}</td></tr>
        </table>

        @if(! $paymentVerified && ! $freeRegistration && $registration->payment_url)
            <p style="margin:24px 0"><a href="{{ $registration->payment_url }}" style="display:inline-block;padding:12px 20px;border-radius:24px;background:#3b2519;color:#fff;text-decoration:none;font-weight:bold">Lanjutkan Pembayaran</a></p>
        @endif

        <p><a href="{{ $registrationUrl }}" style="color:#7b4b2d">Lihat status pendaftaran</a></p>
        <p style="margin-top:28px">Simpan email dan PDF terlampir sebagai bukti pendaftaran Anda.</p>
        <p>Salam,<br><strong>Pengurus Komunitas Seni Ni Pollok</strong></p>
    </main>
</body>
</html>
