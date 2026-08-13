<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SesiUjian extends Model
{
    protected $table = 'sesi_ujian';

    protected $fillable = [
        'ujian_id',
        'siswa_id',
        'waktu_mulai',
        'waktu_selesai',
        'status',
        'jumlah_pelanggaran',
        'is_terkunci',
        'soal_terakhir',
        'total_nilai',
    ];

    public function ujian()
    {
        return $this->belongsTo('App\Ujian', 'ujian_id');
    }

    public function siswa()
    {
        return $this->belongsTo('App\Siswa', 'siswa_id')->withDefault();
    }

    public function jawaban()
    {
        return $this->hasMany('App\JawabanSiswa', 'sesi_ujian_id');
    }
}
