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
        Schema::create('kampanyes', function (Blueprint $table) {
            $table->bigIncrements('kampanye_id');
            $table->foreignId('pengguna_id')->constrained('users');
            $table->foreignId('kategori_id')->constrained('kategoris', 'kategori_id')->cascadeOnDelete();
            $table->string('judul_kampanye');
            $table->text('deskripsi_kampanye');
            $table->decimal('dana_terkumpul', 12, 5)->default(0);
            $table->decimal('target_dana', 12, 5);
            $table->timestamp('tanggal_mulai')->nullable();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->string('status_kampanye');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kampanye');
    }
};
