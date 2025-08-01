<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // ← ini penting

class UnitKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('unit_kerja')->insert([
            ['nama' => 'Kasi Pemerintahan'],
            ['nama' => 'Kasi Kesejahteraan'],
            ['nama' => 'Kasi Pelayanan'],
            ['nama' => 'Kasi Trantibum'],
            ['nama' => 'Kasi Ekonomi dan Pembangunan'],
            ['nama' => 'Kasubbag Umum dan Kepegawaian'],
            ['nama' => 'Camat'],
        ]);
    }
}
