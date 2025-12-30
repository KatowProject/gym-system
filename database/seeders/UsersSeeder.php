<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Member;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin FitZone',
            'email' => 'admin@fitzone.id',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // Regular user
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@fitzone.id',
            'phone' => '081234567890',
            'role' => 'user',
            'password' => Hash::make('user1234'),
        ]);

        // Create Member for regular user with generated no_member
        do {
            $date = date('Ymd');
            $hash = strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
            $noMember = "MBR-{$date}-{$hash}";
        } while (Member::where('no_member', $noMember)->exists());

        Member::create([
            'user_id' => $user->id,
            'no_member' => $noMember,
            'nama' => 'Regular User',
            'tanggal_lahir' => '1995-01-15',
            'alamat' => 'Jalan Sehat No. 123',
            'provinsi_id' => null,
            'kabupaten_id' => null,
            'kecamatan_id' => null,
        ]);
    }
}
