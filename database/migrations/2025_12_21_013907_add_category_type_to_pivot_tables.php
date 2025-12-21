<?php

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
        Schema::table('cases_returns', function (Blueprint $table) {
            $table->string('category_type')->nullable()->after('section_type');
        });

        Schema::table('court_case_returns', function (Blueprint $table) {
            $table->string('category_type')->nullable()->after('section_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cases_returns', function (Blueprint $table) {
            $table->dropColumn('category_type');
        });

        Schema::table('court_case_returns', function (Blueprint $table) {
            $table->dropColumn('category_type');
        });
    }
};
