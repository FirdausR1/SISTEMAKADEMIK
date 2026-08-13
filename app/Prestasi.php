<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $table = 'prestasi';
    protected $fillable = [
        'siswa_id', 'nama_prestasi', 'tingkat', 'juara', 
        'tanggal', 'penyelenggara', 'bukti_sertifikat'
    ];

    public function siswa()
    {
        return $this->belongsTo('App\Siswa');
    }
}
