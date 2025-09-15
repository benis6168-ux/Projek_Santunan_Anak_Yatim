<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UploadArtikelSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('upload_artikel')->insert([
            [
                'id_admin' => 1,
                'jenis' => 'umum',
                'tanggal' => now(),
                'foto' => null,
                'judul' => 'Artikel pertama',
                'deskripsi' => 'Selamat sukses dan berjaya',
                'dana_terkumpul' => 50000,
                'target_dana' => 100000,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        DB::table('upload_artikel')->insert([
            [
                'id_admin' => 1,
                'jenis' => 'urgensi',
                'tanggal' => now(),
                'foto' => null,
                'judul' => 'Artikel pertama',
                'deskripsi' => '  2025_08_27_011142_create_rekap_penyalur_table ......................................... 982.20ms DONE
  2025_08_27_011153_create_tb_donasi_table .............................................. 100.31ms DONE
  2025_08_27_011205_create_upload_artikel_table .......................................... 96.56ms DONE
  2025_08_27_011218_create_komentar_artikel_table ....................................... 167.67ms DONE
  2025_08_27_011234_create_laporan_donasi_table ......................................... 153.37ms DONE
  2025_08_27_011248_create_notifikasi_table .............................................. 70.82ms DONE


   INFO  Seeding database.

  Database\Seeders\TabelAdminSeeder ........................................................... RUNNING  
  Database\Seeders\TabelAdminSeeder ....................................................... 973 ms DONE  

  Database\Seeders\TabelRelawanSeeder ......................................................... RUNNING  
  Database\Seeders\TabelRelawanSeeder ................................................... 1,010 ms DONE  

  Database\Seeders\TabelUserSeeder ............................................................ RUNNING  
  Database\Seeders\TabelUserSeeder ........................................................ 512 ms DONE  

  Database\Seeders\DataAnakSeeder ............................................................. RUNNING  
  Database\Seeders\DataAnakSeeder .......................................................... 28 ms DONE  

  Database\Seeders\DokumentasiSeeder .......................................................... RUNNING  
  Database\Seeders\DokumentasiSeeder ....................................................... 50 ms DONE  

  Database\Seeders\PengajuanAnakSeeder ........................................................ RUNNING  
  Database\Seeders\PengajuanAnakSeeder ..................................................... 11 ms DONE  

  Database\Seeders\RekapPenyalurSeeder ........................................................ RUNNING  
  Database\Seeders\RekapPenyalurSeeder ..................................................... 19 ms DONE  

  Database\Seeders\TbDonasiSeeder ............................................................. RUNNING  
  Database\Seeders\TbDonasiSeeder .......................................................... 58 ms DONE  

  Database\Seeders\UploadArtikelSeeder ........................................................ RUNNING  
  Database\Seeders\UploadArtikelSeeder ..................................................... 36 ms DONE  

  Database\Seeders\KomentarArtikelSeeder ...................................................... RUNNING  
  Database\Seeders\KomentarArtikelSeeder ................................................... 12 ms DONE  

  Database\Seeders\LaporanDonasiSeeder ........................................................ RUNNING  
  Database\Seeders\LaporanDonasiSeeder ..................................................... 17',
                'dana_terkumpul' => 50000,
                'target_dana' => 100000,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
