<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rpp extends Model
{
    use SoftDeletes;

    protected $table = 'rpps';

    protected $fillable = [
        'guru_id',
        'mapel_id',
        'kelas_id',
        'tapel_id',
        'jenjang',
        'kelas',
        'fase',
        'semester',
        'judul',
        'topik',
        'alokasi_waktu',
        'model_pembelajaran',
        'tipe',
        'konten',
        'file_path',
        'file_name',
        'status',
    ];

    public function guru()
    {
        return $this->belongsTo('App\Guru', 'guru_id')->withDefault();
    }

    public function mapel()
    {
        return $this->belongsTo('App\Mapel', 'mapel_id')->withDefault();
    }

    public function kelas_relasi()
    {
        return $this->belongsTo('App\Kelas', 'kelas_id')->withDefault();
    }

    public function tapel()
    {
        return $this->belongsTo('App\Tapel', 'tapel_id')->withDefault();
    }
}
