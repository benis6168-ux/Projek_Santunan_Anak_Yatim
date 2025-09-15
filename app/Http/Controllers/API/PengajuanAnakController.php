<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PengajuanAnak;

class PengajuanAnakController extends Controller
{
    public function index()
    {
        return response()->json(PengajuanAnak::all());
    }

    public function store(Request $request)
    {
        $pengajuan = PengajuanAnak::create($request->all());
        return response()->json($pengajuan,201);
    }

    public function show($id)
    {
        return response()->json(PengajuanAnak::findOrFail($id));
    }

    public function update(Request $request,$id)
    {
        $pengajuan = PengajuanAnak::findOrFail($id);
        $pengajuan->update($request->all());
        return response()->json($pengajuan);
    }

    public function destroy($id)
    {
        PengajuanAnak::findOrFail($id)->delete();
        return response()->json(['message'=>'Deleted successfully']);
    }
}
