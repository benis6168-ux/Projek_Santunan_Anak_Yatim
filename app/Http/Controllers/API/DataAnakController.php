<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataAnak;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class DataAnakController extends Controller
{
    public function index()
    {
        $data = DataAnak::all();

        return response()->json([
            'success' => true,
            'message' => 'List Data Anak',
            'data' => $data
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'tempat_tanggallahir' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nama_wali' => 'required|string|max:255',
            'status' => 'nullable|string|in:Aktif,Tidak Aktif',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();
        $data = $this->setStatusByAge($data);
        $anak = DataAnak::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Data anak berhasil ditambahkan',
            'data' => $anak
        ], 201);
    }

    public function show($id)
    {
        $anak = DataAnak::find($id);

        if (!$anak) {
            return response()->json([
                'success' => false,
                'message' => 'Data anak tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail Data Anak',
            'data' => $anak
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $anak = DataAnak::find($id);

        if (!$anak) {
            return response()->json([
                'success' => false,
                'message' => 'Data anak tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'tempat_tanggallahir' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nama_wali' => 'required|string|max:255',
            'status' => 'nullable|string|in:Aktif,Tidak Aktif',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();
        $data = $this->setStatusByAge($data);
        $anak->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Data anak berhasil diperbarui',
            'data' => $anak
        ], 200);
    }

    public function destroy($id)
    {
        $anak = DataAnak::find($id);

        if (!$anak) {
            return response()->json([
                'success' => false,
                'message' => 'Data anak tidak ditemukan',
            ], 404);
        }

        $anak->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data anak berhasil dihapus'
        ], 200);
    }

    private function setStatusByAge(array $data): array
    {
        $parts = explode(',', $data['tempat_tanggallahir']);
        if (isset($parts[1])) {
            $tanggal = trim($parts[1]);
            $umur = Carbon::parse($tanggal)->age;

            if (!isset($data['status']) || empty($data['status'])) {
                $data['status'] = $umur >= 15 ? 'Tidak Aktif' : 'Aktif';
            }
        } else {
            if (!isset($data['status']) || empty($data['status'])) {
                $data['status'] = 'Aktif';
            }
        }

        return $data;
    }
}
