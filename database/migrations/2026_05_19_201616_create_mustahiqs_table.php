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
        Schema::create('mustahiqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qurban_period_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sesi_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama');
            $table->string('rt_rw'); // cth: RT 01 / RW 05
            $table->string('qr_code')->unique(); // Kupon unik
            $table->enum('status_pengambilan', ['Belum', 'Sudah'])->default('Belum');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mustahiqs');
    }
};
