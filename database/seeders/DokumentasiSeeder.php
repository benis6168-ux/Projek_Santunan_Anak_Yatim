<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DokumentasiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('dokumentasi')->insert([
            [
                'id_user' => 1,
                'id_admin' => 1,
                'id_relawan' => 1,
                'tanggal' => now(),
                'tempat' => 'Jakarta',
                'nominal' => 100000,
                'upload_foto' => null,
                'keterangan' => 'Donasi pertama',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
