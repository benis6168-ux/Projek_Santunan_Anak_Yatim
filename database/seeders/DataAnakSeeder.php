<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataAnakSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('data_anak')->insert([
            [
                'id_admin' => 1,
                'id_relawan' => 1,
                'nama_lengkap' => 'Budi Santoso',
                'tempat_tanggallahir' => 'Jakarta, 2010-01-01',
                'jenis_kelamin' => 'laki-laki',
                'alamat' => 'Jl. Contoh No.1',
                'asal_sekolah' => 'SD Negeri 1',
                'nama_pendamping' => 'Ibu Ani',
                'no_pendamping' => '08123456789',
                'nama_wali' => 'Bapak Joko',
                'alamat_wali' => 'Jl. Contoh No.2',
                'foto_kk' => null,
                'surat_kematian' => null,
                'status' => 'Aktif',
                'keterangan' => 'Yatim',
                'nama_pengaju' => 'Pak Ahmad',
                'no_pengaju' => '08123456780',
                'no_rekening' => '1234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        DB::table('data_anak')->insert([
            [
                'id_admin' => 1,
                'id_relawan' => 1,
                'nama_lengkap' => 'Budi ',
                'tempat_tanggallahir' => 'Jakarta, 2010-01-01',
                'jenis_kelamin' => 'laki-laki',
                'alamat' => 'Jl. Contoh No.1',
                'asal_sekolah' => 'SD Negeri 1',
                'nama_pendamping' => 'Ibu Ani',
                'no_pendamping' => '08123456789',
                'nama_wali' => 'Bapak Joko',
                'alamat_wali' => 'Jl. Contoh No.2',
                'foto_kk' => null,
                'surat_kematian' => null,
                'status' => 'Aktif',
                'keterangan' => 'Yatim',
                'nama_pengaju' => 'Pak Ahmad',
                'no_pengaju' => '08123456780',
                'no_rekening' => '1234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
