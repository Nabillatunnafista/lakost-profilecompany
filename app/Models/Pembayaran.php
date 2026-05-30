<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';

    protected $fillable = [
        'booking_id',
        'metode_pembayaran',
        'bukti_pembayaran',
        'status'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | STATUS CONSTANT
    |--------------------------------------------------------------------------
    | Disinkronkan dengan status alur PembayaranApiController
    */
    const STATUS_PENDING             = 'pending';             // Saat VA baru dibuat (menggantikan 'menunggu')
    const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi'; // Saat user sudah upload bukti gambar
    const STATUS_BERHASIL            = 'berhasil';            // Saat disetujui owner (menggantikan 'disetujui')
    const STATUS_GAGAL               = 'gagal';               // Saat ditolak owner
    const STATUS_DIBATALKAN          = 'dibatalkan';          // Saat user membatalkan bookingnya

    /*
    |--------------------------------------------------------------------------
    | RELATION BOOKING
    |--------------------------------------------------------------------------
    */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}