<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workshops', function (Blueprint $table) {
            $table->date('tanggal_buka_pendaftaran')->nullable()->after('tanggal');
            $table->date('tanggal_tutup_pendaftaran')->nullable()->after('tanggal_buka_pendaftaran');
            $table->date('tanggal_selesai')->nullable()->after('tanggal_tutup_pendaftaran');
        });
    }

    public function down(): void
    {
        Schema::table('workshops', function (Blueprint $table) {
            $table->dropColumn(['tanggal_buka_pendaftaran', 'tanggal_tutup_pendaftaran', 'tanggal_selesai']);
        });
    }
};
