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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->morphs('complaint');
            $table->nullableMorphs('complaint_from');
            $table->morphs('creator');
            $table->integer('complaint_status_id');
            $table->string('crime_number');
            $table->string('title');
            $table->string('location')->nullable();
            $table->timestamp('incident_at')->nullable();
            $table->timestamp('complaint_at')->nullable();
            $table->timestamp('transferred_at')->nullable();
            $table->text('description')->nullable();
            $table->string('department')->nullable();
            $table->timestamp('court_at')->nullable();
            $table->string('charge_number')->nullable();
            $table->string('court_name')->nullable();
            $table->string('court_location')->nullable();
            $table->string('court_number')->nullable();
            $table->text('officers')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
