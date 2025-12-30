<?php

namespace App\Exports;

use App\Models\Instruktur;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InstruktursExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Instruktur::all();
    }

    public function headings(): array
    {
        return [
            'Nama Instruktur',
            'No. Telepon',
            'Spesialisasi',
            'Pengalaman (Tahun)'
        ];
    }

    public function map($instruktur): array
    {
        return [
            $instruktur->nama_instruktur,
            $instruktur->no_telp,
            $instruktur->spesialisasi ?? '-',
            $instruktur->pengalaman ?? '-'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'D9EAD3']]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 20,
            'C' => 25,
            'D' => 20,
        ];
    }
}
