<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Ubah kolom 'maps' dari VARCHAR(255) ke TEXT
     * agar bisa menampung URL Google Maps yang panjang (800+ karakter).
     */
    public function up(): void
    {
        Schema::table('kost', function (Blueprint $table) {
            $table->text('maps')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kost', function (Blueprint $table) {
            $table->string('maps')->nullable()->change();
        });
    }
};
