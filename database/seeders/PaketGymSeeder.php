<?php

namespace Database\Seeders;

use App\Models\PaketGym;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class PaketGymSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pakets = [
            [
                'nama_paket' => 'Basic Membership',
                'harga' => 250000,
                'durasi' => '30 hari',
                'deskripsi' => 'Paket dasar untuk akses gym reguler, termasuk akses ke semua peralatan gym dan ruang locker. Cocok untuk pemula yang ingin memulai gaya hidup sehat.',
            ],
            [
                'nama_paket' => 'Premium Membership',
                'harga' => 500000,
                'durasi' => '30 hari',
                'deskripsi' => 'Paket premium dengan akses penuh ke semua fasilitas gym, kelas grup, dan 2 sesi personal training per bulan. Ideal untuk yang ingin hasil maksimal.',
            ],
            [
                'nama_paket' => 'VIP Membership',
                'harga' => 1000000,
                'durasi' => '30 hari',
                'deskripsi' => 'Paket VIP eksklusif dengan akses unlimited ke semua kelas, personal training 4 sesi per bulan, konsultasi nutrisi, dan akses ke sauna & jacuzzi.',
            ],
            [
                'nama_paket' => 'Student Package',
                'harga' => 180000,
                'durasi' => '30 hari',
                'deskripsi' => 'Paket khusus untuk pelajar dan mahasiswa dengan harga terjangkau. Akses gym di jam tertentu dengan fasilitas lengkap.',
            ],
            [
                'nama_paket' => 'Quarterly Plan',
                'harga' => 650000,
                'durasi' => '90 hari',
                'deskripsi' => 'Paket 3 bulan dengan harga hemat. Termasuk akses gym unlimited dan 1 kelas grup per minggu. Hemat 15% dibanding bulanan.',
            ],
            [
                'nama_paket' => 'Annual Plan',
                'harga' => 2400000,
                'durasi' => '365 hari',
                'deskripsi' => 'Paket tahunan terbaik dengan hemat 20%. Akses unlimited semua fasilitas, 12 sesi personal training, dan member card eksklusif.',
            ],
        ];

        foreach ($pakets as $index => $paket) {
            // Download random image from picsum
            try {
                $imageUrl = "https://picsum.photos/600/400?random=" . ($index + 10);
                $imageContent = Http::get($imageUrl)->body();

                // Save to storage
                $filename = 'paket-gyms/paket_' . ($index + 1) . '.jpg';
                Storage::disk('public')->put($filename, $imageContent);

                $paket['gambar'] = $filename;
            } catch (\Exception $e) {
                $paket['gambar'] = null;
            }

            PaketGym::create($paket);
        }
    }
}
