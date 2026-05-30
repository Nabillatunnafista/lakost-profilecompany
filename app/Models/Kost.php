<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kost extends Model
{
    protected $table = 'kost';

    protected $fillable = [
        'nama_kost',
        'deskripsi',
        'alamat',
        'wilayah_id',
        'kategori_id',
        'harga',
        'fasilitas',
        'no_hp',
        'maps',
        'status',
    ];

    // ── Relasi ──────────────────────────────────────────────────────────

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Wilayah sebenarnya relasi ke tabel 'wilayah' (model Wilayah),
     * bukan Area. Sesuaikan jika project Anda berbeda.
     */
    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }

    public function fotos()
    {
        return $this->hasMany(KostFoto::class, 'kost_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'kost_id');
    }

    // ── Accessor koordinat dari field 'maps' ────────────────────────────
    // Field maps berisi string "lat,lng" misal: "-7.118355,112.417262"

    public function getLatitudeAttribute(): float
    {
        if (!$this->maps || !str_contains($this->maps, ',')) {
            return -7.118355; // default Lamongan
        }
        return (float) explode(',', $this->maps)[0];
    }

    public function getLongitudeAttribute(): float
    {
        if (!$this->maps || !str_contains($this->maps, ',')) {
            return 112.417262; // default Lamongan
        }
        return (float) explode(',', $this->maps)[1];
    }
}