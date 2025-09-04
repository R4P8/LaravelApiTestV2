<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PembayaranController;
use App\Http\Controllers\Api\KamarKosController;
use App\Http\Controllers\Api\TipeKosanController;
use App\Http\Controllers\Api\FasilitasController;
use App\Http\Controllers\Api\KamarFasilitasController;
use App\Http\Controllers\Api\AdminController;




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

Route::prefix('customer')->group(function () {
    Route::post('/register', [CustomerAuthController::class, 'register']);
    Route::post('/login', [CustomerAuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [CustomerAuthController::class, 'logout']);
        Route::get('/profile', [CustomerAuthController::class, 'profile']);
    });
});

Route::post('/admin/register', [AdminController::class, 'register']);
Route::post('/admin/login', [AdminController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/admin/profile', [AdminController::class, 'profile']);
    Route::post('/admin/logout', [AdminController::class, 'logout']);

    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('kamar-kos', KamarKosController::class);
    Route::apiResource('tipe-kos', TipeKosanController::class);
    Route::apiResource('fasilitas', FasilitasController::class);
    Route::apiResource('kamar-fasilitas', KamarFasilitasController::class);
    Route::apiResource('bookings', BookingController::class);
    Route::apiResource('pembayarans', PembayaranController::class);
});


Route::middleware('auth:sanctum')->prefix('bookings')->group(function () {
    Route::get('/', [BookingController::class, 'index']);       // List booking customer
    Route::post('/', [BookingController::class, 'store']);      // Buat booking
    Route::get('/{id}', [BookingController::class, 'show']);    // Detail booking
    Route::put('/{id}/cancel', [BookingController::class, 'cancel']); // Cancel booking
});

Route::middleware('auth:sanctum')->prefix('pembayaran')->group(function () {
    Route::get('/', [PembayaranController::class, 'index']);       // list pembayaran customer
    Route::post('/', [PembayaranController::class, 'store']);      // buat pembayaran
    Route::get('/{id}', [PembayaranController::class, 'show']);    // detail pembayaran
});

Route::middleware(['auth:sanctum', 'isAdmin'])->group(function () {
    Route::put('/pembayaran/{id}/status', [PembayaranController::class, 'updateStatus']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/kamar', [KamarKosController::class, 'index']);   // list kamar
    Route::get('/kamar/{id}', [KamarKosController::class, 'show']); // detail kamar
});

Route::middleware(['auth:sanctum', 'isAdmin'])->group(function () {
    Route::post('/kamar', [KamarKosController::class, 'store']);
    Route::put('/kamar/{id}', [KamarKosController::class, 'update']);
    Route::delete('/kamar/{id}', [KamarKosController::class, 'destroy']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/tipe-kosan', [TipeKosanController::class, 'index']);
    Route::get('/tipe-kosan/{id}', [TipeKosanController::class, 'show']);
});

Route::middleware(['auth:sanctum', 'isAdmin'])->group(function () {
    Route::post('/tipe-kosan', [TipeKosanController::class, 'store']);
    Route::put('/tipe-kosan/{id}', [TipeKosanController::class, 'update']);
    Route::delete('/tipe-kosan/{id}', [TipeKosanController::class, 'destroy']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/fasilitas', [FasilitasController::class, 'index']);
    Route::get('/fasilitas/{id}', [FasilitasController::class, 'show']);
});

Route::middleware(['auth:sanctum', 'isAdmin'])->group(function () {
    Route::post('/fasilitas', [FasilitasController::class, 'store']);
    Route::put('/fasilitas/{id}', [FasilitasController::class, 'update']);
    Route::delete('/fasilitas/{id}', [FasilitasController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'isAdmin'])->prefix('kamar')->group(function () {
    Route::get('{kamarId}/fasilitas', [KamarFasilitasController::class, 'index']);
    Route::post('{kamarId}/fasilitas', [KamarFasilitasController::class, 'store']);
    Route::delete('{kamarId}/fasilitas/{fasilitasId}', [KamarFasilitasController::class, 'destroy']);
});