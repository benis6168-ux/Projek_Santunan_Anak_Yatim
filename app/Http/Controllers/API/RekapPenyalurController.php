<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RekapPenyalur;
use Illuminate\Support\Facades\Validator;

class RekapPenyalurController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = RekapPenyalur::select(
                'id',
                'id_relawan',
                'tanggal',
                'nama_anak',
                'donasi_masuk',
                'donasi_keluar',
                'nama_penyalur',
                'no_rekening',
                'bukti_tasaruf'
            );

            if ($request->filled('penyalur')) {
                $query->where('id_relawan', $request->penyalur);
            }

            $data = $query->orderBy('tanggal', 'desc')->limit(1000)->get();

            return response()->json([
                'success' => true,
                'message' => 'Data rekap penyaluran berhasil diambil',
                'data'    => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal'       => 'required|date',
            'nama_anak'     => 'required|string|max:255',
            'donasi_masuk'  => 'required|numeric',
            'donasi_keluar' => 'nullable|numeric',
            'nama_penyalur' => 'required|string|max:255',
            'no_rekening'   => 'nullable|string|max:50',
            'bukti_tasaruf' => 'nullable|string',
            'id_admin'      => 'nullable|integer',
            'id_relawan'    => 'nullable|integer',
            'id_user'       => 'nullable|integer',
            'status'        => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $rekap = RekapPenyalur::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Rekap penyaluran berhasil ditambahkan',
            'data'    => $rekap,
        ], 201);
    }

    public function show($id)
    {
        $rekap = RekapPenyalur::find($id);

        if (!$rekap) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $rekap,
        ]);
    }

    public function update(Request $request, $id)
    {
        $rekap = RekapPenyalur::find($id);

        if (!$rekap) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $rekap->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Rekap penyaluran berhasil diperbarui',
            'data'    => $rekap,
        ]);
    }

    public function destroy($id)
    {
        $rekap = RekapPenyalur::find($id);

        if (!$rekap) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $rekap->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rekap penyaluran berhasil dihapus',
        ]);
    }
}
