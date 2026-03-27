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
        Schema::create('dpp_information_fileds', function (Blueprint $table) {
            $table->id();
            $table->morphs('fileable');
            $table->string('ccr_number');
            $table->string('complainant');
            $table->string('ipo');
            $table->timestamp('filed_at')->nullable();
            $table->string('court_filed')->nullable();
            $table->string('charge_number')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dpp_information_fileds');
    }
};
