<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataAnak;
use App\Models\TbDonasi;
use App\Models\TabelUser;

class DashboardRelawanController extends Controller
{
    public function index()
    {
        $jumlahAnak = DataAnak::count();
        $totalDonasi = TbDonasi::sum('nominal');
        $penyalurAktif = TabelUser::count();

        return response()->json([
            'jumlah_anak' => $jumlahAnak,
            'total_donasi' => $totalDonasi,
            'jumlah_penyalur' => $penyalurAktif,
        ]);
    }
}
