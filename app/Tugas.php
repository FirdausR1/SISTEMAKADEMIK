<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = [
        'judul',
        'deskripsi',
        'file_path',
        'link',
        'due_date',
        'guru_id',
        'kelas_id',
        'mapel_id'
    ];

    public function guru()
    {
        return $this->belongsTo('App\Guru', 'guru_id');
    }

    public function kelas()
    {
        return $this->belongsTo('App\Kelas', 'kelas_id');
    }

    public function mapel()
    {
        return $this->belongsTo('App\Mapel', 'mapel_id');
    }

    public function submissions()
    {
        return $this->hasMany('App\TugasSubmission', 'tugas_id');
    }
}
