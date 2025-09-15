<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\TabelRelawan;
use Illuminate\Http\Request;

class TabelRelawanController extends Controller
{
    public function index()
    {
        return response()->json(TabelRelawan::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }
        $relawan = TabelRelawan::create($data);
        return response()->json([
            'message' => 'Relawan berhasil dibuat',
            'data' => $relawan
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $relawan = TabelRelawan::findOrFail($id);
        $before = $relawan->toArray();
        $data = $request->all();
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }
        $relawan->update($data);
        return response()->json([
            'message' => 'Relawan berhasil diupdate',
            'before' => $before,
            'after' => $relawan
        ], 200);
    }

    public function destroy($id)
    {
        $relawan = TabelRelawan::findOrFail($id);
        $relawan->delete();
        return response()->json([
            'message' => 'Relawan berhasil dihapus'
        ], 200);
    }
}
