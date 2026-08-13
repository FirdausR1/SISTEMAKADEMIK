<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $table = 'sekolah';

    protected $fillable = [
        'nama_sekolah',
        'logo',
        'kepala_sekolah',
        'npsn',
        'alamat',
        'batas_jam_masuk',
        'batas_jam_pulang',
        'background_login',
        'ttd',
        'tipe_ttd_rapor',
    ];
}
