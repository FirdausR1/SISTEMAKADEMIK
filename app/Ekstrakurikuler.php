<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    protected $fillable = [
        'nama_ekskul',
        'guru_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'tempat',
        'deskripsi',
        'foto'
    ];

    public function pembina()
    {
        return $this->belongsTo('App\Guru', 'guru_id');
    }

    public function siswaEkskul()
    {
        return $this->hasMany('App\SiswaEkskul');
    }
}
