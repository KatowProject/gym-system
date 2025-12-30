<?php

namespace App\Exports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MembersExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Member::with(['user', 'provinsi', 'kabupaten', 'kecamatan', 'pakets'])->get();
    }

    public function headings(): array
    {
        return [
            'No Member',
            'Nama',
            'Email',
            'No. Telepon',
            'Tanggal Lahir',
            'Alamat',
            'Provinsi',
            'Kabupaten/Kota',
            'Kecamatan',
            'Paket Aktif',
            'Tanggal Bergabung'
        ];
    }

    public function map($member): array
    {
        $activePaket = $member->pakets()->wherePivot('status', 'active')
            ->wherePivot('tanggal_selesai', '>=', now())
            ->first();

        return [
            $member->no_member,
            $member->nama,
            $member->user->email ?? '',
            $member->user->phone ?? '',
            $member->tanggal_lahir ? $member->tanggal_lahir->format('d/m/Y') : '',
            $member->alamat ?? '',
            $member->provinsi->nama_provinsi ?? '',
            $member->kabupaten->nama_kabupaten ?? '',
            $member->kecamatan->nama_kecamatan ?? '',
            $activePaket ? $activePaket->nama_paket : 'Tidak Ada',
            $member->created_at->format('d/m/Y')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'E2EFDA']]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 25,
            'C' => 30,
            'D' => 15,
            'E' => 15,
            'F' => 35,
            'G' => 20,
            'H' => 20,
            'I' => 20,
            'J' => 20,
            'K' => 20,
        ];
    }
}
