<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('qurban_periods', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_hijriah'); // cth: 1446 H
            $table->string('tahun_masehi'); // cth: 2025
            $table->decimal('biaya_sapi', 15, 2)->default(0); // Biaya patungan 1/7 sapi
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qurban_periods');
    }
};
