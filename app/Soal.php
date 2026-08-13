<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    protected $table = 'soal';

    protected $fillable = [
        'ujian_id',
        'nomor_urut',
        'tipe',
        'pertanyaan',
        'gambar',
        'audio',
        'video',
        'pembahasan',
        'bobot',
    ];

    public function ujian()
    {
        return $this->belongsTo('App\Ujian', 'ujian_id');
    }

    public function pilihan()
    {
        return $this->hasMany('App\PilihanJawaban', 'soal_id')->orderBy('kode', 'asc');
    }

    public function kunciJawaban()
    {
        return $this->hasOne('App\PilihanJawaban', 'soal_id')->where('is_correct', true);
    }

    public function kunciJawabanKompleks()
    {
        return $this->hasMany('App\PilihanJawaban', 'soal_id')->where('is_correct', true);
    }
}
