<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\MemberPaket;
use App\Models\PaketGym;
use App\Models\Jadwal;
use App\Models\Instruktur;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $member = $user->member;

        // Redirect to profile if member record doesn't exist
        if (!$member) {
            return redirect()->route('user.profile.index')
                ->with('error', 'Silahkan lengkapi data diri Anda terlebih dahulu.');
        }

        // Get active paket
        $activePaket = null;
        if ($member) {
            $activePaket = MemberPaket::where('member_id', $member->id)
                ->where('status', 'active')
                ->where('tanggal_selesai', '>=', date('Y-m-d'))
                ->with('paketGym')
                ->first();
        }

        // Get statistics
        $totalPaket = PaketGym::count();
        $totalJadwal = Jadwal::count();
        $totalInstruktur = Instruktur::count();

        return view('user.dashboard', compact('user', 'member', 'activePaket', 'totalPaket', 'totalJadwal', 'totalInstruktur'));
    }

    public function jadwal()
    {
        $member = auth()->user()->member;

        // Check if member exists
        if (!$member) {
            return redirect()->route('user.profile.index')
                ->with('error', 'Silahkan lengkapi data diri Anda terlebih dahulu.');
        }

        // Check if member has active paket
        $activePaket = MemberPaket::where('member_id', $member->id)
            ->where('status', 'active')
            ->where('tanggal_selesai', '>=', date('Y-m-d'))
            ->first();

        if (!$activePaket) {
            return redirect()->route('user.paket.index')
                ->with('error', 'Anda harus berlangganan paket terlebih dahulu untuk melihat jadwal.');
        }

        // Filter jadwal berdasarkan paket yang user subscribe
        $jadwals = Jadwal::with(['instruktur', 'paketGym'])
            ->where('paket_gym_id', $activePaket->paket_gym_id)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return view('user.jadwal', compact('jadwals', 'activePaket'));
    }

    public function instruktur()
    {
        $member = auth()->user()->member;

        // Check if member exists
        if (!$member) {
            return redirect()->route('user.profile.index')
                ->with('error', 'Silahkan lengkapi data diri Anda terlebih dahulu.');
        }

        // Check if member has active paket
        $hasActivePaket = MemberPaket::where('member_id', $member->id)
            ->where('status', 'active')
            ->where('tanggal_selesai', '>=', date('Y-m-d'))
            ->exists();

        if (!$hasActivePaket) {
            return redirect()->route('user.paket.index')
                ->with('error', 'Anda harus berlangganan paket terlebih dahulu untuk melihat instruktur.');
        }

        $instrukturs = Instruktur::paginate(12);
        return view('user.instruktur', compact('instrukturs'));
    }
}
