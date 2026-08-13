<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Konseling extends Model
{
    protected $fillable = [
        'siswa_id',
        'tanggal',
        'topik',
        'hasil_konseling',
        'guru_bk_id'
    ];

    public function siswa()
    {
        return $this->belongsTo('App\Siswa', 'siswa_id');
    }

    public function guru()
    {
        return $this->belongsTo('App\Guru', 'guru_bk_id');
    }
}
