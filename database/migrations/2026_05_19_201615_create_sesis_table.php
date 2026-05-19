<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('sesis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qurban_period_id')->constrained()->cascadeOnDelete();
            $table->string('nama_sesi'); // cth: Sesi 1 (08.00 - 09.00)
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->integer('kuota')->default(50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sesis');
    }
};
