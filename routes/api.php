<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KostApiController;
use App\Http\Controllers\Api\KategoriApiController;
use App\Http\Controllers\Api\WilayahApiController;
use App\Http\Controllers\Api\BookingApiController;
use App\Http\Controllers\Api\PembayaranApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\RecommendationApiController;
use App\Http\Controllers\Api\OwnerKostController;
use App\Http\Controllers\Api\OwnerBookingController;
use App\Http\Controllers\Api\LaporanKendalaController;

/*
|--------------------------------------------------------------------------
| AUTH & USER
|--------------------------------------------------------------------------
*/
Route::post('/register',        [AuthController::class, 'register']);
Route::post('/login',           [AuthController::class, 'login']);

// Fetch user by id (owner & backward compat)
Route::get('/user/{id}',        [AuthController::class, 'show']);
Route::post('/user/{id}',       [AuthController::class, 'update']);
Route::delete('/user/{id}',     [AuthController::class, 'destroy']);

// Profile penyewa (dipakai flutter penyewa)
Route::get('/profile',          [AuthController::class, 'getProfile']);
Route::post('/profile/update',  [AuthController::class, 'updateProfile']);
Route::post('/change-password', [AuthController::class, 'changePassword']);

/*
|--------------------------------------------------------------------------
| KOST
|--------------------------------------------------------------------------
*/
Route::get('/kost',      [KostApiController::class, 'index']);
Route::get('/kost/{id}', [KostApiController::class, 'show']);

/*
|--------------------------------------------------------------------------
| KATEGORI & WILAYAH
|--------------------------------------------------------------------------
*/
Route::get('/kategori', [KategoriApiController::class, 'index']);
Route::get('/wilayah',  [WilayahApiController::class, 'index']);

/*
|--------------------------------------------------------------------------
| BOOKING
|--------------------------------------------------------------------------
*/
Route::get('/booking',                     [BookingApiController::class, 'index']);
Route::post('/booking',                    [BookingApiController::class, 'store']);
Route::get('/booking/{id}',               [BookingApiController::class, 'show']);
Route::put('/booking/{id}/status',        [BookingApiController::class, 'updateStatus']);
Route::post('/booking/{id}/upload-bukti', [BookingApiController::class, 'uploadBukti']);

/*
|--------------------------------------------------------------------------
| PEMBAYARAN
|--------------------------------------------------------------------------
*/
Route::get('/pembayaran',                      [PembayaranApiController::class, 'index']);
Route::post('/pembayaran',                     [PembayaranApiController::class, 'store']);
Route::get('/pembayaran/{id}',                [PembayaranApiController::class, 'show']);
Route::post('/pembayaran/{id}/bukti',         [PembayaranApiController::class, 'uploadBukti']);
Route::put('/pembayaran/{id}/verifikasi',     [PembayaranApiController::class, 'verifikasi']);

/*
|--------------------------------------------------------------------------
| NOTIFIKASI
|--------------------------------------------------------------------------
*/
Route::get('/notifikasi',           [NotificationApiController::class, 'index']);
Route::post('/notifikasi/read-all', [NotificationApiController::class, 'markAllRead']);
Route::put('/notifikasi/{id}/read', [NotificationApiController::class, 'markRead']);

/*
|--------------------------------------------------------------------------
| AI RECOMMENDATION
|--------------------------------------------------------------------------
*/
Route::post('/recommendation', [RecommendationApiController::class, 'recommend']);

/*
|--------------------------------------------------------------------------
| LAPORAN KENDALA
|--------------------------------------------------------------------------
*/
Route::post('/laporan',              [LaporanKendalaController::class, 'store']);
Route::get('/laporan/penyewa',       [LaporanKendalaController::class, 'indexPenyewa']);
Route::get('/laporan/owner',         [LaporanKendalaController::class, 'indexOwner']);
Route::post('/laporan/{id}/status',  [LaporanKendalaController::class, 'updateStatus']);

/*
|--------------------------------------------------------------------------
| OWNER (Kelola Kost & Booking)
|--------------------------------------------------------------------------
*/
Route::prefix('owner')->group(function () {
    // Kost
    Route::get('/kost',         [OwnerKostController::class, 'index']);
    Route::post('/kost',        [OwnerKostController::class, 'store']);
    Route::match(['post', 'put'], '/kost/{id}', [OwnerKostController::class, 'update']); // POST karena multipart
    Route::delete('/kost/{id}', [OwnerKostController::class, 'destroy']);

    // Booking
    Route::get('/booking',                 [OwnerBookingController::class, 'index']);
    Route::post('/booking/{id}/approve',   [OwnerBookingController::class, 'approve']);
    Route::post('/booking/{id}/reject',    [OwnerBookingController::class, 'reject']);
});
