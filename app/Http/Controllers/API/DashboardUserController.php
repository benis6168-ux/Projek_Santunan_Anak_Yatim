<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataAnak;
use App\Models\TbDonasi;
use App\Models\UploadArtikel;

class DashboardUserController extends Controller
{
    public function index()
    {
        $jumlahAnak  = DataAnak::count();
        $totalDonasi = TbDonasi::sum('nominal');
        $berita = UploadArtikel::where('jenis', 'urgensi')
            ->latest()
            ->get(['id', 'judul', 'deskripsi', 'gambar as img', 'created_at']);
        $berita->transform(function ($item) {
            $item->tanggal = $item->created_at->translatedFormat('d F Y');
            return $item;
        });

        return response()->json([
            'success' => true,
            'data' => [
                'statistik' => [
                    'jumlah_anak'   => $jumlahAnak,
                    'total_donasi'  => $totalDonasi,
                ],
                'berita_urgensi' => $berita,
            ]
        ]);
    }
}
