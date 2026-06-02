<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('jenis_kelamin')->nullable()->after('name');
            $table->string('tanggal_lahir')->nullable()->after('jenis_kelamin');
            $table->string('kota_asal')->nullable()->after('tanggal_lahir');
            $table->string('kontak_darurat')->nullable()->after('kota_asal');
            $table->string('foto')->nullable()->after('kontak_darurat');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'jenis_kelamin',
                'tanggal_lahir',
                'kota_asal',
                'kontak_darurat',
                'foto',
            ]);
        });
    }
};