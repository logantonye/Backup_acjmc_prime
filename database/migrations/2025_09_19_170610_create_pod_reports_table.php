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
        Schema::create('pod_reports', function (Blueprint $table) {
            $table->id();
            $table->morphs('reportable');
            $table->string('title');
            $table->integer('recipient_id')->nullable();
            $table->timestamp('visit_at')->nullable();
            $table->string('facility_name')->nullable();
            $table->timestamp('start_at')->nullable();
            $table->timestamp('end_at')->nullable();
            $table->string('pod')->nullable();
            $table->string('arrest_count')->nullable();
            $table->string('bail_count')->nullable();
            $table->string('to_court_count')->nullable();
            $table->string('transferred_count')->nullable();
            $table->string('in_detention_count')->nullable();
            $table->string('directive_affected')->nullable();
            $table->string('remand_in_correctional')->nullable();
            $table->string('directives_health_care')->nullable();
            $table->string('unknown_to_law')->nullable();
            $table->string('directive_minors')->nullable();
            $table->string('order_arraignment')->nullable();
            $table->string('order_bail')->nullable();
            $table->string('order_illegal')->nullable();
            $table->string('directive_separation')->nullable();
            $table->longText('comments')->nullable();
            $table->longText('remark')->nullable();
            $table->string('magistrate_action')->nullable();
            $table->string('magistrate_name')->nullable();
            $table->string('officer_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pod_reports');
    }
};
