<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->boolean('hadir_dari_anggota')->default(false)->after('dicatat_pengurus');
        });

        DB::table('attendances')
            ->where('dicatat_pengurus', false)
            ->where('izin_dari_anggota', false)
            ->update(['dicatat_pengurus' => true]);
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('hadir_dari_anggota');
        });
    }
};
