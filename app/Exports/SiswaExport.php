<?php

namespace App\Exports;

use App\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;

class SiswaExport implements FromCollection
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $siswa = Siswa::leftJoin('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->leftJoin('tapel', 'tapel.id', '=', 'siswa.tapel_id')
            ->select('siswa.nama_siswa', 'siswa.no_induk', 'siswa.jk', 'kelas.nama_kelas', 'tapel.tahun_pelajaran', 'tapel.semester')
            ->get();
        return $siswa;
    }
}
