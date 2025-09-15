<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotifikasiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('notifikasi')->insert([
            [
                'id_penerima' => 1,
                'jenis_penerima' => 'user',
                'judul' => 'Selamat Datang',
                'pesan' => 'Terima kasih telah mendaftar',
                'tipe_notifikasi' => 'informasi',
                'status_baca' => 0,
                'tanggal_dibuat' => now(),
                'tanggal_dibaca' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
