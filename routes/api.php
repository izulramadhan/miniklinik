<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua route di sini otomatis diberi prefix /api dan middleware 'api'.
|
| Tugas kandidat: tambahkan endpoint REST di sini.
| Contoh yang diharapkan:
|   GET  /api/pasien/{id}/kunjungan  → daftar kunjungan pasien
|   POST /api/pasien/{id}/kunjungan  → tambah kunjungan
*/

Route::get('/pasien/{id}/kunjungan', function ($id): JsonResponse {
    $kunjungan = DB::table('kunjungan')
        ->where('id', $id)
        ->orderByDesc('created_at')
        ->get();

    return $kunjungan->isEmpty()
        ? response()->json(['message' => 'Kunjungan tidak ditemukan.'], 404)
        : response()->json(['data' => $kunjungan]);
});
