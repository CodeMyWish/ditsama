<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengAlmamater extends Model
{
    protected $table = 'peng_almamaters';

    protected $fillable = [
        'date',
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
