<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('hari'); // ISO weekday: 1 = Senin, 7 = Minggu
            $table->boolean('bisa')->default(false);
            $table->string('catatan', 150)->nullable();
            $table->timestamps();
            $table->unique(['member_id', 'hari']);
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->boolean('izin_dari_anggota')->default(false)->after('status');
            $table->string('alasan_izin', 500)->nullable()->after('izin_dari_anggota');
            $table->boolean('dicatat_pengurus')->default(false)->after('alasan_izin');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['izin_dari_anggota', 'alasan_izin', 'dicatat_pengurus']);
        });

        Schema::dropIfExists('training_availabilities');
    }
};
