<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserApiController extends Controller
{
    // GET /api/users?role=dosen&search=budi
    public function index(Request $request)
    {
        $row = DB::selectOne(
            'SELECT fn_api_get_users(?, ?) AS res',
            [$request->query('role'), $request->query('search')]
        );

        $payload = json_decode($row->res, true);
        return response()->json($payload, 200);
    }

    // GET /api/users/{id_user}
    public function show(int $id_user)
    {
        $row = DB::selectOne('SELECT fn_api_get_user_by_id(?) AS res', [$id_user]);
        $payload = json_decode($row->res, true);

        return response()->json($payload, $payload['status'] ? 200 : 404);
    }

    // POST /api/users
    public function store(Request $request)
    {
        $request->validate([
            'nim_nidn'     => 'required|string|max:30',
            'nama_lengkap' => 'required|string|max:100',
            'email'        => 'required|email|max:100',
            'password'     => 'required|string|min:6',
            'role'         => 'required|in:admin,dosen,mahasiswa',
        ]);

        $row = DB::selectOne(
            'SELECT fn_api_create_user(?, ?, ?, ?, ?) AS res',
            [
                $request->nim_nidn,
                $request->nama_lengkap,
                $request->email,
                Hash::make($request->password),
                $request->role,
            ]
        );

        $payload = json_decode($row->res, true);
        return response()->json($payload, $payload['status'] ? 201 : 422);
    }

    // PUT /api/users/{id_user}
    public function update(Request $request, int $id_user)
    {
        $request->validate([
            'nim_nidn'     => 'required|string|max:30',
            'nama_lengkap' => 'required|string|max:100',
            'email'        => 'required|email|max:100',
            'password'     => 'nullable|string|min:6',
            'role'         => 'required|in:admin,dosen,mahasiswa',
            'is_active'    => 'required|boolean',
            'reset_device' => 'nullable|boolean',
        ]);

        $hashedPassword = $request->filled('password') ? Hash::make($request->password) : null;

        $row = DB::selectOne(
            'SELECT fn_api_update_user(?, ?, ?, ?, ?, ?, ?, ?) AS res',
            [
                $id_user,
                $request->nim_nidn,
                $request->nama_lengkap,
                $request->email,
                $hashedPassword,
                $request->role,
                (bool) $request->is_active,
                (bool) $request->input('reset_device', false),
            ]
        );

        $payload = json_decode($row->res, true);
        return response()->json($payload, $payload['status'] ? 200 : 422);
    }

    // DELETE /api/users/{id_user}
    public function destroy(int $id_user)
    {
        $row = DB::selectOne('SELECT fn_api_delete_user(?) AS res', [$id_user]);
        $payload = json_decode($row->res, true);

        return response()->json($payload, $payload['status'] ? 200 : 404);
    }
}
