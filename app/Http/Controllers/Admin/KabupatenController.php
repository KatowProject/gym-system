<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kabupaten;
use App\Models\Provinsi;
use Illuminate\Http\Request;

class KabupatenController extends Controller
{
    public function index()
    {
        $kabupatens = Kabupaten::with('provinsi')->withCount('kecamatans')->latest()->paginate(10);
        return view('admin.kabupatens.index', compact('kabupatens'));
    }

    public function create()
    {
        $provinsis = Provinsi::orderBy('nama_provinsi')->get();
        return view('admin.kabupatens.create', compact('provinsis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kabupaten' => 'required|string|max:255',
            'provinsi_id' => 'required|exists:provinsi,id'
        ]);

        Kabupaten::create($validated);

        return redirect()->route('admin.kabupatens.index')
                         ->with('success', 'Kabupaten berhasil ditambahkan');
    }

    public function edit(Kabupaten $kabupaten)
    {
        $provinsis = Provinsi::orderBy('nama_provinsi')->get();
        return view('admin.kabupatens.edit', compact('kabupaten', 'provinsis'));
    }

    public function update(Request $request, Kabupaten $kabupaten)
    {
        $validated = $request->validate([
            'nama_kabupaten' => 'required|string|max:255',
            'provinsi_id' => 'required|exists:provinsi,id'
        ]);

        $kabupaten->update($validated);

        return redirect()->route('admin.kabupatens.index')
                         ->with('success', 'Kabupaten berhasil diupdate');
    }

    public function destroy(Kabupaten $kabupaten)
    {
        try {
            $kabupaten->delete();
            return redirect()->route('admin.kabupatens.index')
                             ->with('success', 'Kabupaten berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('admin.kabupatens.index')
                             ->with('error', 'Kabupaten tidak dapat dihapus karena masih memiliki data terkait');
        }
    }
}
