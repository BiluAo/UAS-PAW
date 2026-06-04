<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_les', function (Blueprint $table) {
            $table->integer('kuota')->default(25)->after('status');
            $table->integer('terisi')->default(0)->after('kuota');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_les', function (Blueprint $table) {
            $table->dropColumn(['kuota', 'terisi']);
        });
    }
};