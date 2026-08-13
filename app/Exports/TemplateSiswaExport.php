<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TemplateSiswaExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    public function array(): array
    {
        return [
            ['Ahmad Fauzi', '1001', 'L', 'X RPL 1', 'ahmad@siswa.com'],
            ['Siti Aminah', '1002', 'P', 'X RPL 1', 'siti@siswa.com']
        ];
    }

    public function headings(): array
    {
        return [
            'Nama Siswa',
            'No Induk / NIS',
            'Jenis Kelamin (L/P)',
            'Nama Kelas',
            'Email (Opsional)'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
