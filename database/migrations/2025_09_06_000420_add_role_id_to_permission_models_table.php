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
        Schema::table('permission_models', function (Blueprint $table) {
            $table->foreignId('role_id')->after('permission_id')->constrained()->cascadeOnDelete();
            $table->unique(['permission_id', 'role_id', 'model'], 'permission_models_unique_constraint');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permission_models', function (Blueprint $table) {
            $table->dropUnique('permission_models_unique_constraint');
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};
