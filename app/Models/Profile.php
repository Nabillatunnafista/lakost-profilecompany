<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = 'profiles';

    // REVISI: Mendaftarkan seluruh kolom baru ke dalam hak akses fillable
    protected $fillable = [
        'user_id', 
        'nama', 
        'no_hp', 
        'alamat', 
        'foto',
        'jenis_kelamin',
        'pekerjaan',
        'tanggal_lahir',
        'kontak_darurat'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}