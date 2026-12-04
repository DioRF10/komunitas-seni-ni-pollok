<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DummyEventsSeeder extends Seeder
{
    public function run(): void
    {
        $members = Member::query()->get()->keyBy(fn (Member $member) => mb_strtolower($member->nama_lengkap));
        $memberAliases = [
            'asep bastian' => 'asep bastian',
            'dias sagita' => 'dias sagita maharani',
            'maharani' => 'dias sagita maharani',
            'reza kurniawan' => 'reza kurniawan',
        ];

        $events = [
            ['Pementasan Tari Legong', '2026-12-10', 'Gedung Ksirarnawa, Taman Budaya Bali', 'Tari Tradisional', 'Pementasan Tari Legong untuk memperkenalkan keindahan gerak dan nilai budaya Bali.', 'rencana', ['Asep Bastian', 'Dias Sagita', 'Maharani', 'Reza Kurniawan']],
            ['Pagelaran Seni Tabuh Bali', '2026-12-12', 'Wantilan Desa Sumerta Kauh', 'Tabuh / Gamelan', 'Pertunjukan musik tradisional Bali dengan iringan gamelan.', 'rencana', ['Asep Bastian', 'Dias Sagita', 'Reza Kurniawan']],
            ['Festival Tari Pendet', '2026-12-15', 'Lapangan Puputan Badung', 'Tari Tradisional', 'Penampilan Tari Pendet sebagai tari penyambutan khas Bali.', 'rencana', ['Dias Sagita', 'Maharani', 'Reza Kurniawan']],
            ['Pentas Seni Akhir Tahun', '2026-12-18', 'Balai Banjar Kelandis', 'Pagelaran Seni', 'Pementasan berbagai kesenian tradisional oleh anggota komunitas.', 'rencana', ['Asep Bastian', 'Dias Sagita', 'Maharani', 'Reza Kurniawan']],
            ['Pekan Kesenian Bali', '2026-12-20', 'Taman Budaya Bali, Denpasar', 'Festival Budaya', 'Partisipasi komunitas dalam kegiatan pelestarian seni dan budaya Bali.', 'rencana', ['Asep Bastian', 'Dias Sagita', 'Maharani', 'Reza Kurniawan']],
            ['Pementasan Tari Baris', '2026-11-05', 'Wantilan Desa Sumerta Kauh', 'Tari Tradisional', 'Penampilan Tari Baris yang menggambarkan keberanian dan ketegasan.', 'selesai', ['Asep Bastian', 'Maharani', 'Reza Kurniawan']],
            ['Workshop dan Pentas Gamelan', '2026-11-08', 'Balai Banjar Kelandis', 'Workshop Seni', 'Kegiatan pengenalan gamelan Bali yang dilanjutkan dengan pertunjukan.', 'selesai', ['Asep Bastian', 'Dias Sagita', 'Reza Kurniawan']],
            ['Festival Budaya Desa', '2026-11-12', 'Lapangan Desa Sumerta Kauh', 'Festival Budaya', 'Partisipasi dalam festival budaya melalui penampilan tari tradisional.', 'selesai', ['Dias Sagita', 'Maharani', 'Reza Kurniawan']],
            ['Pementasan Tari Sekar Jagat', '2026-11-15', 'Gedung Ksirarnawa, Denpasar', 'Tari Tradisional', 'Penampilan tari penyambutan dengan gerakan yang dinamis dan anggun.', 'selesai', ['Asep Bastian', 'Dias Sagita', 'Maharani']],
            ['Pagelaran Seni Banjar', '2026-11-18', 'Banjar Kelandis, Denpasar', 'Pagelaran Seni', 'Pagelaran seni untuk mempererat hubungan komunitas dengan masyarakat.', 'selesai', ['Asep Bastian', 'Dias Sagita', 'Maharani', 'Reza Kurniawan']],
            ['Pentas Tari Kreasi Bali', '2026-11-20', 'Lapangan Puputan Badung', 'Tari Kreasi', 'Penampilan tari kreasi yang menggabungkan unsur tradisional dan inovasi gerak.', 'berlangsung', ['Dias Sagita', 'Maharani', 'Reza Kurniawan']],
            ['Pementasan Tari Condong', '2026-11-22', 'Taman Budaya Bali', 'Tari Tradisional', 'Pementasan Tari Condong sebagai bagian dari repertoar tari klasik Bali.', 'berlangsung', ['Asep Bastian', 'Maharani', 'Reza Kurniawan']],
            ['Lomba Tabuh Tradisional', '2026-11-24', 'Wantilan Desa Sumerta Kauh', 'Tabuh / Gamelan', 'Partisipasi dalam kegiatan lomba tabuh tradisional Bali.', 'berlangsung', ['Asep Bastian', 'Dias Sagita', 'Reza Kurniawan']],
            ['Pentas Seni Hari Pahlawan', '2026-11-10', 'Lapangan Desa Sumerta Kauh', 'Pagelaran Seni', 'Penampilan seni budaya dalam rangka memperingati Hari Pahlawan.', 'selesai', ['Asep Bastian', 'Dias Sagita', 'Maharani']],
            ['Pementasan Tari Rejang', '2026-10-20', 'Pura Desa Sumerta Kauh', 'Tari Tradisional', 'Penampilan Tari Rejang dalam kegiatan seni dan budaya masyarakat.', 'selesai', ['Dias Sagita', 'Maharani', 'Reza Kurniawan']],
            ['Festival Gamelan Nusantara', '2026-12-22', 'Taman Budaya Bali', 'Tabuh / Gamelan', 'Rencana pertunjukan gamelan dalam festival seni yang dibatalkan karena perubahan agenda penyelenggara.', 'batal', ['Asep Bastian', 'Dias Sagita', 'Reza Kurniawan']],
            ['Pagelaran Tari Bali', '2026-12-24', 'Gedung Dharma Negara Alaya, Denpasar', 'Tari Tradisional', 'Pertunjukan berbagai tarian Bali untuk memperkenalkan kekayaan seni daerah.', 'rencana', ['Asep Bastian', 'Dias Sagita', 'Maharani', 'Reza Kurniawan']],
            ['Pentas Seni Menyambut Tahun Baru', '2026-12-28', 'Lapangan Desa Sumerta Kauh', 'Pagelaran Seni', 'Kegiatan pertunjukan seni sebagai bagian dari perayaan akhir tahun.', 'rencana', ['Asep Bastian', 'Maharani', 'Reza Kurniawan']],
            ['Pementasan Tari Margapati', '2026-10-25', 'Balai Banjar Kelandis', 'Tari Tradisional', 'Pementasan Tari Margapati yang menampilkan karakter gerak tari tradisional Bali.', 'selesai', ['Asep Bastian', 'Dias Sagita', 'Maharani']],
            ['Festival Kreativitas Seni Pemuda', '2026-12-30', 'Lapangan Puputan Badung', 'Festival Budaya', 'Rencana penampilan kreativitas seni pemuda yang dibatalkan karena penyesuaian jadwal kegiatan.', 'batal', ['Asep Bastian', 'Dias Sagita', 'Maharani', 'Reza Kurniawan']],
        ];

        DB::transaction(function () use ($events, $members, $memberAliases): void {
            foreach ($events as [$nama, $tanggal, $lokasi, $jenis, $deskripsi, $status, $memberNames]) {
                $memberIds = collect($memberNames)->map(function (string $name) use ($members, $memberAliases): int {
                    $key = mb_strtolower($name);
                    $canonical = $memberAliases[$key] ?? $key;
                    $member = $members->get($canonical);

                    if (! $member) {
                        throw new RuntimeException("Anggota dummy tidak ditemukan: {$name}");
                    }

                    return $member->id;
                })->unique()->values();

                $event = Event::updateOrCreate(['nama' => $nama], [
                    'tanggal' => $tanggal,
                    'lokasi' => $lokasi,
                    'jenis_penampilan' => $jenis,
                    'deskripsi' => $deskripsi,
                    'status' => $status,
                ]);

                $event->members()->sync($memberIds);
            }
        });
    }
}
