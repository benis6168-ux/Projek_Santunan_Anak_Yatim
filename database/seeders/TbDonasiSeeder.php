<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TbDonasiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tb_donasi')->insert([
            [
                'id_user' => 1,
                'nama_donasi' => 'jokoisan',
                'tanggal' => now(),
                'nominal' => 150000,
                'metode' => 'Y',
                'jenis_donasi' => 'Urgensi',
                'status' => 'Berhasil',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        DB::table('tb_donasi')->insert([
            [
                'id_user' => 1,
                'nama_donasi' => 'sutresno',
                'tanggal' => now(),
                'nominal' => 150000,
                'metode' => 'N',
                'jenis_donasi' => 'Umum',
                'status' => 'Pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
