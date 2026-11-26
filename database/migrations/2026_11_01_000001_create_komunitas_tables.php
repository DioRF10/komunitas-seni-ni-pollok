<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('anggota')->after('email'); // pengurus | anggota
        });

        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('nama_lengkap');
            $table->text('alamat');
            $table->string('no_whatsapp', 20);
            $table->date('tanggal_lahir');
            $table->string('minat_seni')->nullable();
            $table->string('status', 20)->default('pending'); // pending | aktif | nonaktif
            $table->timestamps();
        });

        Schema::create('dues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->string('periode', 7); // YYYY-MM
            $table->unsignedBigInteger('nominal');
            $table->string('status', 25)->default('belum_bayar'); // belum_bayar | menunggu_verifikasi | lunas
            $table->string('metode', 15)->nullable(); // tunai | transfer
            $table->string('bukti_path')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['member_id', 'periode']);
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('jenis', 20)->default('latihan'); // latihan | kegiatan
            $table->date('tanggal');
            $table->time('waktu_mulai')->nullable();
            $table->string('lokasi');
            $table->text('deskripsi')->nullable();
            $table->text('pengumuman')->nullable();
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->string('status', 10)->default('hadir'); // hadir | izin | alpa
            $table->timestamps();
            $table->unique(['activity_id', 'member_id']);
        });

        Schema::create('workshops', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi');
            $table->date('tanggal');
            $table->time('waktu_mulai')->nullable();
            $table->string('lokasi');
            $table->unsignedBigInteger('biaya')->default(0);
            $table->unsignedInteger('kuota')->nullable();
            $table->text('pengumuman')->nullable();
            $table->string('status', 15)->default('dibuka'); // draft | dibuka | ditutup | selesai
            $table->timestamps();
        });

        Schema::create('workshop_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_id')->constrained()->cascadeOnDelete();
            $table->foreignId('member_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama');
            $table->string('email');
            $table->string('no_whatsapp', 20);
            $table->string('external_id')->unique();
            $table->string('xendit_invoice_id')->nullable();
            $table->text('payment_url')->nullable();
            $table->string('status_pembayaran', 10)->default('pending'); // pending | paid | expired
            $table->boolean('terverifikasi')->default(false);
            $table->boolean('hadir')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->date('tanggal');
            $table->string('lokasi');
            $table->string('jenis_penampilan');
            $table->text('deskripsi')->nullable();
            $table->string('status', 15)->default('rencana'); // rencana | berlangsung | selesai | batal
            $table->timestamps();
        });

        Schema::create('event_member', function (Blueprint $table) {
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->primary(['event_id', 'member_id']);
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('tipe', 10); // masuk | keluar
            $table->string('kategori', 50);
            $table->unsignedBigInteger('jumlah');
            $table->date('tanggal');
            $table->string('keterangan')->nullable();
            $table->foreignId('due_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('workshop_registration_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('documentations', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('tipe', 10)->default('foto'); // foto | video
            $table->string('file_path')->nullable();
            $table->string('video_url')->nullable();
            $table->foreignId('activity_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('workshop_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('event_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('publik')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['documentations','transactions','event_member','events','workshop_registrations','workshops','attendances','activities','dues','members'] as $t) {
            Schema::dropIfExists($t);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
