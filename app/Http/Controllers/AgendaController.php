<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agenda;

class AgendaController extends Controller
{
    public function index()
    {
        return response()->json(Agenda::all());
    }

    public function show($id)
    {
        $agenda = Agenda::find($id);
        if (!$agenda) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json($agenda);
    }

    public function store(Request $request)
    {
    $data = $request->all();

    if ($request->has('is_done')) {
        // ubah string "true"/"false"/"1"/"0" jadi boolean
        $data['is_done'] = filter_var($request->is_done, FILTER_VALIDATE_BOOLEAN);
    }

    $agenda = Agenda::create($data);
    return response()->json($agenda, 201);
    }

    public function update(Request $request, $id)
    {
    $agenda = Agenda::find($id);
    if (!$agenda) {
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    $data = $request->all();

    if ($request->has('is_done')) {
        // supaya tidak error walaupun Postman kirim "true"
        $data['is_done'] = filter_var($request->is_done, FILTER_VALIDATE_BOOLEAN);
    }

    $agenda->update($data);
    return response()->json($agenda);
    }

    public function destroy($id)
    {
        $agenda = Agenda::find($id);
        if (!$agenda) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        $agenda->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
