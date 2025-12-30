<?php

namespace Database\Seeders;

use App\Models\Instruktur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class InstrukturSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $instrukturs = [
            [
                'nama_instruktur' => 'John Smith',
                'no_telp' => '081234567801',
            ],
            [
                'nama_instruktur' => 'Sarah Johnson',
                'no_telp' => '081234567802',
            ],
            [
                'nama_instruktur' => 'Michael Chen',
                'no_telp' => '081234567803',
            ],
            [
                'nama_instruktur' => 'Jessica Williams',
                'no_telp' => '081234567804',
            ],
            [
                'nama_instruktur' => 'David Martinez',
                'no_telp' => '081234567805',
            ],
            [
                'nama_instruktur' => 'Emily Davis',
                'no_telp' => '081234567806',
            ],
        ];

        foreach ($instrukturs as $index => $instruktur) {
            // Download random image from picsum
            try {
                $imageUrl = "https://picsum.photos/400/400?random=" . ($index + 1);
                $imageContent = Http::get($imageUrl)->body();

                // Save to storage
                $filename = 'instrukturs/instruktur_' . ($index + 1) . '.jpg';
                Storage::disk('public')->put($filename, $imageContent);

                $instruktur['foto'] = $filename;
            } catch (\Exception $e) {
                $instruktur['foto'] = null;
            }

            Instruktur::create($instruktur);
        }
    }
}
