<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Attendance;
use App\Models\Documentation;
use App\Models\Due;
use App\Models\Event;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun pengurus (GANTI kata sandi setelah login pertama / sebelum deployment)
        User::create(['name' => 'Pengurus Ni Pollok', 'email' => 'pengurus@nipollok.test', 'password' => 'password', 'role' => 'pengurus']);

        if (! app()->environment('local')) {
            return; // data contoh hanya untuk lingkungan lokal
        }

        // Anggota contoh
        $daftar = [
            ['Ni Kadek Ayu', 'tari', 'aktif'], ['Ni Luh Sari', 'tabuh', 'aktif'],
            ['I Made Arya', 'tari', 'aktif'], ['Ni Putu Dewi', 'tembang', 'aktif'],
            ['I Komang Rai', 'tabuh', 'pending'],
        ];
        foreach ($daftar as $i => [$nama, $minat, $status]) {
            $u = User::create(['name' => $nama, 'email' => 'anggota'.($i + 1).'@nipollok.test', 'password' => 'password', 'role' => 'anggota']);
            Member::create([
                'user_id' => $u->id, 'nama_lengkap' => $nama, 'alamat' => 'Banjar Kelandis, Denpasar',
                'no_whatsapp' => '08123456'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'tanggal_lahir' => now()->subYears(18 + $i * 3)->toDateString(), 'minat_seni' => $minat, 'status' => $status,
            ]);
        }

        $aktif = Member::where('status', 'aktif')->get();
        $periode = now()->format('Y-m');

        foreach ($aktif as $i => $m) {
            $due = Due::create(['member_id' => $m->id, 'periode' => $periode, 'nominal' => 20000, 'status' => $i < 2 ? 'lunas' : 'belum_bayar',
                'metode' => $i < 2 ? 'tunai' : null, 'paid_at' => $i < 2 ? now() : null]);
            if ($i < 2) {
                Transaction::create(['tipe' => 'masuk', 'kategori' => 'iuran', 'jumlah' => 20000, 'tanggal' => today(), 'keterangan' => "Iuran $periode - {$m->nama_lengkap}", 'due_id' => $due->id]);
            }
        }
        Transaction::create(['tipe' => 'keluar', 'kategori' => 'konsumsi', 'jumlah' => 35000, 'tanggal' => today(), 'keterangan' => 'Konsumsi latihan']);

        $latihan = Activity::create(['judul' => 'Latihan Rutin Tari', 'jenis' => 'latihan', 'tanggal' => today()->subDays(3), 'waktu_mulai' => '16:00', 'lokasi' => 'Balai Banjar Kelandis', 'pengumuman' => 'Harap membawa selendang.']);
        Activity::create(['judul' => 'Latihan Persiapan Pentas', 'jenis' => 'latihan', 'tanggal' => today()->addDays(4), 'waktu_mulai' => '16:00', 'lokasi' => 'Balai Banjar Kelandis']);
        foreach ($aktif as $m) {
            Attendance::create(['activity_id' => $latihan->id, 'member_id' => $m->id, 'status' => 'hadir']);
        }

        Workshop::create(['judul' => 'Workshop Dasar Tari Bali', 'deskripsi' => 'Pengenalan gerak dasar tari Bali untuk pemula, terbuka untuk umum.', 'tanggal' => today()->addWeeks(2),
            'waktu_mulai' => '09:00', 'lokasi' => 'Balai Banjar Kelandis', 'biaya' => 50000, 'kuota' => 20, 'status' => 'dibuka']);

        $pkb = Event::create(['nama' => 'Pekan Kesenian Bali', 'tanggal' => today()->addMonths(2), 'lokasi' => 'Taman Budaya, Denpasar', 'jenis_penampilan' => 'Tari kolosal', 'status' => 'rencana']);
        $pkb->members()->sync($aktif->pluck('id'));

        Documentation::create(['judul' => 'Latihan bersama', 'tipe' => 'foto', 'video_url' => 'https://example.com', 'publik' => false]);

        $this->call(DummyDocumentationsSeeder::class);
    }
}
