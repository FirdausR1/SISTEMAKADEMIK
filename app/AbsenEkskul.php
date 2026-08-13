<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AbsenEkskul extends Model
{
    protected $fillable = [
        'ekstrakurikuler_id',
        'siswa_id',
        'tanggal',
        'status',
        'tanda_tangan'
    ];

    public function ekstrakurikuler()
    {
        return $this->belongsTo('App\Ekstrakurikuler', 'ekstrakurikuler_id');
    }

    public function siswa()
    {
        return $this->belongsTo('App\Siswa', 'siswa_id');
    }
}
