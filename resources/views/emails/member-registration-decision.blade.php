<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informasi Pendaftaran Anggota Ni Pollok</title>
</head>
<body style="margin:0;background:#faf4ed;color:#38251b;font-family:Arial,sans-serif;line-height:1.6">
    <main style="max-width:600px;margin:32px auto;padding:32px;background:#fff;border-radius:16px">
        <h1 style="font-size:24px">Halo, {{ $member->nama_lengkap }}</h1>
        @if($accepted)
            <p>Selamat! Pendaftaran Anda sebagai anggota Komunitas Seni Ni Pollok telah diterima.</p>
            <p>Anda dapat masuk menggunakan:</p>
            <ul>
                <li>Email: <strong>{{ $member->user?->email }}</strong></li>
                <li>Kata sandi yang Anda buat saat mendaftar</li>
            </ul>
            <p>Jaga kerahasiaan kata sandi Anda. Demi keamanan, kata sandi tidak disertakan dalam email ini.</p>
        @else
            <p>Terima kasih atas minat Anda untuk bergabung dengan Komunitas Seni Ni Pollok.</p>
            <p>Mohon maaf, setelah meninjau pendaftaran Anda, pengurus belum dapat menerimanya saat ini. Silakan hubungi pengurus jika Anda membutuhkan informasi lebih lanjut.</p>
        @endif
        <p style="margin-top:32px">Salam,<br><strong>Pengurus Komunitas Seni Ni Pollok</strong></p>
    </main>
</body>
</html>
