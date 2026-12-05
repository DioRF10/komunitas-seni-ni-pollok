<?php

namespace Database\Seeders;

use App\Models\Documentation;
use Illuminate\Database\Seeder;

class DummyDocumentationsSeeder extends Seeder
{
    public function run(): void
    {
        $documentations = [
            'Latihan Tari Rutin',
            'Persiapan Sebelum Pentas',
            'Penampilan Tari Pendet',
            'Pementasan Tari Legong',
            'Latihan Tabuh dan Gamelan',
            'Kebersamaan di Balik Panggung',
            'Pentas Seni Komunitas',
            'Workshop Seni untuk Pemula',
            'Penampilan Tari Baris',
            'Persiapan Kostum Penari',
            'Festival Budaya Desa',
            'Penampilan Tari Rejang',
            'Latihan Tari Bersama Anak-anak',
            'Pentas Musik Tradisional Bali',
            'Momen Penutupan Acara',
        ];

        foreach ($documentations as $title) {
            Documentation::firstOrCreate(
                ['judul' => $title],
                [
                    'tipe' => 'foto',
                    'file_path' => null,
                    'file_paths' => null,
                    'video_url' => null,
                    'publik' => false,
                ],
            );
        }
    }
}
