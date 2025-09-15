<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaporanDonasi;

class LaporanDonasiController extends Controller
{
    public function index()
    {
        // Ambil semua record
        $laporan = LaporanDonasi::all();

        if ($laporan->isEmpty()) {
            return response()->json([
                'totalDonasi' => 0,
                'jumlahAnak' => 0,
                'jumlahPenyalur' => 0,
                'grafikDonasi' => []
            ]);
        }

        // Total keseluruhan
        $totalDonasi = $laporan->sum(fn($item) => (float) $item->total_donasi);
        $jumlahAnak = $laporan->sum('jumlah_anak');
        $jumlahPenyalur = $laporan->sum('jumlah_penyalur');

        // Grafik per bulan
        $grafik = $laporan
            ->groupBy(fn($item) => date('m', strtotime($item->created_at))) // grup berdasarkan bulan
            ->map(function($items, $bulan) {
                return [
                    'bulan' => date('M', mktime(0, 0, 0, $bulan, 1)),
                    'donasi' => $items->sum(fn($i) => (float) $i->total_donasi),
                ];
            })
            ->sortBy(fn($item) => strtotime($item['bulan']))
            ->values(); // reset key array

        return response()->json([
            'totalDonasi' => $totalDonasi,
            'jumlahAnak' => $jumlahAnak,
            'jumlahPenyalur' => $jumlahPenyalur,
            'grafikDonasi' => $grafik,
        ]);
    }

    public function store(Request $request)
    {
        $laporan = LaporanDonasi::create($request->all());
        return response()->json($laporan,201);
    }

    public function show($id)
    {
        return response()->json(LaporanDonasi::findOrFail($id));
    }

    public function update(Request $request,$id)
    {
        $laporan = LaporanDonasi::findOrFail($id);
        $laporan->update($request->all());
        return response()->json($laporan);
    }

    public function destroy($id)
    {
        LaporanDonasi::findOrFail($id)->delete();
        return response()->json(['message'=>'Deleted successfully']);
    }
}
