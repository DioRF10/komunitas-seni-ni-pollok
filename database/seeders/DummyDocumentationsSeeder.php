<?php

namespace Database\Seeders;

use App\Models\Documentation;
use Illuminate\Database\Seeder;

class DummyDocumentationsSeeder extends Seeder
{
    public function run(): void
    {
        $documentations = [
            ['Latihan Tari Rutin', 'Suasana anggota berlatih gerak tari bersama di balai banjar.'],
            ['Persiapan Sebelum Pentas', 'Momen persiapan kostum, rias, dan perlengkapan sebelum tampil.'],
            ['Penampilan Tari Pendet', 'Dokumentasi penampilan Tari Pendet dalam acara budaya.'],
            ['Pementasan Tari Legong', 'Momen pementasan Tari Legong oleh anggota Ni Pollok.'],
            ['Latihan Tabuh dan Gamelan', 'Anggota berlatih memainkan gamelan untuk mengiringi pertunjukan.'],
            ['Kebersamaan di Balik Panggung', 'Potret kebersamaan anggota sebelum dan sesudah pementasan.'],
            ['Pentas Seni Komunitas', 'Dokumentasi penampilan seni komunitas di hadapan masyarakat.'],
            ['Workshop Seni untuk Pemula', 'Suasana peserta mengikuti kegiatan pengenalan seni tradisional Bali.'],
            ['Penampilan Tari Baris', 'Momen penampilan Tari Baris dalam kegiatan seni dan budaya.'],
            ['Persiapan Kostum Penari', 'Detail persiapan busana dan aksesoris untuk penampilan tari.'],
            ['Festival Budaya Desa', 'Partisipasi Ni Pollok dalam kegiatan festival budaya masyarakat.'],
            ['Penampilan Tari Rejang', 'Dokumentasi Tari Rejang dalam kegiatan adat dan budaya.'],
            ['Latihan Tari Bersama Anak-anak', 'Anggota berbagi gerak dasar tari Bali dengan generasi muda.'],
            ['Pentas Musik Tradisional Bali', 'Penampilan tabuh dan gamelan oleh anggota komunitas.'],
            ['Momen Penutupan Acara', 'Dokumentasi kebersamaan anggota setelah acara selesai.'],
        ];

        foreach ($documentations as [$title, $description]) {
            Documentation::firstOrCreate(
                ['judul' => $title],
                [
                    'deskripsi' => $description,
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
