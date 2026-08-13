<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PilihanJawaban extends Model
{
    protected $table = 'pilihan_jawaban';

    protected $fillable = [
        'soal_id',
        'kode',
        'teks',
        'is_correct',
    ];

    public function soal()
    {
        return $this->belongsTo('App\Soal', 'soal_id');
    }
}
