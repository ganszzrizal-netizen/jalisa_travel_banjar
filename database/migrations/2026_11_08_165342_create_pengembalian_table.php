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
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penyewaan_id')->unique()->constrained('penyewaan')->cascadeOnDelete();
            $table->date('tanggal_kembali_aktual');
            $table->unsignedInteger('hari_terlambat')->default(0);
            $table->decimal('denda', 12, 2)->default(0);
            $table->decimal('total_bayar', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
