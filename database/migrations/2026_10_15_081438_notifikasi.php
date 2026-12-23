<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel notifikasi.
     */
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->uuid('id')->primary();                  // Primary Key, UUID
            $table->string('tipe', 255);                    // Jenis notifikasi (mis. sewa_h1)
            $table->morphs('notifiable');                   // Penerima: User atau Administrator
            $table->text('data');                           // Isi notifikasi (JSON)
            $table->string('kunci', 100)->nullable()->index(); // Pencegah notifikasi duplikat
            $table->timestamp('dibaca_pada')->nullable();   // Waktu notifikasi dibaca
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};