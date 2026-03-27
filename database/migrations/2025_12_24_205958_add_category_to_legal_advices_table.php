<?php

use App\Enums\CaseFileCategory;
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
        Schema::table('legal_advice', function (Blueprint $table) {
            $table
                ->unsignedTinyInteger('category')
                ->default(CaseFileCategory::OldDppCases->value)
                ->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('legal_advice', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
