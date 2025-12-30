<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kecamatan;
use App\Models\Kabupaten;
use App\Models\Provinsi;
use Illuminate\Http\Request;

class KecamatanController extends Controller
{
    public function index()
    {
        $kecamatans = Kecamatan::with(['kabupaten.provinsi'])->latest()->paginate(10);
        return view('admin.kecamatans.index', compact('kecamatans'));
    }

    public function create()
    {
        $provinsis = Provinsi::orderBy('nama_provinsi')->get();
        return view('admin.kecamatans.create', compact('provinsis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kecamatan' => 'required|string|max:255',
            'kabupaten_id' => 'required|exists:kabupaten,id'
        ]);

        Kecamatan::create($validated);

        return redirect()->route('admin.kecamatans.index')
                         ->with('success', 'Kecamatan berhasil ditambahkan');
    }

    public function edit(Kecamatan $kecamatan)
    {
        $provinsis = Provinsi::orderBy('nama_provinsi')->get();
        $kabupatens = Kabupaten::where('provinsi_id', $kecamatan->kabupaten->provinsi_id)
                               ->orderBy('nama_kabupaten')->get();
        return view('admin.kecamatans.edit', compact('kecamatan', 'provinsis', 'kabupatens'));
    }

    public function update(Request $request, Kecamatan $kecamatan)
    {
        $validated = $request->validate([
            'nama_kecamatan' => 'required|string|max:255',
            'kabupaten_id' => 'required|exists:kabupaten,id'
        ]);

        $kecamatan->update($validated);

        return redirect()->route('admin.kecamatans.index')
                         ->with('success', 'Kecamatan berhasil diupdate');
    }

    public function destroy(Kecamatan $kecamatan)
    {
        try {
            $kecamatan->delete();
            return redirect()->route('admin.kecamatans.index')
                             ->with('success', 'Kecamatan berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('admin.kecamatans.index')
                             ->with('error', 'Kecamatan tidak dapat dihapus karena masih memiliki data terkait');
        }
    }

    public function getKabupatenByProvinsi($provinsi_id)
    {
        $kabupatens = Kabupaten::where('provinsi_id', $provinsi_id)
                               ->orderBy('nama_kabupaten')
                               ->get();
        return response()->json($kabupatens);
    }
}
