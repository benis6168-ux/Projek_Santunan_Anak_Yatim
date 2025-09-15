<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KomentarArtikel;

class KomentarArtikelController extends Controller
{
    public function index()
    {
        $komentar = KomentarArtikel::all();
        return response()->json([
            'success' => true,
            'message' => 'List komentar artikel',
            'data' => $komentar
        ]);
    }

    public function store(Request $request)
    {
        $komentar = KomentarArtikel::create($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil ditambahkan',
            'data' => $komentar
        ], 201);
    }

    public function show($id)
    {
        $komentar = KomentarArtikel::findOrFail($id);
        return response()->json([
            'success' => true,
            'message' => 'Detail komentar artikel',
            'data' => $komentar
        ]);
    }

    public function update(Request $request, $id)
    {
        $komentar = KomentarArtikel::findOrFail($id);
        $komentar->update($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil diupdate',
            'data' => $komentar
        ]);
    }

    public function destroy($id)
    {
        KomentarArtikel::findOrFail($id)->delete();
        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil dihapus'
        ]);
    }
}
