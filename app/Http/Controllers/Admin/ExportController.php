<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\MembersExport;
use App\Exports\InstruktursExport;
use App\Exports\JadwalsExport;
use App\Exports\PaketGymsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function index()
    {
        return view('admin.exports.index');
    }

    public function exportMembers()
    {
        $filename = "Data_Member_" . date('Y-m-d_His') . ".xlsx";
        return Excel::download(new MembersExport, $filename);
    }

    public function exportInstrukturs()
    {
        $filename = "Data_Instruktur_" . date('Y-m-d_His') . ".xlsx";
        return Excel::download(new InstruktursExport, $filename);
    }

    public function exportJadwals()
    {
        $filename = "Data_Jadwal_" . date('Y-m-d_His') . ".xlsx";
        return Excel::download(new JadwalsExport, $filename);
    }

    public function exportPaketGyms()
    {
        $filename = "Data_Paket_Gym_" . date('Y-m-d_His') . ".xlsx";
        return Excel::download(new PaketGymsExport, $filename);
    }
}
