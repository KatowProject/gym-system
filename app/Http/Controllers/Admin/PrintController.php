<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Instruktur;
use App\Models\Jadwal;
use App\Models\PaketGym;

class PrintController extends Controller
{
    public function printMembers()
    {
        $members = Member::with(['user', 'provinsi', 'kabupaten', 'kecamatan'])->get();
        return view('admin.prints.members', compact('members'));
    }

    public function printInstrukturs()
    {
        $instrukturs = Instruktur::all();
        return view('admin.prints.instrukturs', compact('instrukturs'));
    }

    public function printJadwals()
    {
        $jadwals = Jadwal::with(['paketGym', 'instruktur'])->get();
        return view('admin.prints.jadwals', compact('jadwals'));
    }

    public function printPaketGyms()
    {
        $paketGyms = PaketGym::all();
        return view('admin.prints.paket-gyms', compact('paketGyms'));
    }
}
