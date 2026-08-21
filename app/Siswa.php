<?php

namespace App;

use Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Siswa extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'no_induk', 'nis', 'nisn', 'nama_siswa', 'kelas_id', 'tapel_id', 'jk', 'telp', 
        'tmp_lahir', 'tgl_lahir', 'agama', 'alamat', 'nama_ayah', 'nama_ibu', 
        'pekerjaan_ayah', 'pekerjaan_ibu', 'no_telp_ortu', 'foto', 'face_descriptor', 'ttd'
    ];

    public function kelas()
    {
        return $this->belongsTo('App\Kelas')->withDefault();
    }

    public function tapel()
    {
        return $this->belongsTo('App\Tapel')->withDefault();
    }

    public function absensi()
    {
        return $this->hasMany('App\AbsenSiswa');
    }

    public function ulangan($id)
    {
        $guru = Guru::where('id_card', Auth::user()->id_card)->first();
        $nilai = Ulangan::where('siswa_id', $id)->where('guru_id', $guru->id)->first();
        return $nilai;
    }

    public function sikap($id)
    {
        $guru = Guru::where('id_card', Auth::user()->id_card)->first();
        $nilai = Sikap::where('siswa_id', $id)->where('guru_id', $guru->id)->first();
        return $nilai;
    }

    public function nilai($id)
    {
        $guru = Guru::where('id_card', Auth::user()->id_card)->first();
        $nilai = Rapot::where('siswa_id', $id)->where('guru_id', $guru->id)->first();
        return $nilai;
    }

    protected $table = 'siswa';
}
