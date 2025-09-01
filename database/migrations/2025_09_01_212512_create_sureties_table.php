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
        Schema::create('sureties', function (Blueprint $table) {
            $table->id();
            $table->integer('suspect_id');
            $table->string('name');
            $table->string('gender');
            $table->string('nationality');
            $table->string('state');
            $table->string('lga');
            $table->date('dob')->nullable();
            $table->string('occupation')->nullable();
            $table->date('bailed_at')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sureties');
    }
};
