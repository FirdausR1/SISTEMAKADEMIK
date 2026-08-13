<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AbsenSiswa extends Model
{
    protected $table = 'absensi_siswa';

    protected $fillable = ['siswa_id', 'tapel_id', 'tanggal', 'kehadiran_id', 'scanned_by', 'jam_masuk', 'jam_pulang', 'status_masuk', 'status_pulang'];

    public function siswa()
    {
        return $this->belongsTo('App\Siswa');
    }

    public function tapel()
    {
        return $this->belongsTo('App\Tapel');
    }

    public function kehadiran()
    {
        return $this->belongsTo('App\Kehadiran');
    }
}