<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KomentarArtikelSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('komentar_artikel')->insert([
            [
                'id_artikel' => 1,
                'id_user' => 1,
                'tanggal' => now(),
                'text' => 'Komentar pertama',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
