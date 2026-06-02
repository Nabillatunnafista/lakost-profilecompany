<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'role',
        // Field profil langsung di tabel users (owner)
        'jenis_kelamin',
        'tanggal_lahir',
        'kota_asal',
        'kontak_darurat',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── Relasi ────────────────────────────────────────────────────────────

    /** Profil penyewa (one-to-one) */
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    /** Booking user */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /** Notifikasi user */
    public function notifikasi()
    {
        return $this->hasMany(Notification::class);
    }
}
