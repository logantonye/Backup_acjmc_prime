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
        Schema::create('offence_category_suspect', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offence_category_id')->constrained()->onDelete('cascade');
            $table->foreignId('suspect_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offence_category_suspect');
    }
};
