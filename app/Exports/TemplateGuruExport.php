<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TemplateGuruExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    public function array(): array
    {
        return [
            ['Budi Santoso, S.Pd', '198501012010011001', 'L', 'Matematika', 'budi@guru.com'],
            ['Dewi Lestari, M.Pd', '199002022015022002', 'P', 'Bahasa Inggris', 'dewi@guru.com']
        ];
    }

    public function headings(): array
    {
        return [
            'Nama Guru',
            'NIP',
            'Jenis Kelamin (L/P)',
            'Nama Mapel',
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
