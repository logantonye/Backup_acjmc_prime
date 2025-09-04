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
            $table->integer('user_id');
            $table->integer('offence_category_id');
            $table->integer('suspect_status_id');
            $table->string('fname');
            $table->string('mname')->nullable();
            $table->string('lname');
            // $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('state')->nullable();
            $table->string('lga')->nullable();
            $table->string('gender')->nullable();
            $table->date('dob')->nullable();
            $table->string('nationality')->nullable();
            $table->boolean('search_warrant')->default(false);
            $table->boolean('arrest_warrant')->default(false);
            $table->string('occupation')->nullable();
            $table->date('arrested_at')->nullable();
            $table->date('detained_at')->nullable();
            $table->date('released_at')->nullable();
            $table->string('detention_duration')->nullable();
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
