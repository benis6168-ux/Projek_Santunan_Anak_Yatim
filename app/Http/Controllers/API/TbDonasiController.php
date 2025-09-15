<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TbDonasi;

class TbDonasiController extends Controller
{
    public function index()
    {
        return response()->json(TbDonasi::all());
    }

    public function store(Request $request)
    {
        $donasi = TbDonasi::create($request->all());
        return response()->json($donasi,201);
    }

    public function show($id)
    {
        return response()->json(TbDonasi::findOrFail($id));
    }

    public function update(Request $request,$id)
    {
        $donasi = TbDonasi::findOrFail($id);
        $donasi->update($request->all());
        return response()->json($donasi);
    }

    public function destroy($id)
    {
        TbDonasi::findOrFail($id)->delete();
        return response()->json(['message'=>'Deleted successfully']);
    }
}
