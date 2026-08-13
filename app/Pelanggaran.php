<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    protected $fillable = [
        'siswa_id',
        'tanggal',
        'jenis_pelanggaran',
        'kategori',
        'poin',
        'tindak_lanjut',
        'status_penyelesaian',
        'dilaporkan_oleh'
    ];

    public function siswa()
    {
        return $this->belongsTo('App\Siswa', 'siswa_id');
    }

    public function guru()
    {
        return $this->belongsTo('App\Guru', 'dilaporkan_oleh');
    }
}
