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
    Schema::create('hewans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('qurban_period_id')->constrained()->cascadeOnDelete();
        $table->enum('jenis', ['Sapi', 'Kambing']);
        $table->string('nomor_urut'); // cth: Sapi-01
        // Status sapi berubah -> trigger notif WA ke Mudhohi
        $table->enum('status', ['Menunggu', 'Disembelih', 'Dikuliti', 'Selesai'])->default('Menunggu');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hewans');
    }
};
