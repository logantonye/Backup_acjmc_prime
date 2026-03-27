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
        Schema::create('dpp_information_filed_suspect', function (Blueprint $table) {
            $table->id();
            $table->integer('dpp_information_filed_id');
            $table->integer('suspect_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dpp_information_filed_suspect');
    }
};
