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
    Schema::create('mudhohis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('qurban_period_id')->constrained()->cascadeOnDelete();
        $table->foreignId('hewan_id')->constrained()->cascadeOnDelete();
        $table->string('nama');
        $table->string('no_wa'); // Untuk blast WA
        $table->text('alamat')->nullable();
        $table->string('qr_code')->nullable(); // Untuk generate ID Card/Sertifikat
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mudhohis');
    }
};
