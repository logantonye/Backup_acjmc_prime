<?php

use App\Models\PartyCategory;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        PartyCategory::query()->firstOrCreate(['name' => 'Nominal Complainant']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        PartyCategory::query()->where('name', 'Nominal Complainant')->delete();
    }
};
