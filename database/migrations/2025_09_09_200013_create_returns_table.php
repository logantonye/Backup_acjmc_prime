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
        Schema::create('returns', function (Blueprint $table) {
            $table->id();
            $table->integer('recipient_id');
            $table->morphs('returnable');
            $table->string('title');
            $table->integer('return_type_id');
            $table->integer('quarter_id')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->integer('cases_forwarded');
            $table->integer('cases_disposed');
            $table->integer('bail_applications');
            $table->integer('dpp_cases');
            $table->integer('remand_applications');
            $table->integer('private_complaints');
            $table->integer('criminal_cases');
            $table->integer('d_old_dpp_cases');
            $table->integer('d_remand_applications');
            $table->integer('d_private_complaints');
            $table->integer('d_criminal_cases');
            $table->enum('status', ['not_opened', 'viewed', 'acknowledged'])->default('not_opened');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};
