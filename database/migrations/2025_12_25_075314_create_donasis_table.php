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
        Schema::create('donasis', function (Blueprint $table) {
            $table->bigIncrements('id_donasi');
            $table->foreignId('kampanye_id')->constrained('kampanyes', 'kampanye_id')->cascadeOnDelete();
            $table->unsignedBigInteger('donatur_id');
            $table->foreign('donatur_id')->references('donatur_id')->on('donaturs')->onDelete('cascade');
            $table->timestamp('tanggal_donasi');
            $table->decimal('jumlah', 12, 5);
            $table->char('pesan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donasis');
    }
};
