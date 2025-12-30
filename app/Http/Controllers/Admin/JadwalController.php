<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\PaketGym;
use App\Models\Instruktur;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $query = Jadwal::with(['paketGym', 'instruktur']);

        // Filter berdasarkan hari
        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }

        // Filter berdasarkan paket gym
        if ($request->filled('paket_gym_id')) {
            $query->where('paket_gym_id', $request->paket_gym_id);
        }

        // Filter berdasarkan instruktur
        if ($request->filled('instruktur_id')) {
            $query->where('instruktur_id', $request->instruktur_id);
        }

        $jadwals = $query->latest()->paginate(10)->withQueryString();
        $paketGyms = PaketGym::orderBy('nama_paket')->get();
        $instrukturs = Instruktur::orderBy('nama_instruktur')->get();
        $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        return view('admin.jadwals.index', compact('jadwals', 'paketGyms', 'instrukturs', 'hariOptions'));
    }

    public function create()
    {
        $paketGyms = PaketGym::all();
        $instrukturs = Instruktur::all();
        $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        return view('admin.jadwals.create', compact('paketGyms', 'instrukturs', 'hariOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'paket_gym_id' => 'required|exists:paket_gym,id',
            'instruktur_id' => 'required|exists:instruktur,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai'
        ]);

        Jadwal::create($validated);

        return redirect()->route('admin.jadwals.index')
                         ->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function edit(Jadwal $jadwal)
    {
        $paketGyms = PaketGym::all();
        $instrukturs = Instruktur::all();
        $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        return view('admin.jadwals.edit', compact('jadwal', 'paketGyms', 'instrukturs', 'hariOptions'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'paket_gym_id' => 'required|exists:paket_gym,id',
            'instruktur_id' => 'required|exists:instruktur,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai'
        ]);

        $jadwal->update($validated);

        return redirect()->route('admin.jadwals.index')
                         ->with('success', 'Jadwal berhasil diupdate');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('admin.jadwals.index')
                         ->with('success', 'Jadwal berhasil dihapus');
    }
}
