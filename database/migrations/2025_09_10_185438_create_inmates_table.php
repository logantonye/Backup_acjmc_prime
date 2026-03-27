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
        Schema::create('inmates', function (Blueprint $table) {
            $table->id();
            $table->morphs('inmateable');
            $table->integer('inmate_status_id');
            $table->integer('inmate_category_id');
            $table->string('custody_number');
            $table->string('name');
            $table->timestamp('admitted_at')->nullable();
            $table->string('gender')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('contact_address')->nullable();
            $table->string('residential_address')->nullable();
            $table->string('residential_lga')->nullable();
            $table->string('phone_email')->nullable();
            $table->string('kin_name')->nullable();
            $table->string('kin_address')->nullable();
            $table->string('kin_phone_email')->nullable();
            $table->string('kin_relationship')->nullable();
            $table->integer('court_id')->nullable();
            $table->string('charge_number')->nullable();
            $table->string('judge_magistrate')->nullable();
            $table->string('section_of_law')->nullable();
            $table->longText('sentence')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->string('prosecuting_agency')->nullable();
            $table->longText('remark')->nullable();
            $table->string('judicial_division')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inmates');
    }
};
