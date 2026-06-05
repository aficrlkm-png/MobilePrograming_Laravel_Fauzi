<?php

use App\Http\Controllers\API\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route cek login user menggunakan Sanctum
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Contoh 1: Langsung mengembalikan teks/json (Akses lewat: http://127.0.0.1:8000/api/check)
Route::get('/check', function () {
    return response()->json([
        'success' => true,
        'message' => 'API siap digunakan!'
    ], 200);
});

// Route Custom & manual override untuk Product (Ditaruh di atas Resource agar aman)
Route::get('products/{id}', [ProductController::class, 'show']);
Route::delete('products/{id}', [ProductController::class, 'destroy']);
Route::post('products/{id}/reduce-stock', [ProductController::class, 'reduceStock']);
Route::post('products/{id}/upload-image', [ProductController::class, 'uploadImage']);

// Route API Product menggunakan resource (kecuali destroy & show yang sudah di-override di atas)
Route::apiResource('products', ProductController::class)->except([
    'destroy', 'show'
]);