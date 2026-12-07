<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workshop_registrations', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('xendit_invoice_id');
            $table->string('payment_channel')->nullable()->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('workshop_registrations', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_channel']);
        });
    }
};
