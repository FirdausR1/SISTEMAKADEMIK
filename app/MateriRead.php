<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MateriRead extends Model
{
    protected $table = 'materi_read';
    protected $fillable = ['materi_id', 'siswa_id', 'read_at'];

    public function materi()
    {
        return $this->belongsTo('App\Materi');
    }

    public function siswa()
    {
        return $this->belongsTo('App\Siswa');
    }
}
