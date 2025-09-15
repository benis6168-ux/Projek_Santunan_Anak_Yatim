<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengajuanAnakSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pengajuan_anak')->insert([
            [
                'id_user' => 1,
                'nama_anak' => 'Siti Aminah',
                'status' => 'anak_piatu',
                'tempat_tanggallahir' => 'Bandung, 2011-05-10',
                'jenis_kelamin' => 'perempuan',
                'alamat' => 'Jl. Contoh 3',
                'nama_pendamping' => 'Ibu Rina',
                'no_pendamping' => '08122334455',
                'asal_sekolah' => 'SD Negeri 2',
                'nama_wali' => 'Bapak Hasan',
                'alamat_wali' => 'Jl. Contoh 4',
                'foto_kk' => null,
                'surat_kematian' => null,
                'nama_pengaju' => 'Pak Budi',
                'no_pengaju' => '0812345566',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
