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
        Schema::create('laporan_donasis', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_laporan', ['bulanan', 'tahunan']);
            $table->string('periode'); // contoh: 2025-12 atau 2025
            $table->decimal('total_donasi', 15, 2);
            $table->decimal('total_dana', 15, 2);
            $table->timestamp('dibuat_pada');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_donasis');
    }
};
