<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PaketGym;
use App\Models\Member;
use App\Models\MemberPaket;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = PaketGym::all();
        $member = auth()->user()->member;

        // Get active paket if exists
        $activePaket = null;
        if ($member) {
            $activePaket = MemberPaket::where('member_id', $member->id)
                ->where('status', 'active')
                ->where('tanggal_selesai', '>=', date('Y-m-d'))
                ->with('paketGym')
                ->first();
        }

        // Get jadwal for each paket
        $jadwals = Jadwal::with(['instruktur', 'paketGym'])
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('paket_gym_id');

        return view('user.paket.index', compact('pakets', 'member', 'activePaket', 'jadwals'));
    }

    public function subscribe(Request $request, PaketGym $paketGym)
    {
        $user = auth()->user();
        $member = $user->member;

        if (!$member) {
            return redirect()->back()->with('error', 'Anda belum terdaftar sebagai member. Silakan hubungi admin.');
        }

        // Check if member data is complete
        if (!$member->tanggal_lahir || !$member->alamat || !$member->provinsi_id || !$member->kabupaten_id || !$member->kecamatan_id) {
            return redirect()->route('user.profile.index')
                ->with('error', 'Silahkan lengkapi data diri Anda terlebih dahulu sebelum memilih paket.');
        }

        // Check if already has active paket
        $hasActivePaket = MemberPaket::where('member_id', $member->id)
            ->where('status', 'active')
            ->where('tanggal_selesai', '>=', date('Y-m-d'))
            ->exists();

        if ($hasActivePaket) {
            return redirect()->back()->with('error', 'Anda sudah memiliki paket aktif.');
        }

        // Get duration in days from durasi string (e.g., "30 hari" -> 30)
        preg_match('/\d+/', $paketGym->durasi, $matches);
        $durasiHari = isset($matches[0]) ? (int)$matches[0] : 30;

        // Create subscription in member_paket_gym table
        MemberPaket::create([
            'member_id' => $member->id,
            'paket_gym_id' => $paketGym->id,
            'tanggal_mulai' => date('Y-m-d'),
            'tanggal_selesai' => date('Y-m-d', strtotime('+' . $durasiHari . ' days')),
            'status' => 'active'
        ]);

        return redirect()->route('user.paket.index')->with('success', 'Berhasil berlangganan paket ' . $paketGym->nama_paket . '!');
    }
}
