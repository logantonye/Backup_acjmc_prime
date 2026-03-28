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
        Schema::table('dpp_information_fileds', function (Blueprint $table) {
            $table->nullableMorphs('receivable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dpp_information_fileds', function (Blueprint $table) {
            $table->dropMorphs('receivable');
        });
    }
};
