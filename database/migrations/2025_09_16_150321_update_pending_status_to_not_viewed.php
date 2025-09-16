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
        // Update reports table
        DB::table('reports')
            ->where('status', 'pending')
            ->update(['status' => 'not_opened']);

        // Update returns table
        DB::table('returns')
            ->where('status', 'pending')
            ->update(['status' => 'not_opened']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert reports table
        DB::table('reports')
            ->where('status', 'not_opened')
            ->update(['status' => 'pending']);

        // Revert returns table
        DB::table('returns')
            ->where('status', 'not_opened')
            ->update(['status' => 'pending']);
    }
};
