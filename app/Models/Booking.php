<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $table = 'bookings';

    protected $fillable = [
        'user_id',
        'kost_id',
        'tanggal_masuk',
        'durasi',
        'harga_bulanan',
        'total',
        'metode_pembayaran',
        'nomor_va',
        'status',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'harga_bulanan' => 'integer',
        'total'         => 'integer',
        'durasi'        => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | STATUS CONSTANT
    |--------------------------------------------------------------------------
    | Menyelaraskan status dengan BookingApiController & Flutter History Screen
    */
    const STATUS_PENDING             = 'pending';
    const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    const STATUS_DISETUJUI           = 'disetujui';
    const STATUS_DITOLAK             = 'ditolak';
    const STATUS_AKTIF               = 'aktif';
    const STATUS_DIBATALKAN          = 'dibatalkan'; // Tambahan untuk fitur tombol batal

    /*
    |--------------------------------------------------------------------------
    | RELATION USER
    |--------------------------------------------------------------------------
    */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION KOST
    |--------------------------------------------------------------------------
    */
    public function kost(): BelongsTo
    {
        return $this->belongsTo(Kost::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION PEMBAYARAN
    |--------------------------------------------------------------------------
    */
    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class);
    }
}