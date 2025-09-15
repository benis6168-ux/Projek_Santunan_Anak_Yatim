<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notifikasi;

class NotifikasiController extends Controller
{
    public function index()
    {
        return response()->json(Notifikasi::all());
    }

    public function store(Request $request)
    {
        $notif = Notifikasi::create($request->all());
        return response()->json($notif,201);
    }

    public function show($id)
    {
        return response()->json(Notifikasi::findOrFail($id));
    }

    public function update(Request $request,$id)
    {
        $notif = Notifikasi::findOrFail($id);
        $notif->update($request->all());
        return response()->json($notif);
    }

    public function destroy($id)
    {
        Notifikasi::findOrFail($id)->delete();
        return response()->json(['message'=>'Deleted successfully']);
    }
}
