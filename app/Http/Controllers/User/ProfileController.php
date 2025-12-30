<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $member = $user->member;

        $provinsis = Provinsi::orderBy('nama_provinsi')->get();
        $kabupatens = [];
        $kecamatans = [];

        if ($member && $member->provinsi_id) {
            $kabupatens = Kabupaten::where('provinsi_id', $member->provinsi_id)
                                   ->orderBy('nama_kabupaten')->get();
        }

        if ($member && $member->kabupaten_id) {
            $kecamatans = Kecamatan::where('kabupaten_id', $member->kabupaten_id)
                                   ->orderBy('nama_kecamatan')->get();
        }

        return view('user.profile.index', compact('user', 'member', 'provinsis', 'kabupatens', 'kecamatans'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $member = $user->member;

        if (!$member) {
            return redirect()->back()->with('error', 'Data member tidak ditemukan.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'provinsi_id' => 'nullable|exists:provinsi,id',
            'kabupaten_id' => 'nullable|exists:kabupaten,id',
            'kecamatan_id' => 'nullable|exists:kecamatan,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Update user
        $user->update([
            'name' => $validated['nama'],
            'email' => $validated['email'],
            'phone' => $validated['phone']
        ]);

        // Handle foto upload
        if ($request->hasFile('foto')) {
            // Delete old foto
            if ($member->foto) {
                Storage::disk('public')->delete($member->foto);
            }
            $validated['foto'] = $request->file('foto')->store('members', 'public');
        }

        // Update member
        $member->update([
            'nama' => $validated['nama'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'alamat' => $validated['alamat'],
            'provinsi_id' => $validated['provinsi_id'],
            'kabupaten_id' => $validated['kabupaten_id'],
            'kecamatan_id' => $validated['kecamatan_id'],
            'foto' => $validated['foto'] ?? $member->foto
        ]);

        return redirect()->route('user.profile.index')->with('success', 'Profile berhasil diupdate');
    }

    public function getKabupatenByProvinsi($provinsi_id)
    {
        $kabupatens = Kabupaten::where('provinsi_id', $provinsi_id)
                               ->orderBy('nama_kabupaten')
                               ->get();
        return response()->json($kabupatens);
    }

    public function getKecamatanByKabupaten($kabupaten_id)
    {
        $kecamatans = Kecamatan::where('kabupaten_id', $kabupaten_id)
                               ->orderBy('nama_kecamatan')
                               ->get();
        return response()->json($kecamatans);
    }

    public function exportData()
    {
        $user = auth()->user();
        $member = $user->member;

        if (!$member) {
            return redirect()->back()->with('error', 'Data member tidak ditemukan.');
        }

        $fileName = 'data_member_' . $member->no_member . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function() use ($member) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header
            fputcsv($file, ['Field', 'Value']);

            // Data
            fputcsv($file, ['No. Member', $member->no_member]);
            fputcsv($file, ['Nama', $member->nama]);
            fputcsv($file, ['Email', $member->user->email]);
            fputcsv($file, ['No. Telepon', $member->user->phone]);
            fputcsv($file, ['Tanggal Lahir', $member->tanggal_lahir?->format('d-m-Y')]);
            fputcsv($file, ['Alamat', $member->alamat]);
            fputcsv($file, ['Provinsi', $member->provinsi?->nama_provinsi]);
            fputcsv($file, ['Kabupaten', $member->kabupaten?->nama_kabupaten]);
            fputcsv($file, ['Kecamatan', $member->kecamatan?->nama_kecamatan]);

            // Active paket
            $activePaket = $member->pakets()->wherePivot('status', 'active')->first();
            if ($activePaket) {
                fputcsv($file, ['Paket Aktif', $activePaket->nama_paket]);
                fputcsv($file, ['Harga Paket', 'Rp ' . number_format($activePaket->harga, 0, ',', '.')]);
                fputcsv($file, ['Tanggal Mulai', $activePaket->pivot->tanggal_mulai]);
                fputcsv($file, ['Tanggal Selesai', $activePaket->pivot->tanggal_selesai]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
