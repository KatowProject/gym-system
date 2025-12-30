<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // call users seeder to create admin and regular user
        $this->call([
            DaerahSeeder::class,
            UsersSeeder::class,
            InstrukturSeeder::class,
            PaketGymSeeder::class,
            JadwalSeeder::class,
        ]);
    }
}
