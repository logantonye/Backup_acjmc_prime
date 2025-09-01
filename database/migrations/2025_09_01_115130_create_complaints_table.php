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
            $table->integer('user_id');
            $table->integer('complaint_status_id');
            $table->string('crime_number');
            $table->string('title');
            $table->string('location');
            $table->date('incident_at');
            $table->date('complaint_at');
            $table->text('description')->nullable();
            $table->string('department')->nullable();
            $table->date('court_at')->nullable();
            $table->string('charge_number')->nullable();
            $table->string('court_name')->nullable();
            $table->string('court_location')->nullable();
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
