<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fetch all kost entries from the 'kost' table
        $kosts = DB::table('kost')->get();
        
        if ($kosts->isEmpty()) {
            return;
        }

        // Loop through all kosts and distribute their wilayah_id from 1 to 13
        foreach ($kosts as $index => $kost) {
            $newWilayahId = ($index % 13) + 1; // Spreads from 1 to 13
            
            DB::table('kost')
                ->where('id', $kost->id)
                ->update(['wilayah_id' => $newWilayahId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No down action needed
    }
};
