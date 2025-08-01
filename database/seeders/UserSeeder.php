<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // ← Tambahkan ini
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Camat',
            'email' => 'camat@kulim.com',
            'password' => Hash::make('password'),
            'role' => 'camat',
            'unit_kerja_id' => 1,
        ]);

        User::create([
            'name' => 'Sekretaris Camat',
            'email' => 'sekcamt@kulim.com',
            'password' => Hash::make('password'),
            'role' => 'Sekretaris Camat',
            'unit_kerja_id' => 2,
        ]);

        User::create([
            'name' => 'Kasubbag Umum',
            'email' => 'kasum@kulim.com',
            'password' => Hash::make('password'),
            'role' => 'kasubbag',
            'unit_kerja_id' => 3,
        ]);

        User::create([
            'name' => 'Kasubbag Keuangan',
            'email' => 'kasuke@kulim.com',
            'password' => Hash::make('password'),
            'role' => 'kasubbag',
            'unit_kerja_id' => 4,
        ]);

        User::create([
            'name' => 'Kepala Seksi Pemerintahan',
            'email' => 'kasipem@kulim.com',
            'password' => Hash::make('password'),
            'role' => 'kasi',
            'unit_kerja_id' => 5, // Ganti sesuai ID yang sesuai
        ]);

        User::create([
            'name' => 'Kepala Seksi Ketentraman dan Ketertiban',
            'email' => 'kasitrantib@kulim.com',
            'password' => Hash::make('password'),
            'role' => 'kasi',
            'unit_kerja_id' => 6, // Ganti sesuai ID yang sesuai
        ]);

        User::create([
            'name' => 'Kepala Seksi Pembangunan dan Pemberdayaan Masyarakat',
            'email' => 'kasippm@kulim.com',
            'password' => Hash::make('password'),
            'role' => 'kasi',
            'unit_kerja_id' => 7, // Ganti sesuai ID yang sesuai
        ]);

        User::create([
            'name' => 'Kepala Seksi Kesejahteraan Sosial',
            'email' => 'kasikesos@kulim.com',
            'password' => Hash::make('password'),
            'role' => 'kasi',
            'unit_kerja_id' => 8, // Ganti sesuai ID yang sesuai
        ]);

        User::create([
            'name' => 'Kepala Seksi Pelayanan Terpadu',
            'email' => 'kasipaten@kulim.com',
            'password' => Hash::make('password'),
            'role' => 'kasi',
            'unit_kerja_id' => 9, // Ganti sesuai ID yang sesuai
        ]);
    }
}
