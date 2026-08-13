<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class JawabanSiswa extends Model
{
    protected $table = 'jawaban_siswa';

    protected $fillable = [
        'sesi_ujian_id',
        'soal_id',
        'pilihan_jawaban_id',
        'jawaban_teks',
        'file_jawaban',
        'nilai',
    ];

    public function sesi()
    {
        return $this->belongsTo('App\SesiUjian', 'sesi_ujian_id');
    }

    public function soal()
    {
        return $this->belongsTo('App\Soal', 'soal_id');
    }

    public function pilihan()
    {
        return $this->belongsTo('App\PilihanJawaban', 'pilihan_jawaban_id');
    }
}
