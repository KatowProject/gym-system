<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instruktur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstrukturController extends Controller
{
    public function index()
    {
        $instrukturs = Instruktur::latest()->paginate(10);
        return view('admin.instrukturs.index', compact('instrukturs'));
    }

    public function create()
    {
        return view('admin.instrukturs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_instruktur' => 'required|string|max:100',
            'no_telp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('instrukturs', 'public');
        }

        Instruktur::create($validated);

        return redirect()->route('admin.instrukturs.index')
                         ->with('success', 'Instruktur berhasil ditambahkan');
    }

    public function edit(Instruktur $instruktur)
    {
        return view('admin.instrukturs.edit', compact('instruktur'));
    }

    public function update(Request $request, Instruktur $instruktur)
    {
        $validated = $request->validate([
            'nama_instruktur' => 'required|string|max:100',
            'no_telp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            // Delete old foto
            if ($instruktur->foto) {
                Storage::disk('public')->delete($instruktur->foto);
            }
            $validated['foto'] = $request->file('foto')->store('instrukturs', 'public');
        }

        $instruktur->update($validated);

        return redirect()->route('admin.instrukturs.index')
                         ->with('success', 'Instruktur berhasil diupdate');
    }

    public function destroy(Instruktur $instruktur)
    {
        // Delete foto
        if ($instruktur->foto) {
            Storage::disk('public')->delete($instruktur->foto);
        }

        $instruktur->delete();

        return redirect()->route('admin.instrukturs.index')
                         ->with('success', 'Instruktur berhasil dihapus');
    }
}
