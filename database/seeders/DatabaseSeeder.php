<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TabelAdminSeeder::class,
            TabelRelawanSeeder::class,
            TabelUserSeeder::class,
            DataAnakSeeder::class,
            DokumentasiSeeder::class,
            PengajuanAnakSeeder::class,
            RekapPenyalurSeeder::class,
            TbDonasiSeeder::class,
            UploadArtikelSeeder::class,
            KomentarArtikelSeeder::class,
            LaporanDonasiSeeder::class,
            NotifikasiSeeder::class,
        ]);

    }
}
