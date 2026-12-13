<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\MataKuliahApiController;
use App\Http\Controllers\Api\KrsApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('users')->group(function () {
    Route::get('/', [UserApiController::class, 'index']);
    Route::get('/{id_users}', [UserApiController::class, 'show']);
    Route::post('/', [UserApiController::class, 'store']);
    Route::put('/{id_users}', [UserApiController::class, 'update']);
    Route::delete('/{id_users}', [UserApiController::class, 'destroy']);
});

Route::prefix('mata-kuliah')->group(function () {
    Route::get('/', [MataKuliahApiController::class, 'index']);
    Route::get('/{id_mk}', [MataKuliahApiController::class, 'show']);
    Route::post('/', [MataKuliahApiController::class, 'store']);
    Route::put('/{id_mk}', [MataKuliahApiController::class, 'update']);
    Route::delete('/{id_mk}', [MataKuliahApiController::class, 'destroy']);
});

Route::prefix('krs')->group(function () {
    Route::get('/', [KrsApiController::class, 'index']);
    Route::post('/', [KrsApiController::class, 'store']);
    Route::put('/{id_krs_mahasiswa}', [KrsApiController::class, 'update']);
    Route::delete('/{id_krs_mahasiswa}', [KrsApiController::class, 'destroy']);
});
