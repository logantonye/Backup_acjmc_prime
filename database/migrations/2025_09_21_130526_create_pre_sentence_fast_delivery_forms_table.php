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
        Schema::create('nc_fast_delivery_forms', function (Blueprint $table) {
            $table->id();
            $table->morphs('reportable');

            // Court and Officer Information
            $table->string('court_name');
            $table->string('officer_name');
            $table->string('officer_rank');
            $table->text('office_address');
            $table->text('information_sources');

            // Defendant Information
            $table->string('defendant_name');
            $table->text('residential_address');

            // Personal and Case Information
            $table->date('date_of_birth');
            $table->integer('age');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('charge_number');
            $table->string('arresting_agency');
            $table->enum('previous_conviction', ['yes', 'no', 'dont_know']);
            $table->text('conviction_details')->nullable();
            $table->enum('accepts_responsibility', ['yes', 'no']);
            $table->text('offence_summary');

            // Analysis and Recommendations
            $table->text('offending_pattern');
            $table->enum('motivated_to_comply', ['yes', 'no']);
            $table->text('victim_issues');
            $table->text('offending_analysis');
            $table->enum('employment_status', ['employed', 'self_employed', 'unemployed', 'student', 'other']);
            $table->text('employment_details')->nullable();
            $table->enum('marital_status', ['married', 'widow', 'widower', 'single', 'divorced']);
            $table->integer('children_count')->default(0);
            $table->text('background_info')->nullable();
            $table->text('support_factors')->nullable();
            $table->text('officer_conclusion')->nullable();
            $table->text('adjournment_details')->nullable();
            $table->date('submission_date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nc_fast_delivery_forms');
    }
};
