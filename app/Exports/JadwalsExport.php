<?php

namespace App\Exports;

use App\Models\Jadwal;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class JadwalsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Jadwal::with(['paketGym', 'instruktur'])->orderBy('hari')->orderBy('jam_mulai')->get();
    }

    public function headings(): array
    {
        return [
            'Hari',
            'Jam Mulai',
            'Jam Selesai',
            'Paket Gym',
            'Instruktur'
        ];
    }

    public function map($jadwal): array
    {
        return [
            $jadwal->hari,
            \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i'),
            \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i'),
            $jadwal->paketGym->nama_paket ?? '-',
            $jadwal->instruktur->nama_instruktur ?? '-'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'CFE2F3']]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 15,
            'C' => 15,
            'D' => 25,
            'E' => 30,
        ];
    }
}
