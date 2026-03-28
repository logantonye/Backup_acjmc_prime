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
        DB::table('party_categories')
            ->where('name', 'Prosecutor')
            ->update(['name' => 'Prosecutor Agency']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('party_categories')
            ->where('name', 'Prosecutor Agency')
            ->update(['name' => 'Prosecutor']);
    }
};
