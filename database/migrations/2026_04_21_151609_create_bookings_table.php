<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('kost_id')
                ->constrained('kost')
                ->cascadeOnDelete();

            $table->date('tanggal_masuk');

            $table->integer('durasi');

            $table->bigInteger('harga_bulanan');

            $table->bigInteger('total');

            $table->string('metode_pembayaran')
                ->nullable();

            $table->string('nomor_va')
                ->nullable();

            $table->enum('status', [
                'pending',
                'menunggu_verifikasi',
                'disetujui',
                'ditolak',
                'aktif'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};