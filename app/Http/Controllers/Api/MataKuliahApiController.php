<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MataKuliahApiController extends Controller
{
    public function index(Request $request)
    {
        $semester = $request->filled('semester') ? (int) $request->query('semester') : null;
        $search   = $request->query('search');

        $row = DB::selectOne(
            'SELECT fn_api_get_mata_kuliah(?, ?) AS res',
            [$semester, $search]
        );

        $payload = json_decode($row->res, true);
        return response()->json($payload, 200);
    }

    public function show(int $id_mata_kuliah)
    {
        $row = DB::selectOne('SELECT fn_api_get_mata_kuliah_by_id(?) AS res', [$id_mata_kuliah]);
        $payload = json_decode($row->res, true);

        return response()->json($payload, $payload['status'] ? 200 : 404);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mk'  => 'required|string|max:20',
            'nama_mk'  => 'required|string|max:150',
            'sks'      => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'id_dosen' => 'nullable|integer',
        ]);

        $idDosen = $request->filled('id_dosen') ? (int) $request->id_dosen : null;

        $row = DB::selectOne(
            'SELECT fn_api_create_mata_kuliah(?, ?, ?, ?, ?) AS res',
            [
                $request->kode_mk,
                $request->nama_mk,
                (int) $request->sks,
                (int) $request->semester,
                $idDosen,
            ]
        );

        $payload = json_decode($row->res, true);
        return response()->json($payload, $payload['status'] ? 201 : 422);
    }

    public function update(Request $request, int $id_mata_kuliah)
    {
        $request->validate([
            'kode_mk'   => 'required|string|max:20',
            'nama_mk'   => 'required|string|max:150',
            'sks'       => 'required|integer|min:1|max:6',
            'semester'  => 'required|integer|min:1|max:8',
            'id_dosen'  => 'nullable|integer',
            'is_active' => 'required|boolean',
        ]);

        $idDosen = $request->filled('id_dosen') ? (int) $request->id_dosen : null;

        $row = DB::selectOne(
            'SELECT fn_api_update_mata_kuliah(?, ?, ?, ?, ?, ?, ?) AS res',
            [
                $id_mata_kuliah,
                $request->kode_mk,
                $request->nama_mk,
                (int) $request->sks,
                (int) $request->semester,
                $idDosen,
                (bool) $request->is_active,
            ]
        );

        $payload = json_decode($row->res, true);
        return response()->json($payload, $payload['status'] ? 200 : 422);
    }

    public function destroy(int $id_mata_kuliah)
    {
        $row = DB::selectOne('SELECT fn_api_delete_mata_kuliah(?) AS res', [$id_mata_kuliah]);
        $payload = json_decode($row->res, true);

        return response()->json($payload, $payload['status'] ? 200 : 404);
    }
}
