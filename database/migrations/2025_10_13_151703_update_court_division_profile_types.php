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
        // Update HighCourtDivision to HighCourtFamilyCourt
        DB::table('users')
            ->where('profileable_type', 'App\\Models\\Profiles\\HighCourtDivision')
            ->update(['profileable_type' => 'App\\Models\\Profiles\\HighCourtFamilyCourt']);

        // Update MagistrateCourtDivision to MagistrateFamilyCourt
        DB::table('users')
            ->where('profileable_type', 'App\\Models\\Profiles\\MagistrateCourtDivision')
            ->update(['profileable_type' => 'App\\Models\\Profiles\\MagistrateFamilyCourt']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert HighCourtFamilyCourt back to HighCourtDivision
        DB::table('users')
            ->where('profileable_type', 'App\\Models\\Profiles\\HighCourtFamilyCourt')
            ->update(['profileable_type' => 'App\\Models\\Profiles\\HighCourtDivision']);

        // Revert MagistrateFamilyCourt back to MagistrateCourtDivision
        DB::table('users')
            ->where('profileable_type', 'App\\Models\\Profiles\\MagistrateFamilyCourt')
            ->update(['profileable_type' => 'App\\Models\\Profiles\\MagistrateCourtDivision']);
    }
};
