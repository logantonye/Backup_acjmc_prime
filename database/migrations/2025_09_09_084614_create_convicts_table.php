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
        Schema::create('convicts', function (Blueprint $table) {
            $table->id();
            $table->morphs('convictable');
            $table->integer('status_id')->nullable();
            $table->integer('category_id');
            $table->string('fname');
            $table->string('mname')->nullable();
            $table->string('lname');
            $table->string('phone_number')->nullable();
            $table->string('state')->nullable();
            $table->string('lga')->nullable();
            $table->string('nationality')->nullable();
            $table->timestamp('dob')->nullable();
            $table->string('religion')->nullable();
            $table->string('tribe')->nullable();
            $table->string('gender')->nullable();
            $table->string('court_number')->nullable();
            $table->string('magistrate_judge')->nullable();
            $table->timestamp('convicted_at')->nullable();
            $table->string('court_name')->nullable();
            $table->string('occupation')->nullable();
            $table->text('sentence')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('convicts');
    }
};
