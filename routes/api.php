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

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::post('/register',        [AuthController::class, 'register']);
Route::post('/login',           [AuthController::class, 'login']);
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
| KATEGORI
|--------------------------------------------------------------------------
*/
Route::get('/kategori', [KategoriApiController::class, 'index']);

/*
|--------------------------------------------------------------------------
| WILAYAH
|--------------------------------------------------------------------------
*/
Route::get('/wilayah', [WilayahApiController::class, 'index']);

/*
|--------------------------------------------------------------------------
| BOOKING
|--------------------------------------------------------------------------
*/
Route::get('/booking',             [BookingApiController::class, 'index']);
Route::post('/booking',            [BookingApiController::class, 'store']);
Route::get('/booking/{id}',        [BookingApiController::class, 'show']);
Route::put('/booking/{id}/status', [BookingApiController::class, 'updateStatus']);

/*
|--------------------------------------------------------------------------
| PEMBAYARAN
|--------------------------------------------------------------------------
*/
Route::get('/pembayaran',                 [PembayaranApiController::class, 'index']);
Route::post('/pembayaran',               [PembayaranApiController::class, 'store']);
Route::get('/pembayaran/{id}',           [PembayaranApiController::class, 'show']);
Route::post('/pembayaran/{id}/bukti',    [PembayaranApiController::class, 'uploadBukti']);
Route::put('/pembayaran/{id}/verifikasi',[PembayaranApiController::class, 'verifikasi']);

/*
|--------------------------------------------------------------------------
| NOTIFIKASI
|--------------------------------------------------------------------------
*/
Route::get('/notifikasi',            [NotificationApiController::class, 'index']);
Route::post('/notifikasi/read-all',  [NotificationApiController::class, 'markAllRead']);
Route::put('/notifikasi/{id}/read',  [NotificationApiController::class, 'markRead']);

/*
|--------------------------------------------------------------------------
| AI RECOMMENDATION (BFS + Scoring)
|--------------------------------------------------------------------------
*/
Route::post('/recommendation', [RecommendationApiController::class, 'recommend']);