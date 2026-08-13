<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SoalTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'Tipe Soal',
            'Pertanyaan',
            'Opsi A',
            'Opsi B',
            'Opsi C',
            'Opsi D',
            'Opsi E',
            'Kunci Jawaban',
            'Pembahasan',
            'Bobot',
        ];
    }

    public function array(): array
    {
        return [
            [
                'pilihan_ganda',
                'Siapakah presiden pertama Indonesia?',
                'Soeharto',
                'Soekarno',
                'B.J. Habibie',
                'Jokowi',
                'SBY',
                'B',
                'Soekarno adalah presiden pertama Indonesia.',
                '1',
            ],
            [
                'isian',
                'Ibukota negara Indonesia adalah ...',
                '',
                '',
                '',
                '',
                '',
                'Jakarta',
                'Ibukota Indonesia adalah Jakarta.',
                '2',
            ]
        ];
    }
}
