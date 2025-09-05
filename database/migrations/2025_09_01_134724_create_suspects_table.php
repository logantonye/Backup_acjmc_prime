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
        Schema::create('suspects', function (Blueprint $table) {
            $table->id();
            $table->morphs('profile');
            $table->integer('offence_category_id');
            $table->integer('suspect_status_id');
            $table->string('fname');
            $table->string('mname')->nullable();
            $table->string('lname');
            $table->string('phone')->nullable();
            $table->string('state')->nullable();
            $table->string('lga')->nullable();
            $table->string('gender')->nullable();
            $table->timestamp('dob')->nullable();
            $table->string('nationality')->nullable();
            $table->string('search_warrant')->nullable();
            $table->string('arrest_warrant')->nullable();
            $table->string('occupation')->nullable();
            $table->timestamp('arrested_at')->nullable();
            $table->timestamp('detained_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->string('detention_duration')->nullable();
            $table->string('location_of_arrest')->nullable();
            $table->string('religion')->nullable();
            $table->string('tribe')->nullable();
            $table->text('items')->nullable();
            $table->text('exhibits')->nullable();
            $table->string('arrest_officer')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suspects');
    }
};
