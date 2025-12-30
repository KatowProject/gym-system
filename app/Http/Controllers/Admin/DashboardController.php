<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\MemberPaket;
use App\Models\Jadwal;
use App\Models\Instruktur;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Member
        $totalMembers = Member::count();

        // Member dengan paket aktif
        $activeMembersCount = Member::whereHas('pakets', function($query) {
            $query->where('status', 'active')
                  ->where('tanggal_selesai', '>=', Carbon::today());
        })->count();

        // Total pendapatan bulan ini (dari paket yang aktif dan dimulai bulan ini)
        $totalRevenue = MemberPaket::where('status', 'active')
            ->whereMonth('tanggal_mulai', Carbon::now()->month)
            ->whereYear('tanggal_mulai', Carbon::now()->year)
            ->join('paket_gym', 'member_paket_gym.paket_gym_id', '=', 'paket_gym.id')
            ->sum('paket_gym.harga');

        // Total jadwal
        $totalJadwal = Jadwal::count();

        // Member terbaru (5 terakhir)
        $recentMembers = Member::with(['user', 'pakets' => function($query) {
                $query->where('status', 'active')
                      ->where('tanggal_selesai', '>=', Carbon::today());
            }])
            ->latest()
            ->take(5)
            ->get();

        // Jadwal hari ini (berdasarkan hari)
        $hariIni = $this->getHariIndonesia(Carbon::now()->dayOfWeek);
        $jadwalHariIni = Jadwal::with('instruktur')
            ->where('hari', $hariIni)
            ->orderBy('jam_mulai')
            ->get();

        return view('admin.dashboard', compact(
            'totalMembers',
            'activeMembersCount',
            'totalRevenue',
            'totalJadwal',
            'recentMembers',
            'jadwalHariIni'
        ));
    }

    private function getHariIndonesia($dayOfWeek)
    {
        $hari = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu'
        ];
        return $hari[$dayOfWeek];
    }
}
