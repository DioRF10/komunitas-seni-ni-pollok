<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $members = DB::table('members')->select('id', 'no_whatsapp')->orderBy('id')->get();
        $normalizedNumbers = [];

        foreach ($members as $member) {
            $digits = preg_replace('/\D+/', '', $member->no_whatsapp);
            $normalized = str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;

            if (isset($normalizedNumbers[$normalized])) {
                throw new RuntimeException('Duplicate WhatsApp numbers must be resolved before adding the unique members.no_whatsapp index.');
            }

            $normalizedNumbers[$normalized] = $member->id;
        }

        foreach ($normalizedNumbers as $number => $memberId) {
            DB::table('members')->where('id', $memberId)->update(['no_whatsapp' => $number]);
        }

        Schema::table('members', function (Blueprint $table) {
            $table->unique('no_whatsapp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropUnique(['no_whatsapp']);
        });
    }
};
