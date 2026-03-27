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
        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            $table->morphs('caseable');
            $table->integer('bail_status_id')->nullable();
            $table->integer('case_category_id');
            $table->integer('case_status_id');
            $table->integer('detention_center_id')->nullable();
            $table->integer('quarter_id');
            $table->string('magistrate_name');
            $table->string('magisterial_district');
            $table->string('court_name');
            $table->string('court_number');
            $table->string('charge_number');
            // $table->text('offences');
            $table->text('sections_of_law');
            $table->timestamp('filled_at')->nullable();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('arraigned_at')->nullable();
            $table->timestamp('next_adjourned_at')->nullable();
            $table->timestamp('disposed_at')->nullable();
            $table->text('evidence')->nullable();
            $table->string('judgement_outcome')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
