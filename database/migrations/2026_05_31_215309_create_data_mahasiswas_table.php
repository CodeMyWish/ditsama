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
        Schema::create('data_mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->datetime('date');
            $table->string('no_registrasi');
            $table->string('nim');
            $table->string('name');
            $table->enum('fakultas', ['FMIPA', 'SITH', 'SF', 'FITB', 'SBM', 'FTTM', 'FTI','STEI','FTMD','FTSL', 'FSRD','SAPPK']);
            $table->enum('jalur_penerimaan', ['SNBP', 'SNBT']);
            $table->enum('program_kelas', ['Reguler', 'Internasional_Class']);
            $table->string('nomor_telepon');
            $table->enum('size', ['S', 'M', 'L', 'XL', 'XXL', 'XXXL']);
            $table->enum('jenis_Kelamin', ['Laki-laki', 'Perempuan']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_mahasiswas');
    }
};
