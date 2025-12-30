<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketGym;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaketGymController extends Controller
{
    public function index(Request $request)
    {
        $query = PaketGym::query();

        // Filter berdasarkan nama paket
        if ($request->filled('search')) {
            $query->where('nama_paket', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan range harga
        if ($request->filled('harga_min')) {
            $query->where('harga', '>=', $request->harga_min);
        }
        if ($request->filled('harga_max')) {
            $query->where('harga', '<=', $request->harga_max);
        }

        $paketGyms = $query->latest()->paginate(10)->withQueryString();
        return view('admin.paket-gyms.index', compact('paketGyms'));
    }

    public function create()
    {
        return view('admin.paket-gyms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'durasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('paket-gyms', 'public');
        }

        PaketGym::create($validated);

        return redirect()->route('admin.paket-gyms.index')
                         ->with('success', 'Paket Gym berhasil ditambahkan');
    }

    public function edit(PaketGym $paketGym)
    {
        return view('admin.paket-gyms.edit', compact('paketGym'));
    }

    public function update(Request $request, PaketGym $paketGym)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'durasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            // Delete old gambar
            if ($paketGym->gambar) {
                Storage::disk('public')->delete($paketGym->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('paket-gyms', 'public');
        }

        $paketGym->update($validated);

        return redirect()->route('admin.paket-gyms.index')
                         ->with('success', 'Paket Gym berhasil diupdate');
    }

    public function destroy(PaketGym $paketGym)
    {
        // Delete gambar
        if ($paketGym->gambar) {
            Storage::disk('public')->delete($paketGym->gambar);
        }

        $paketGym->delete();

        return redirect()->route('admin.paket-gyms.index')
                         ->with('success', 'Paket Gym berhasil dihapus');
    }
}
