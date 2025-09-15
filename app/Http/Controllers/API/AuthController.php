<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\TabelAdmin;
use App\Models\TabelUser;
use App\Models\TabelRelawan;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = TabelAdmin::where('email', $request->email)->first()
            ?? TabelRelawan::where('email', $request->email)->first()
            ?? TabelUser::where('email', $request->email)->first();

        if (!$user || !isset($user->password) || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Email atau password salah'], 401);
        }

        if ($user instanceof TabelAdmin) {
            $role = 'admin';
            $user->status = 'aktif';
            $user->terakhir_login = now();
            $user->save();
        } elseif ($user instanceof TabelRelawan) {
            $role = 'relawan';
        } else {
            $role = 'user';
        }

        $token = JWTAuth::claims([
            'role'  => $role,
            'id'    => $this->getUserId($user, $role),
            'table' => $this->getTableName($role)
        ])->fromUser($user);

        return response()->json([
            'token'       => $token,
            'token_type'  => 'bearer',
            'expires_in'  => JWTAuth::factory()->getTTL() * 60,
            'role'        => $role,
            'user'        => $user
        ]);
    }

    public function logout()
    {
        try {
            $payload = JWTAuth::parseToken()->getPayload();
            JWTAuth::invalidate(JWTAuth::getToken());
            return response()->json(['message' => 'Successfully logged out']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Token invalid atau sudah logout'], 401);
        }
    }

    public function me()
    {
        try {
            $payload = JWTAuth::parseToken()->getPayload();
            $role  = $payload->get('role');
            $id    = $payload->get('id');

            if ($role === 'admin') {
                $user = TabelAdmin::find($id);
            } elseif ($role === 'relawan') {
                $user = TabelRelawan::where('id_user', $id)->first();
            } else {
                $user = TabelUser::find($id);
            }

            return response()->json([
                'user'  => $user,
                'role'  => $role,
                'table' => $payload->get('table')
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Token invalid atau user tidak ditemukan'], 401);
        }
    }

    public function refresh()
    {
        try {
            $newToken = JWTAuth::refresh(JWTAuth::getToken());
            return response()->json([
                'access_token' => $newToken,
                'token_type'   => 'bearer',
                'expires_in'   => JWTAuth::factory()->getTTL() * 60,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Token invalid atau sudah kadaluarsa'], 401);
        }
    }

    private function getUserId($user, $role)
    {
        return $role === 'admin' ? $user->id
             : ($role === 'relawan' ? $user->id_relawan
             : $user->id_user);
    }

    private function getTableName($role)
    {
        return $role === 'admin' ? 'tabel_admin'
             : ($role === 'relawan' ? 'tabel_relawan'
             : 'tabel_user');
    }
}
