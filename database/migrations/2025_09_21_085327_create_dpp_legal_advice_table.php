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
        Schema::create('dpp_legal_advice', function (Blueprint $table) {
            $table->id();
            $table->integer('status_id')->nullable();
            $table->morphs('sendable');
            $table->morphs('receivable');
            $table->string('ccr_number');
            $table->string('complainant');
            $table->string('ipo');
            $table->string('receivable_acknowledged')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dpp_legal_advice');
    }
};
