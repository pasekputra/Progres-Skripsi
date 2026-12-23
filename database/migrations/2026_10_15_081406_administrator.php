
2026 10 15 000001 buat tabel administrator · PHP
<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    /**
     * Membuat tabel administrator.
     */
    public function up(): void
    {
        Schema::create('administrator', function (Blueprint $table) {
            $table->id();                                   // Primary Key, auto increment
            $table->string('username', 100)->nullable(false)->unique("username_unique");                // Nama administrator
            $table->string('password', 255);                // Ter-hash
            $table->string('token', 100)->nullable()->unique("token_unique");                        // Token sesi login (VARCHAR 100)
            $table->timestamps();                           // created_at & updated_at
        });
    }
 
    /**
     * Menghapus tabel administrator.
     */
    public function down(): void
    {
        Schema::dropIfExists('administrator');
    }
};
 
