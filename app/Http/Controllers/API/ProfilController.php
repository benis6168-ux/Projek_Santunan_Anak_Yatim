<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TabelAdmin;
use App\Models\TabelRelawan;
use App\Models\TabelUser;

class ProfilController extends Controller
{
    public function index($role)
    {
        $models = [
            'admin' => TabelAdmin::class,
            'relawan' => TabelRelawan::class,
            'user' => TabelUser::class,
        ];

        if (!isset($models[$role])) {
            return response()->json(['message' => 'Role tidak valid'], 400);
        }

        $list = $models[$role]::all()->map(function($item){
            $item->foto_profil_url = $item->foto_profil ? asset('storage/' . $item->foto_profil) : null;
            $item->password = '';
            return $item;
        });

        return response()->json($list, 200);
    }

    public function show(Request $request, $role, $id)
    {
        $profil = $this->getModel($role)::find($id);

        if (!$profil) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $profil->foto_profil_url = $profil->foto_profil ? asset('storage/' . $profil->foto_profil) : null;

        if ($role === 'admin') {
            $profil->password_plain = $profil->password;
        } else {
            $profil->password_plain = ''; 
        }

        return response()->json($profil, 200);
    }


    public function update(Request $request, $role, $id)
    {
        $profil = $this->getModel($role)::find($id);

        if (!$profil) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $data = $request->only(['foto_profil', 'username', 'email', 'password', 'status']);

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $path = $file->store($role, 'public');
            $data['foto_profil'] = $path;
        }

        $profil->update($data);

        $profil->foto_profil_url = $profil->foto_profil ? asset('storage/' . $profil->foto_profil) : null;
        $profil->password = '';

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'data' => $profil
        ], 200);
    }

    private function getModel($role)
    {
        $models = [
            'admin' => TabelAdmin::class,
            'relawan' => TabelRelawan::class,
            'user' => TabelUser::class,
        ];

        return $models[$role] ?? null;
    }
}
