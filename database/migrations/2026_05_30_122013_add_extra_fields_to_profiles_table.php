<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // Menambahkan kolom baru dengan sifat nullable (boleh kosong di awal)
            $table->string('jenis_kelamin')->nullable()->after('foto');
            $table->string('pekerjaan')->nullable()->after('jenis_kelamin');
            $table->string('tanggal_lahir')->nullable()->after('pekerjaan');
            $table->string('kontak_darurat')->nullable()->after('tanggal_lahir');
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['jenis_kelamin', 'pekerjaan', 'tanggal_lahir', 'kontak_darurat']);
        });
    }
};