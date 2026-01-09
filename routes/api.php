<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\JenisSuratController;
use App\Http\Controllers\Api\AdminConfigController;

Route::get('/test', function () {
    return response()->json(['message' => 'API Works!']);
});




Route::get('surat-masuk', [SuratMasukController::class, 'index']);
Route::get('surat-masuk/nomor-terbaru', [SuratMasukController::class, 'nomorTerbaru']);
Route::post('surat-masuk', [SuratMasukController::class, 'store']);
Route::get('surat-masuk/{id}', [SuratMasukController::class, 'show']);

Route::put('surat-masuk/{id}', [SuratMasukController::class, 'update']);
Route::post('surat-masuk/{id}', [SuratMasukController::class, 'update']);

Route::delete('surat-masuk/{id}', [SuratMasukController::class, 'destroy']);

// Departemen 
Route::get('departement', [DepartementController::class, 'index']);
Route::post('departement', [DepartementController::class, 'store']);
Route::put('departement/{id}', [DepartementController::class, 'update']);
Route::post('departement/{id}', [DepartementController::class, 'update']);
Route::delete('departement/{id}', [DepartementController::class, 'destroy']);

// Jenis Surat 
Route::get('jenissurat', [JenisSuratController::class, 'index']);
Route::post('jenissurat', [JenisSuratController::class, 'store']);
Route::put('jenissurat/{id}', [JenisSuratController::class, 'update']);
Route::post('jenissurat/{id}', [JenisSuratController::class, 'update']);
Route::delete('jenissurat/{id}', [JenisSuratController::class, 'destroy']);

//pw admin
Route::post('/admin_config/verify', [AdminConfigController::class, 'verify']);
Route::post('/admin_config/update-password', [AdminConfigController::class, 'updatePassword']);
// pw user biasa
Route::prefix('admin-config')->group(function () {
Route::post('/verify', [AdminConfigController::class, 'verify']);
Route::post('/verify-edit', [AdminConfigController::class, 'verifyEdit']);
Route::post('/update-password', [AdminConfigController::class, 'updatePassword']);
});