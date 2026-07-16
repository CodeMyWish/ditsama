<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataMahasiswa extends Model
{
    protected $table = 'data_mahasiswas';

    protected $fillable = [
        'no_registrasi',
        'nim',
        'name',
        'fakultas',
        'jalur_penerimaan',
        'program_kelas',
        'nomor_telepon',
        'size',
        'jenis_Kelamin',
    ];
}
