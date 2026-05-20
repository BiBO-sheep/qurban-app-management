<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('qurban_periods', function (Blueprint $table) {
            // Tambah kolom biaya administrasi dengan default 0
            $table->decimal('biaya_administrasi', 15, 2)->default(0)->after('biaya_sapi');
        ]);
    }

    public function down(): void
    {
        Schema::table('qurban_periods', function (Blueprint $table) {
            $table->dropColumn('biaya_administrasi');
        ]);
    }
};
