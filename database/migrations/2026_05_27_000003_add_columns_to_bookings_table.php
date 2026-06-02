<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->date('tanggal_mulai')->nullable()->after('tanggal_booking');
            $table->date('tanggal_akhir')->nullable()->after('tanggal_mulai');
            $table->integer('total')->default(0)->after('tanggal_akhir');
            $table->integer('durasi_bulan')->default(1)->after('total');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'tanggal_mulai',
                'tanggal_akhir',
                'total',
                'durasi_bulan',
            ]);
        });
    }
};