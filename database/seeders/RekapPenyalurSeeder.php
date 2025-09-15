<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RekapPenyalurSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('rekap_penyalur')->insert([
            [
                'id_admin' => 1,
                'id_relawan' => 1,
                'id_user' => 1,
                'tanggal' => now(),
                'nama_anak' => 'Budi Santoso',
                'donasi_masuk' => 100000,
                'donasi_keluar' => 90000,
                'nama_penyalur' => 'Relawan A',
                'no_rekening' => '1234567890',
                'bukti_tasaruf' => null,
                'status' => 'berhasil',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_admin' => 1,
                'id_relawan' => 2,
                'id_user' => 1,
                'tanggal' => now(),
                'nama_anak' => 'Budi Yanto',
                'donasi_masuk' => 100000,
                'donasi_keluar' => 90000,
                'nama_penyalur' => 'Relawan B',
                'no_rekening' => '1234567890',
                'bukti_tasaruf' => null,
                'status' => 'berhasil',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
