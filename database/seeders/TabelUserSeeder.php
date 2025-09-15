<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TabelUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tabel_user')->insert([
            [
                'foto_profil' => null,
                'email' => 'user1@example.com',
                'username' => 'user1',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
