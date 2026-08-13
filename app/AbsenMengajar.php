<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AbsenMengajar extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'jadwal_id', 'guru_id', 'tanggal', 'jam_masuk', 'jam_keluar', 'materi', 'tanda_tangan', 'tapel_id'
    ];

    public function jadwal()
    {
        return $this->belongsTo('App\Jadwal');
    }

    public function guru()
    {
        return $this->belongsTo('App\Guru');
    }

    public function tapel()
    {
        return $this->belongsTo('App\Tapel');
    }
}
