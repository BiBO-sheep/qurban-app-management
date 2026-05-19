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
    Schema::create('rabs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('qurban_period_id')->constrained()->cascadeOnDelete();
        $table->enum('jenis', ['Pemasukan', 'Pengeluaran']);
        $table->string('keterangan');
        $table->decimal('nominal', 15, 2);
        $table->date('tanggal');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rabs');
    }
};
