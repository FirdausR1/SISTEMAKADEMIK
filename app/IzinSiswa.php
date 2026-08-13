<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class IzinSiswa extends Model
{
    protected $table = 'izin_siswa';

    protected $fillable = [
        'siswa_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'jenis_izin',
        'keterangan',
        'status',
        'approved_by',
    ];

    public function siswa()
    {
        return $this->belongsTo('App\Siswa');
    }
}
