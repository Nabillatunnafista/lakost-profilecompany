<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kost', function (Blueprint $table) {
            // owner_id: siapa pemilik kos ini
            $table->foreignId('owner_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();

            // tipe: Putra / Putri / Campur (selain kategori_id)
            $table->string('tipe')->nullable()->after('nama_kost');
        });
    }

    public function down(): void
    {
        Schema::table('kost', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
            $table->dropColumn(['owner_id', 'tipe']);
        });
    }
};