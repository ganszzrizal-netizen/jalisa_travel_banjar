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
        Schema::create('mobil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_mobil_id')->constrained('jenis_mobil')->cascadeOnDelete();
            $table->string('plat_nomor')->unique();
            $table->string('merk');
            $table->string('model');
            $table->year('tahun');
            $table->decimal('tarif_per_hari', 12, 2);
            $table->enum('status', ['tersedia', 'disewa'])->default('tersedia');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobil');
    }
};
