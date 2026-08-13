<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Rapot extends Model
{
    protected $fillable = ['siswa_id', 'kelas_id', 'guru_id', 'mapel_id', 'p_nilai', 'p_predikat', 'p_deskripsi', 'k_nilai', 'k_predikat', 'k_deskripsi'];

    protected $table = 'rapot';

    /**
     * Hitung Nilai Akhir dari Pengetahuan dan Keterampilan.
     */
    public static function hitungNilaiAkhir($p_nilai, $k_nilai)
    {
        if (is_numeric($p_nilai) && is_numeric($k_nilai)) {
            return round(($p_nilai + $k_nilai) / 2);
        }
        if (is_numeric($p_nilai)) {
            return $p_nilai;
        }
        if (is_numeric($k_nilai)) {
            return $k_nilai;
        }
        return null;
    }

    /**
     * Tentukan Predikat berdasarkan Nilai Akhir.
     */
    public static function hitungPredikat($nilai_akhir)
    {
        if (!is_numeric($nilai_akhir)) {
            return '-';
        }
        if ($nilai_akhir >= 90) {
            return 'A';
        } elseif ($nilai_akhir >= 85) {
            return 'A-';
        } elseif ($nilai_akhir >= 80) {
            return 'B+';
        } elseif ($nilai_akhir >= 75) {
            return 'B';
        } elseif ($nilai_akhir >= 70) {
            return 'B-';
        } elseif ($nilai_akhir >= 60) {
            return 'C';
        } else {
            return 'D';
        }
    }

    /**
     * Hasilkan Catatan Akademik otomatis berdasarkan nilai siswa.
     */
    public static function generateCatatanAkademik($siswa_id, $kelas_id)
    {
        // 1. Hitung Peringkat Kelas
        $siswaList = \App\Siswa::where('kelas_id', $kelas_id)->get();
        $jadwalList = \App\Jadwal::where('kelas_id', $kelas_id)->get();
        $mapel_ids = $jadwalList->pluck('mapel_id')->unique();
        
        $averages = [];
        foreach ($siswaList as $s) {
            $totalNA = 0;
            $count = 0;
            foreach ($mapel_ids as $mapel_id) {
                $rapor = self::where('siswa_id', $s->id)->where('mapel_id', $mapel_id)->first();
                if ($rapor) {
                    $na = self::hitungNilaiAkhir($rapor->p_nilai, $rapor->k_nilai);
                    if ($na !== null) {
                        $totalNA += $na;
                        $count++;
                    }
                }
            }
            $averages[$s->id] = $count > 0 ? ($totalNA / $count) : 0;
        }
        
        arsort($averages);
        
        $rank = 1;
        foreach ($averages as $s_id => $avg) {
            if ($s_id == $siswa_id) {
                break;
            }
            $rank++;
        }
        $totalSiswa = count($siswaList);

        // 2. Analisis Nilai Mata Pelajaran
        $low_p_subjects = [];
        $low_k_subjects = [];
        $high_subjects = [];

        foreach ($mapel_ids as $mapel_id) {
            $rapor = self::where('siswa_id', $siswa_id)->where('mapel_id', $mapel_id)->first();
            $mapel = \App\Mapel::find($mapel_id);
            if ($rapor && $mapel) {
                $p = $rapor->p_nilai;
                $k = $rapor->k_nilai;
                $na = self::hitungNilaiAkhir($p, $k);

                if (is_numeric($p) && $p < 75) {
                    $low_p_subjects[] = $mapel->nama_mapel;
                }
                if (is_numeric($k) && $k < 75) {
                    $low_k_subjects[] = $mapel->nama_mapel;
                }
                if ($na !== null && $na >= 85) {
                    $high_subjects[] = $mapel->nama_mapel;
                }
            }
        }

        // 3. Susun Teks Catatan Akademik
        $catatan = "Ananda Peringkat Nilai : {$rank} dari {$totalSiswa} siswa. ";
        
        if ($rank <= 3) {
            $catatan .= "Prestasinya sangat luar biasa, pertahankan pencapaian terbaik ini. ";
        } elseif ($rank <= 10) {
            $catatan .= "Prestasinya sangat baik, perlu dipertahankan. ";
        } else {
            $catatan .= "Prestasinya cukup baik, terus tingkatkan semangat belajar Anda. ";
        }

        $notes_p = "";
        if (!empty($low_p_subjects)) {
            $notes_p = "Perlu meningkatkan kompetensi pengetahuan pada mata pelajaran " . implode(', ', $low_p_subjects);
        }

        $notes_k = "";
        if (!empty($low_k_subjects)) {
            $notes_k = "kompetensi keterampilan pada mata pelajaran " . implode(', ', $low_k_subjects);
        }

        if ($notes_p !== "" || $notes_k !== "") {
            $catatan .= "Perlu meningkatkan ";
            if ($notes_p !== "" && $notes_k !== "") {
                $catatan .= $notes_p . ", dan " . $notes_k . ". ";
            } else {
                $catatan .= $notes_p . $notes_k . ". ";
            }
        }

        if (!empty($high_subjects)) {
            $catatan .= "Ananda berhasil menguasai beberapa mata pelajaran dengan sangat baik diantaranya " . implode(', ', $high_subjects) . ".";
        } else {
            $catatan .= "Terus belajar dengan giat untuk memaksimalkan seluruh kompetensi mata pelajaran.";
        }

        return $catatan;
    }

    public function tapel()
    {
        return $this->belongsTo('App\Tapel');
    }
}
