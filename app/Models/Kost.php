<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kost extends Model
{
    // Menentukan nama tabel secara eksplisit sesuai dengan database kamu
    protected $table = 'kost';

    /**
     * Properti $fillable menentukan kolom mana saja yang diizinkan untuk mass assignment.
     * Kolom 'owner_id' dan 'tipe' wajib dimasukkan ke sini agar tidak diblokir oleh Laravel 
     * saat memproses fungsi Kost::create() dari Flutter.
     */
    protected $fillable = [
        'owner_id',
        'nama_kost',
        'deskripsi',
        'alamat',
        'wilayah_id',
        'kategori_id',
        'harga',
        'fasilitas',
        'no_hp',
        'maps',
        'status'
    ];

    /**
     * Relasi belongsTo ke Model Kategori.
     * Secara eksplisit mendefinisikan foreign key 'kategori_id' untuk mencegah ralat relasi kosong.
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Relasi belongsTo ke Model Wilayah.
     * Secara eksplisit mendefinisikan foreign key 'wilayah_id'.
     */
    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }

    /**
     * Relasi hasMany ke Model KostFoto.
     * Menghubungkan satu kos dengan banyak baris foto di tabel pendukung menggunakan foreign key 'kost_id'.
     */
    public function fotos()
    {
        return $this->hasMany(KostFoto::class, 'kost_id');
    }
}