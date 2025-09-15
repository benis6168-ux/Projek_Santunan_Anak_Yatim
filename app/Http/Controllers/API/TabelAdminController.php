<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\TabelAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TabelAdminController extends Controller
{
    public function index()
    {
        $admins = TabelAdmin::select('id','username','email','status','terakhir_login','foto_profil')
            ->get()
            ->map(function ($admin) {
                if ($admin->terakhir_login) {
                    $lastLogin = \Carbon\Carbon::parse($admin->terakhir_login);
                    if ($lastLogin->diffInMinutes(now()) > 5) {
                        $admin->status = 'nonaktif';
                    }
                } else {
                    $admin->status = 'nonaktif';
                }

                if (!$admin->foto_profil) {
                    $admin->foto_profil = '/images/default-avatar.png';
                }

                return $admin;
            });

        return response()->json([
            'data' => $admins
        ]);
    }

    public function show($id)
    {
        $admin = TabelAdmin::findOrFail($id);
        $admin->status = $admin->status ?? 'nonaktif';

        if (!$admin->foto_profil) {
            $admin->foto_profil = '/images/default-avatar.png';
        }

        return response()->json($admin);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|unique:tabel_admin,username',
            'password' => 'required|string|min:6',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['status'] = 'nonaktif';

        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin'), $filename);
            $validated['foto_profil'] = '/uploads/admin/' . $filename;
        }

        $admin = TabelAdmin::create($validated);

        return response()->json([
            'message' => 'Admin berhasil dibuat',
            'data' => $admin
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $admin = TabelAdmin::findOrFail($id);

        $validated = $request->validate([
            'username' => 'sometimes|string|unique:tabel_admin,username,' . $id . ',id',
            'password' => 'nullable|string|min:6',
            'status'   => 'nullable|string|in:aktif,nonaktif',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin'), $filename);
            $validated['foto_profil'] = '/uploads/admin/' . $filename;
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $before = $admin->toArray();
        $admin->update($validated);

        return response()->json([
            'message' => 'Admin berhasil diupdate',
            'before' => $before,
            'after' => $admin
        ]);
    }

    public function destroy($id)
    {
        $admin = TabelAdmin::findOrFail($id);
        $admin->delete();

        return response()->json([
            'message' => 'Admin berhasil dihapus'
        ]);
    }
}
