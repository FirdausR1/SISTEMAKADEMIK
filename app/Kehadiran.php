<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    protected $fillable = ['ket', 'color'];

    protected $table = 'kehadiran';

    public function tapel()
    {
        return $this->belongsTo('App\Tapel');
    }
}
