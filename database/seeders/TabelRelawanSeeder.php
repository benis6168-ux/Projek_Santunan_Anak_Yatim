<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TabelRelawanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tabel_relawan')->insert([
            [
                'foto_profil' => null,
                'username' => 'relawan1',
                'email' => 'relawan1@example.com',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        DB::table('tabel_relawan')->insert([
            [
                'foto_profil' => null,
                'username' => 'relawan2',
                'email' => 'relawan2@example.com',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
