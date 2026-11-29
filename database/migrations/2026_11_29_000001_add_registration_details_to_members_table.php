<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('jenis_kelamin', 20)->nullable()->after('tanggal_lahir');
            $table->string('tempat_lahir', 100)->nullable()->after('jenis_kelamin');
            $table->text('alasan_bergabung')->nullable()->after('minat_seni');
            $table->boolean('persetujuan_aturan')->default(false)->after('alasan_bergabung');
            $table->boolean('persetujuan_data_pribadi')->default(false)->after('persetujuan_aturan');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn(['jenis_kelamin', 'tempat_lahir', 'alasan_bergabung', 'persetujuan_aturan', 'persetujuan_data_pribadi']);
        });
    }
};
