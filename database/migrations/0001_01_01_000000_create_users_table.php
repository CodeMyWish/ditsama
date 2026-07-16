<?php

use Illuminate\Database\Migrations\Migration; // Memanggil class dasar migration dari Laravel
use Illuminate\Database\Schema\Blueprint; // Memanggil class untuk mendefinisikan struktur tabel
use Illuminate\Support\Facades\Schema; // Memanggil Schema untuk membuat, mengubah, dan menghapus tabel

return new class extends Migration // Membuat migration baru dengan class anonim
{
    /**
     * Run the migrations.
     */
    public function up(): void // Fungsi ini dijalankan saat migration diterapkan
    {
        Schema::create('users', function (Blueprint $table) { // Membuat tabel users
            $table->id(); // Membuat kolom id sebagai primary key otomatis
            $table->string('name'); // Membuat kolom name untuk menyimpan nama user
            $table->string('email')->unique(); // Membuat kolom email dan tidak boleh duplikat
            $table->string('password'); // Menyimpan password user
            $table->rememberToken(); // Membuat token untuk fitur remember me saat login
            $table->timestamps(); // Membuat kolom created_at dan updated_at
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) { // Membuat tabel token reset password
            $table->string('email')->primary(); // Email dijadikan primary key
            $table->string('token'); // Menyimpan token reset password
            $table->timestamp('created_at')->nullable(); // Menyimpan waktu token dibuat, boleh kosong
        });

        Schema::create('sessions', function (Blueprint $table) { // Membuat tabel sessions untuk menyimpan sesi login
            $table->string('id')->primary(); // ID session sebagai primary key
            $table->foreignId('user_id')->nullable()->index(); // Menghubungkan session dengan user, boleh kosong, dan diberi index
            $table->string('ip_address', 45)->nullable(); // Menyimpan IP address pengguna, boleh kosong
            $table->text('user_agent')->nullable(); // Menyimpan informasi browser/perangkat pengguna, boleh kosong
            $table->longText('payload'); // Menyimpan data session dalam bentuk teks panjang
            $table->integer('last_activity')->index(); // Menyimpan waktu aktivitas terakhir dan diberi index
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void // Fungsi ini dijalankan saat rollback migration
    {
        Schema::dropIfExists('users'); // Menghapus tabel users jika ada
        Schema::dropIfExists('password_reset_tokens'); // Menghapus tabel password_reset_tokens jika ada
        Schema::dropIfExists('sessions'); // Menghapus tabel sessions jika ada
    }
};
