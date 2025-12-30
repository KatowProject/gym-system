<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Instruktur;
use App\Models\PaketGym;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $instrukturs = Instruktur::all();
        $paketGyms = PaketGym::all();

        if ($instrukturs->isEmpty() || $paketGyms->isEmpty()) {
            $this->command->warn('Instruktur atau Paket Gym belum ada. Jalankan seeder mereka terlebih dahulu.');
            return;
        }

        $jadwals = [
            // Senin
            [
                'hari' => 'Senin',
                'jam_mulai' => '06:00:00',
                'jam_selesai' => '07:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],
            [
                'hari' => 'Senin',
                'jam_mulai' => '18:00:00',
                'jam_selesai' => '19:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],
            [
                'hari' => 'Senin',
                'jam_mulai' => '19:30:00',
                'jam_selesai' => '20:30:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],

            // Selasa
            [
                'hari' => 'Selasa',
                'jam_mulai' => '06:30:00',
                'jam_selesai' => '07:30:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],
            [
                'hari' => 'Selasa',
                'jam_mulai' => '17:00:00',
                'jam_selesai' => '18:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],
            [
                'hari' => 'Selasa',
                'jam_mulai' => '19:00:00',
                'jam_selesai' => '20:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],

            // Rabu
            [
                'hari' => 'Rabu',
                'jam_mulai' => '06:00:00',
                'jam_selesai' => '07:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],
            [
                'hari' => 'Rabu',
                'jam_mulai' => '18:00:00',
                'jam_selesai' => '19:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],
            [
                'hari' => 'Rabu',
                'jam_mulai' => '19:30:00',
                'jam_selesai' => '20:30:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],

            // Kamis
            [
                'hari' => 'Kamis',
                'jam_mulai' => '06:30:00',
                'jam_selesai' => '07:30:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],
            [
                'hari' => 'Kamis',
                'jam_mulai' => '17:00:00',
                'jam_selesai' => '18:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],
            [
                'hari' => 'Kamis',
                'jam_mulai' => '19:00:00',
                'jam_selesai' => '20:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],

            // Jumat
            [
                'hari' => 'Jumat',
                'jam_mulai' => '06:00:00',
                'jam_selesai' => '07:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],
            [
                'hari' => 'Jumat',
                'jam_mulai' => '18:00:00',
                'jam_selesai' => '19:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],

            // Sabtu
            [
                'hari' => 'Sabtu',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '09:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],
            [
                'hari' => 'Sabtu',
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '11:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],
            [
                'hari' => 'Sabtu',
                'jam_mulai' => '16:00:00',
                'jam_selesai' => '17:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],

            // Minggu
            [
                'hari' => 'Minggu',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '09:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],
            [
                'hari' => 'Minggu',
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '11:00:00',
                'instruktur_id' => $instrukturs->random()->id,
                'paket_gym_id' => $paketGyms->random()->id,
            ],
        ];

        foreach ($jadwals as $jadwal) {
            Jadwal::create($jadwal);
        }
    }
}
