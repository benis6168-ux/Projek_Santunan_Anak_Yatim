<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaporanDonasiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('laporan_donasi')->insert([
            [
                'id_admin' => 1,
                'id_relawan' => 1,
                'total_donasi' => 500000,
                'jumlah_anak' => 10,
                'jumlah_penyalur' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
