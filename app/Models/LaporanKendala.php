<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKendala extends Model
{
    protected $table = 'laporan_kendala';

    protected $fillable = [
        'penyewa_id',
        'kost_id',
        'booking_id',
        'deskripsi',
        'foto',
        'status',
        'catatan_owner',
    ];

    public function penyewa()
    {
        return $this->belongsTo(User::class, 'penyewa_id');
    }

    public function kost()
    {
        return $this->belongsTo(Kost::class, 'kost_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
