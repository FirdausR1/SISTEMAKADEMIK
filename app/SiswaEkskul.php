<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SiswaEkskul extends Model
{
    protected $fillable = ['siswa_id', 'ekstrakurikuler_id', 'tapel_id', 'predikat', 'keterangan'];

    public function siswa()
    {
        return $this->belongsTo('App\Siswa');
    }

    public function ekstrakurikuler()
    {
        return $this->belongsTo('App\Ekstrakurikuler');
    }

    public function tapel()
    {
        return $this->belongsTo('App\Tapel');
    }
}
