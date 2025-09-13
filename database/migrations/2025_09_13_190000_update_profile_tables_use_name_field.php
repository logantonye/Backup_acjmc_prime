<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'commissioners',
            'attorney_generals',
            'chief_judges',
            'chief_registrars',
            'civil_defences',
            'custodials',
            'dpps',
            'dsses',
            'efccs',
            'naptips',
            'ndleas',
            'non_custodials',
            'police',
            'tactical_divisions',
            'acjmcs',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    // Add the new name column
                    $table->string('name')->after('id')->nullable();
                });

                // Update existing data: combine fname and lname into name
                DB::table($table)->whereNotNull('fname')->orWhereNotNull('lname')->update([
                    'name' => DB::raw("TRIM(CONCAT(COALESCE(fname, ''), ' ', COALESCE(lname, '')))")
                ]);

                Schema::table($table, function (Blueprint $table) {
                    // Make name column non-nullable now that it's populated
                    $table->string('name')->nullable(false)->change();
                    
                    // Drop the old columns
                    $table->dropColumn(['fname', 'lname']);
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'commissioners',
            'attorney_generals',
            'chief_judges',
            'chief_registrars',
            'civil_defences',
            'custodials',
            'dpps',
            'dsses',
            'efccs',
            'naptips',
            'ndleas',
            'non_custodials',
            'police',
            'tactical_divisions',
            'acjmcs',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    // Add back the fname and lname columns
                    $table->string('fname')->after('id')->nullable();
                    $table->string('lname')->after('fname')->nullable();
                });

                // Try to split the name back into fname and lname (simple approach)
                DB::table($table)->whereNotNull('name')->get()->each(function ($record) use ($table) {
                    $nameParts = explode(' ', $record->name, 2);
                    DB::table($table)->where('id', $record->id)->update([
                        'fname' => $nameParts[0] ?? '',
                        'lname' => $nameParts[1] ?? ''
                    ]);
                });

                Schema::table($table, function (Blueprint $table) {
                    // Make fname and lname non-nullable and drop name column
                    $table->string('fname')->nullable(false)->change();
                    $table->string('lname')->nullable(false)->change();
                    $table->dropColumn('name');
                });
            }
        }
    }
};