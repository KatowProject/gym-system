<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\PaketGym;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::with(['user', 'provinsi', 'kabupaten', 'kecamatan', 'pakets' => function($q) {
                            $q->wherePivot('status', 'active')
                              ->wherePivot('tanggal_selesai', '>=', now());
                         }]);

        // Filter berdasarkan nama atau email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q2) use ($search) {
                      $q2->where('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter berdasarkan status paket
        if ($request->filled('status_paket')) {
            if ($request->status_paket == 'aktif') {
                $query->whereHas('pakets', function($q) {
                    $q->where('status', 'active')
                      ->where('tanggal_selesai', '>=', now());
                });
            } elseif ($request->status_paket == 'tidak_aktif') {
                $query->whereDoesntHave('pakets', function($q) {
                    $q->where('status', 'active')
                      ->where('tanggal_selesai', '>=', now());
                });
            }
        }

        // Filter berdasarkan paket gym
        if ($request->filled('paket_gym_id')) {
            $query->whereHas('pakets', function($q) use ($request) {
                $q->where('paket_gym_id', $request->paket_gym_id)
                  ->where('status', 'active')
                  ->where('tanggal_selesai', '>=', now());
            });
        }

        $members = $query->latest()->paginate(10)->withQueryString();
        $paketGyms = PaketGym::orderBy('nama_paket')->get();

        return view('admin.members.index', compact('members', 'paketGyms'));
    }

    public function create()
    {
        // Get users yang belum jadi member
        $users = User::whereDoesntHave('member')->where('role', 'user')->get();
        $provinsis = Provinsi::orderBy('nama_provinsi')->get();
        return view('admin.members.create', compact('users', 'provinsis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_type' => 'required|in:existing,new',
            'user_id' => 'required_if:user_type,existing|exists:users,id',
            'nama' => 'required|string|max:100',
            'email' => 'required_if:user_type,new|email|unique:users,email',
            'password' => 'required_if:user_type,new|min:8',
            'phone' => 'required_if:user_type,new|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'provinsi_id' => 'nullable|exists:provinsi,id',
            'kabupaten_id' => 'nullable|exists:kabupaten,id',
            'kecamatan_id' => 'nullable|exists:kecamatan,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Handle user - existing or create new
        if ($request->user_type === 'existing') {
            $user = User::findOrFail($validated['user_id']);
        } else {
            // Create new user
            $user = User::create([
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'],
                'role' => 'user'
            ]);
        }

        // Generate unique no_member: MBR-YYYYMMDD-XXXXXX
        do {
            $date = date('Ymd'); // Format: 20251230
            $random = strtoupper(substr(md5(uniqid(rand(), true)), 0, 6)); // Random 6 char
            $no_member = "MBR-{$date}-{$random}";
        } while (Member::where('no_member', $no_member)->exists()); // Ensure uniqueness

        // Handle foto upload
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('members', 'public');
        }

        // Create member
        Member::create([
            'user_id' => $user->id,
            'no_member' => $no_member,
            'nama' => $validated['nama'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'alamat' => $validated['alamat'],
            'provinsi_id' => $validated['provinsi_id'],
            'kabupaten_id' => $validated['kabupaten_id'],
            'kecamatan_id' => $validated['kecamatan_id'],
            'foto' => $fotoPath
        ]);

        return redirect()->route('admin.members.index')
                         ->with('success', 'Member berhasil ditambahkan');
    }

    public function edit(Member $member)
    {
        $provinsis = Provinsi::orderBy('nama_provinsi')->get();
        $kabupatens = [];
        $kecamatans = [];

        if ($member->provinsi_id) {
            $kabupatens = Kabupaten::where('provinsi_id', $member->provinsi_id)
                                   ->orderBy('nama_kabupaten')->get();
        }

        if ($member->kabupaten_id) {
            $kecamatans = Kecamatan::where('kabupaten_id', $member->kabupaten_id)
                                   ->orderBy('nama_kecamatan')->get();
        }

        return view('admin.members.edit', compact('member', 'provinsis', 'kabupatens', 'kecamatans'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $member->user_id,
            'phone' => 'required|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'provinsi_id' => 'nullable|exists:provinsi,id',
            'kabupaten_id' => 'nullable|exists:kabupaten,id',
            'kecamatan_id' => 'nullable|exists:kecamatan,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Update user
        $member->user->update([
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

        return redirect()->route('admin.members.index')
                         ->with('success', 'Member berhasil diupdate');
    }

    public function destroy(Member $member)
    {
        // Delete foto
        if ($member->foto) {
            Storage::disk('public')->delete($member->foto);
        }

        // Delete member (will cascade delete user)
        $member->delete();

        return redirect()->route('admin.members.index')
                         ->with('success', 'Member berhasil dihapus');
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
}
