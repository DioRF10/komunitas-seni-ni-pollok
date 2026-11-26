<?php

return [
    'nama' => 'Komunitas Seni Ni Pollok',
    'alamat' => 'Lingkungan Banjar Kelandis, Desa Sumerta Kauh, Kecamatan Denpasar Timur, Kota Denpasar, Bali',
    'whatsapp' => env('KOMUNITAS_WHATSAPP'),   // contoh: 6281234567890
    'instagram' => env('KOMUNITAS_INSTAGRAM'), // contoh: nipollok
    'youtube' => env('KOMUNITAS_YOUTUBE'),     // tautan lengkap kanal YouTube
    'email' => env('KOMUNITAS_EMAIL'),
    'iuran_default' => (int) env('IURAN_DEFAULT', 20000),
];