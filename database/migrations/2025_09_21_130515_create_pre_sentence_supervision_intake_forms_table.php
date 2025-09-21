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
        Schema::create('nc_intake_forms', function (Blueprint $table) {
            $table->id();
            $table->morphs('reportable');

            // Officer Information
            $table->string('officer_name');
            $table->string('officer_rank');
            $table->string('officer_phone', 20);

            // Defendant Information
            $table->string('defendant_name');
            $table->string('offences', 500);
            $table->string('charge_numbers');
            $table->date('arrest_date');
            $table->string('arrest_place');

            // Personal Information
            $table->date('date_of_birth');
            $table->unsignedTinyInteger('age');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->text('address');

            // Location Information
            $table->string('nationality', 100);
            $table->string('state_origin', 100);
            $table->string('lga', 100);
            $table->string('town', 100);

            // Contact & Employment Information
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->string('arresting_agency');
            $table->enum('employment_status', ['employed', 'self_employed', 'unemployed', 'student', 'other']);
            $table->text('employer_details')->nullable();
            $table->decimal('annual_income', 15, 2)->nullable();

            // Family Information
            $table->enum('marital_status', ['married', 'single', 'divorced', 'widow', 'widower']);
            $table->string('spouse_name')->nullable();
            $table->text('spouse_address')->nullable();
            $table->string('spouse_phone', 20)->nullable();
            $table->unsignedTinyInteger('children_count')->default(0);

            // Next of Kin Information
            $table->string('next_of_kin');
            $table->text('nok_address');
            $table->string('nok_phone', 20);

            // Additional Information
            $table->enum('previous_conviction', ['yes', 'no']);
            $table->text('conviction_details')->nullable();
            $table->text('previous_sanctions')->nullable();
            $table->text('health_issues')->nullable();
            $table->text('mental_health_history')->nullable();
            $table->text('medical_contact')->nullable();
            $table->text('background_info')->nullable();
            $table->text('support_factors')->nullable();
            $table->text('court_decision')->nullable();
            $table->text('further_reports')->nullable();
            $table->text('additional_comments')->nullable();
            $table->date('supervision_date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nc_intake_forms');
    }
};
