<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UploadArtikel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Exception;

class UploadArtikelController extends Controller
{
    public function index()
    {
        try {
            $artikel = UploadArtikel::with(['admin', 'komentar.user'])
                ->latest()
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'jenis' => $item->jenis,
                        'judul' => $item->judul,
                        'deskripsi' => $item->deskripsi,
                        'foto' => $item->foto ? asset('storage/'.$item->foto) : null,
                        'tanggal' => $item->tanggal,
                        'dana_terkumpul' => $item->dana_terkumpul ?? 0,
                        'target_dana' => $item->target_dana ?? 0,
                        'penulis' => $item->admin ? $item->admin->name : 'Tidak diketahui',
                        'komentar' => $item->komentar->map(function($kom) {
                            return [
                                'id' => $kom->id,
                                'text' => $kom->text,
                                'tanggal' => $kom->tanggal,
                                'user' => $kom->user ? ['id' => $kom->user->id_user, 'name' => $kom->user->name] : ['id'=>null,'name'=>'Anonim']
                            ];
                        })
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Daftar artikel',
                'data'    => $artikel
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function showWithComments($id)
    {
        try {
            $artikel = UploadArtikel::with(['admin', 'komentar.user'])->find($id);

            if (!$artikel) {
                return response()->json([
                    'success' => false,
                    'message' => 'Artikel tidak ditemukan'
                ], 404);
            }

            $artikelData = [
                'id' => $artikel->id,
                'jenis' => $artikel->jenis,
                'judul' => $artikel->judul,
                'deskripsi' => $artikel->deskripsi,
                'foto' => $artikel->foto ? asset('storage/'.$artikel->foto) : null,
                'tanggal' => $artikel->tanggal,
                'dana_terkumpul' => $artikel->dana_terkumpul ?? 0,
                'target_dana' => $artikel->target_dana ?? 0,
                'penulis' => $artikel->admin ? $artikel->admin->name : 'Tidak diketahui',
            ];

            $komentarData = $artikel->komentar->map(function($kom) {
                return [
                    'id' => $kom->id,
                    'text' => $kom->text,
                    'tanggal' => $kom->tanggal,
                    'user' => $kom->user ? ['id' => $kom->user->id_user, 'name' => $kom->user->name] : ['id'=>null,'name'=>'Anonim']
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Detail artikel + komentar',
                'artikel' => $artikelData,
                'komentar' => $komentarData
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'jenis'        => 'required|in:umum,urgensi',
                'judul'        => 'required|string|max:255',
                'deskripsi'    => 'required|string',
                'target_dana'  => 'nullable|numeric',
                'foto'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $validated = $validator->validated();

            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('artikel', 'public');
                $validated['foto'] = $path;
            }

            $validated['tanggal'] = now();
            $validated['dana_terkumpul'] = 0;

            $artikel = UploadArtikel::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'data'    => $artikel
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan artikel: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $artikel = UploadArtikel::find($id);

            if (!$artikel) {
                return response()->json([
                    'success' => false,
                    'message' => 'Artikel tidak ditemukan'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'jenis'          => 'sometimes|in:umum,urgensi',
                'judul'          => 'sometimes|string|max:255',
                'deskripsi'      => 'sometimes|string',
                'tanggal'        => 'sometimes|date',
                'dana_terkumpul' => 'nullable|numeric',
                'target_dana'    => 'nullable|numeric',
                'foto'           => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $validated = $validator->validated();

            $artikel->update($validated);

            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('artikel','public');
                $artikel->foto = $path;
                $artikel->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Artikel berhasil diperbarui',
                'data'    => $artikel
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update artikel: ' . $e->getMessage()
            ], 500);
        }
    }

public function destroy($id)
{
    try {
        $artikel = UploadArtikel::find($id);

        if (!$artikel) {
            return response()->json([
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ], 404);
        }

        if ($artikel->foto && Storage::disk('public')->exists($artikel->foto)) {
            Storage::disk('public')->delete($artikel->foto);
        }


        $artikel->delete();

        return response()->json([
            'success' => true,
            'message' => 'Artikel berhasil dihapus'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal menghapus artikel: ' . $e->getMessage()
        ], 500);
    }
}

}
