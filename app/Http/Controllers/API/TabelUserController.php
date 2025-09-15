<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\TabelUser;
use Illuminate\Http\Request;

class TabelUserController extends Controller
{
    public function index()
    {
        return response()->json(TabelUser::all());
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }
        $user = TabelUser::create($data);
        return response()->json([
            'message' => 'User berhasil dibuat',
            'data'    => $user
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $user = TabelUser::findOrFail($id);
        $before = $user->toArray();
        $data = $request->all();
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }
        $user->update($data);
        return response()->json([
            'message' => 'User berhasil diupdate',
            'before'  => $before,
            'after'   => $user
        ]);
    }

    public function destroy($id)
    {
        $user = TabelUser::findOrFail($id);
        $user->delete();
        return response()->json([
            'message' => 'User berhasil dihapus'
        ]);
    }
}
