<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dokumentasi;

class DokumentasiController extends Controller
{
    public function index()
    {
        return response()->json(Dokumentasi::all());
    }

    public function store(Request $request)
    {
        $dok = Dokumentasi::create($request->all());
        return response()->json($dok,201);
    }

    public function show($id)
    {
        return response()->json(Dokumentasi::findOrFail($id));
    }

    public function update(Request $request,$id)
    {
        $dok = Dokumentasi::findOrFail($id);
        $dok->update($request->all());
        return response()->json($dok);
    }

    public function destroy($id)
    {
        Dokumentasi::findOrFail($id)->delete();
        return response()->json(['message'=>'Deleted successfully']);
    }
}
