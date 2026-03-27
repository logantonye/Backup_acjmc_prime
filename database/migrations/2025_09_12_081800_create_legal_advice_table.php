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
        Schema::create('legal_advice', function (Blueprint $table) {
            $table->id();
            $table->integer('status_id')->nullable();
            $table->morphs('sendable');
            $table->nullableMorphs('forwardable');
            $table->string('forwardable_acknowledged')->nullable();
            $table->string('receivable_acknowledged')->nullable();
            $table->nullableMorphs('receivable');
            $table->string('remand_application_number');
            $table->string('ccr_number');
            $table->text('offences')->nullable();
            $table->text('section_of_law')->nullable();
            $table->string('magistrate_name');
            $table->string('court_name');
            $table->string('court_number');
            $table->string('magisterial_district');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('forwarded_at')->nullable();
            $table->timestamp('forwardable_acknowledged_at')->nullable();
            // $table->timestamp('receivable_acknowledged_at')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_advice');
    }
};
