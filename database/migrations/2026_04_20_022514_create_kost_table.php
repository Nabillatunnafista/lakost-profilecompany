<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kost', function (Blueprint $table) {

            $table->id();

            $table->string('nama_kost');

            $table->text('deskripsi')
                ->nullable();

            $table->string('alamat');

            $table->unsignedBigInteger('wilayah_id')
                ->nullable();

            $table->unsignedBigInteger('kategori_id')
                ->nullable();

            $table->integer('harga');

            $table->text('fasilitas')
                ->nullable();

            $table->string('no_hp')
                ->nullable();

            $table->string('maps')
                ->nullable();

            $table->enum('status', [
                'tersedia',
                'penuh'
            ])->default('tersedia');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kost');
    }
};