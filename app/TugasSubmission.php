<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TugasSubmission extends Model
{
    protected $table = 'tugas_submission';

    protected $fillable = [
        'tugas_id',
        'siswa_id',
        'file_path',
        'catatan_siswa',
        'nilai',
        'catatan_guru'
    ];

    public function tugas()
    {
        return $this->belongsTo('App\Tugas', 'tugas_id');
    }

    public function siswa()
    {
        return $this->belongsTo('App\Siswa', 'siswa_id');
    }
}
