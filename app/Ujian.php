<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Ujian extends Model
{
    protected $table = 'ujian';

    protected $fillable = [
        'judul',
        'mapel_id',
        'kelas_id',
        'guru_id',
        'tipe',
        'acak_soal',
        'acak_opsi',
        'tampil_nilai',
        'durasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'instruksi',
        'status',
    ];

    public function mapel()
    {
        return $this->belongsTo('App\Mapel', 'mapel_id')->withDefault();
    }

    public function kelas()
    {
        return $this->belongsTo('App\Kelas', 'kelas_id')->withDefault();
    }

    public function guru()
    {
        return $this->belongsTo('App\Guru', 'guru_id')->withDefault();
    }

    public function soal()
    {
        return $this->hasMany('App\Soal', 'ujian_id')->orderBy('nomor_urut', 'asc');
    }

    public function sesi()
    {
        return $this->hasMany('App\SesiUjian', 'ujian_id');
    }
}
