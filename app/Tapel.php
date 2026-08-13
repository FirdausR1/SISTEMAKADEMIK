<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tapel extends Model
{
    use SoftDeletes;

    protected $table = 'tapel';
    protected $fillable = ['tahun_pelajaran', 'semester', 'status'];

    public static function aktif()
    {
        return self::where('status', 1)->first();
    }

    public function jadwal()
    {
        return $this->hasMany('App\Jadwal');
    }

    public function ulangan()
    {
        return $this->hasMany('App\Ulangan');
    }

    public function sikap()
    {
        return $this->hasMany('App\Sikap');
    }

    public function rapot()
    {
        return $this->hasMany('App\Rapot');
    }

    public function kehadiran()
    {
        return $this->hasMany('App\Kehadiran');
    }

    public function absen()
    {
        return $this->hasMany('App\Absen');
    }
}

