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
            ->where('name', 'Defendant')
            ->update(['name' => 'Defendant/Suspect']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('party_categories')
            ->where('name', 'Defendant/Suspect')
            ->update(['name' => 'Defendant']);
    }
};
