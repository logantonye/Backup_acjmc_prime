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
        Schema::create('information_fileds', function (Blueprint $table) {
            $table->id();
            $table->morphs('fileable');
            $table->string('remand_application_number');
            $table->string('ccr_number');
            $table->text('offences')->nullable();
            $table->text('section_of_law')->nullable();
            $table->string('magistrate_name');
            $table->string('court_name');
            $table->string('court_number');
            $table->string('magisterial_district');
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
        Schema::dropIfExists('information_fileds');
    }
};
