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
    Schema::create('publikasis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->restrictOnDelete();
        $table->foreignId('platform_id')->constrained()->restrictOnDelete();
        $table->foreignId('kategori_id')->constrained()->restrictOnDelete();
        $table->string('judul_konten');
        $table->date('tanggal_tayang');
        $table->string('link_publikasi', 500)->unique();
        $table->string('bukti_foto');
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('publikasis');
    }
};
