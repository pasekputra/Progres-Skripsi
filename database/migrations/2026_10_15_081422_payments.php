<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel payments (transaksi sewa motor).
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();                                   // Primary Key, auto increment
            $table->foreignId('pelanggan_id')                    // Foreign Key -> pelanggan.id
                  ->constrained('pelanggan')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
            $table->foreignId('motor_id')                   // Foreign Key -> motor.id
                  ->constrained('motor')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->string('nama_motor', 100);              // Nama motor (disimpan untuk riwayat)
            $table->date('tanggal_mulai');                  // Tanggal mulai sewa
            $table->date('tanggal_selesai');                // Tanggal selesai sewa
            $table->integer('total_hari');                  // Jumlah hari sewa
            $table->decimal('jumlah', 12, 2);               // Total biaya
           $table->enum('status', ['pending', 'success', 'failed', 'expired', 'selesai'])
      ->default('pending');                    // Status pembayaran
            $table->string('id_xendit', 100)->nullable();   // ID invoice dari Xendit
            $table->string('invoice_url', 500)->nullable(); // Link pembayaran Xendit
            $table->string('metode_pembayaran', 50)->nullable(); // VA / E-Wallet / Kartu Kredit
        $table->timestamp('dikembalikan_pada')->nullable();  // Waktu administrator menandai motor kembali
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');   // benar: If, bukan Io
    }
};