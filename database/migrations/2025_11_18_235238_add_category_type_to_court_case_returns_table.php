<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('court_case_returns', function (Blueprint $table) {
            // Change 'additional' column to better represent the type of association
            $table->renameColumn('additional', 'section_type');
        });

        // Update existing data
        DB::table('court_case_returns')
            ->where('section_type', 'broughtOver')
            ->update(['section_type' => 'brought_forward']);
        
        DB::table('court_case_returns')
            ->where('section_type', 'currentQuarter')
            ->update(['section_type' => 'assigned']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('court_case_returns', function (Blueprint $table) {
            $table->renameColumn('section_type', 'additional');
        });
    }
};
