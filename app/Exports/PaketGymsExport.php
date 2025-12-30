<?php

namespace App\Exports;

use App\Models\PaketGym;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PaketGymsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return PaketGym::all();
    }

    public function headings(): array
    {
        return [
            'Nama Paket',
            'Harga',
            'Durasi',
            'Deskripsi'
        ];
    }

    public function map($paket): array
    {
        return [
            $paket->nama_paket,
            'Rp ' . number_format($paket->harga, 0, ',', '.'),
            $paket->durasi,
            $paket->deskripsi ?? '-'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FCE4D6']]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 20,
            'C' => 15,
            'D' => 50,
        ];
    }
}
