<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KrsApiController extends Controller
{
    public function index(Request $request)
    {
        $idMk     = $request->filled('id_mata_kuliah') ? (int) $request->query('id_mata_kuliah') : null;
        $semester = $request->query('semester');
        $search   = $request->query('search');

        $row = DB::selectOne(
            'SELECT fn_api_get_krs(?, ?, ?) AS res',
            [$idMk, $semester, $search]
        );

        $payload = json_decode($row->res, true);
        return response()->json($payload, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_mata_kuliah' => 'required|integer',
            'semester'       => 'required|string|max:50',
            'id_mahasiswa'   => 'required|array|min:1',
            'id_mahasiswa.*' => 'integer',
        ]);

        // Konversi array PHP [1, 2, 3] ke format PostgreSQL INT[] "{1,2,3}"
        $pgArray = '{' . implode(',', array_map('intval', $request->id_mahasiswa)) . '}';

        $row = DB::selectOne(
            'SELECT fn_api_create_krs_bulk(?, ?, ?::int[]) AS res',
            [
                (int) $request->id_mata_kuliah,
                $request->semester,
                $pgArray,
            ]
        );

        $payload = json_decode($row->res, true);
        return response()->json($payload, $payload['status'] ? 201 : 422);
    }

    public function update(Request $request, int $id_krs_mahasiswa)
    {
        $request->validate([
            'id_mahasiswa'   => 'required|integer',
            'id_mata_kuliah' => 'required|integer',
            'semester'       => 'required|string|max:50',
        ]);

        $row = DB::selectOne(
            'SELECT fn_api_update_krs(?, ?, ?, ?) AS res',
            [
                $id_krs_mahasiswa,
                (int) $request->id_mahasiswa,
                (int) $request->id_mata_kuliah,
                $request->semester,
            ]
        );

        $payload = json_decode($row->res, true);
        return response()->json($payload, $payload['status'] ? 200 : 422);
    }

    public function destroy(int $id_krs_mahasiswa)
    {
        $row = DB::selectOne('SELECT fn_api_delete_krs(?) AS res', [$id_krs_mahasiswa]);
        $payload = json_decode($row->res, true);

        return response()->json($payload, $payload['status'] ? 200 : 404);
    }
}
