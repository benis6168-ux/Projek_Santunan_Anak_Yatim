<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TabelAdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tabel_admin')->insert([
            [
                'foto_profil' => null,
                'username' => 'admin1',
                'email' => 'admin1@example.com',
                'password' => Hash::make('password123'),
                'status' => 'aktif',
                'terakhir_login' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        DB::table('tabel_admin')->insert([
            [
                'foto_profil' => null,
                'username' => 'admin2',
                'email' => 'admin2@example.com',
                'password' => Hash::make('password123'),
                'status' => 'aktif',
                'terakhir_login' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
