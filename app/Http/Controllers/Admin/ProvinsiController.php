<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Provinsi;
use Illuminate\Http\Request;

class ProvinsiController extends Controller
{
    public function index()
    {
        $provinsis = Provinsi::withCount('kabupatens')->latest()->paginate(10);
        return view('admin.provinsis.index', compact('provinsis'));
    }

    public function create()
    {
        return view('admin.provinsis.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_provinsi' => 'required|string|max:255|unique:provinsi,nama_provinsi'
        ]);

        Provinsi::create($validated);

        return redirect()->route('admin.provinsis.index')
                         ->with('success', 'Provinsi berhasil ditambahkan');
    }

    public function edit(Provinsi $provinsi)
    {
        return view('admin.provinsis.edit', compact('provinsi'));
    }

    public function update(Request $request, Provinsi $provinsi)
    {
        $validated = $request->validate([
            'nama_provinsi' => 'required|string|max:255|unique:provinsi,nama_provinsi,' . $provinsi->id
        ]);

        $provinsi->update($validated);

        return redirect()->route('admin.provinsis.index')
                         ->with('success', 'Provinsi berhasil diupdate');
    }

    public function destroy(Provinsi $provinsi)
    {
        try {
            $provinsi->delete();
            return redirect()->route('admin.provinsis.index')
                             ->with('success', 'Provinsi berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('admin.provinsis.index')
                             ->with('error', 'Provinsi tidak dapat dihapus karena masih memiliki data terkait');
        }
    }
}
