<?php

namespace App\Imports;

use App\Soal;
use App\PilihanJawaban;
use App\Ujian;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class SoalImport implements ToCollection, WithStartRow
{
    protected $ujian;

    public function __construct(Ujian $ujian)
    {
        $this->ujian = $ujian;
    }

    /**
     * @return int
     */
    public function startRow(): int
    {
        return 2; // Skip header row
    }

    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        $lastNo = Soal::where('ujian_id', $this->ujian->id)->max('nomor_urut') ?? 0;

        foreach ($rows as $row) {
            // Skip empty rows (minimum requires Tipe Soal and Pertanyaan)
            if (!isset($row[0]) || empty(trim($row[0])) || !isset($row[1]) || empty(trim($row[1]))) {
                continue;
            }

            $tipe = trim($row[0]);
            $pertanyaan = trim($row[1]);
            $opsi = [
                'A' => isset($row[2]) ? trim($row[2]) : '',
                'B' => isset($row[3]) ? trim($row[3]) : '',
                'C' => isset($row[4]) ? trim($row[4]) : '',
                'D' => isset($row[5]) ? trim($row[5]) : '',
                'E' => isset($row[6]) ? trim($row[6]) : '',
            ];
            $kunci = isset($row[7]) ? strtoupper(trim($row[7])) : '';
            $pembahasan = isset($row[8]) ? trim($row[8]) : '';
            $bobot = isset($row[9]) && is_numeric(trim($row[9])) ? floatval(trim($row[9])) : 1;

            $lastNo++;

            $soal = Soal::create([
                'ujian_id' => $this->ujian->id,
                'nomor_urut' => $lastNo,
                'tipe' => $tipe,
                'pertanyaan' => '<p>' . $pertanyaan . '</p>',
                'pembahasan' => $pembahasan,
                'bobot' => $bobot,
            ]);

            if (in_array($tipe, ['pilihan_ganda', 'pg_kompleks'])) {
                foreach ($opsi as $kode => $teks) {
                    if (!empty($teks)) {
                        $isCorrect = ($kode === $kunci);
                        
                        PilihanJawaban::create([
                            'soal_id' => $soal->id,
                            'kode' => $kode,
                            'teks' => $teks,
                            'is_correct' => $isCorrect,
                        ]);
                    }
                }
            } else if ($tipe == 'benar_salah') {
                // If it's True/False, we still treat it like PG but options are A: True, B: False
                $kunciBool = (strtoupper($kunci) == 'BENAR' || $kunci == 'A' || $kunci == '1') ? 'A' : 'B';
                PilihanJawaban::create([
                    'soal_id' => $soal->id,
                    'kode' => 'A',
                    'teks' => 'BENAR (True)',
                    'is_correct' => ($kunciBool == 'A'),
                ]);
                PilihanJawaban::create([
                    'soal_id' => $soal->id,
                    'kode' => 'B',
                    'teks' => 'SALAH (False)',
                    'is_correct' => ($kunciBool == 'B'),
                ]);
            }
        }
    }
}
