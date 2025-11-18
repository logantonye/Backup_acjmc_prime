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
        Schema::table('returns', function (Blueprint $table) {
            // Drop old fields that are being replaced
            $table->dropColumn([
                'cases_forwarded',
                'cases_disposed',
                'bail_applications',
                'dpp_cases',
                'remand_applications',
                'private_complaints',
                'criminal_cases',
                'd_old_dpp_cases',
                'd_remand_applications',
                'd_private_complaints',
                'd_criminal_cases',
            ]);

            // Add new fields for Magistrate Court (Family Court Division)
            // Part A - Brought Forward
            $table->integer('bf_criminal_charges')->default(0);
            $table->integer('bf_remand_applications')->default(0);
            $table->integer('bf_continued_detention')->default(0);
            $table->integer('bf_private_complaints')->default(0);
            $table->integer('bf_old_dpp_cases')->default(0);

            // Part D - Pending at end of quarter
            $table->integer('pending_criminal_charges')->default(0);
            $table->integer('pending_remand_applications')->default(0);
            $table->integer('pending_continued_detention')->default(0);
            $table->integer('pending_private_complaints')->default(0);
            $table->integer('pending_old_dpp_cases')->default(0);

            // High Court specific fields
            // Part A - Brought Forward
            $table->integer('bf_criminal_cases_hc')->default(0);
            $table->integer('bf_bail_applications')->default(0);
            $table->integer('bf_criminal_appeals')->default(0);

            // Part D - Pending at end of quarter
            $table->integer('pending_criminal_cases_hc')->default(0);
            $table->integer('pending_bail_applications')->default(0);
            $table->integer('pending_criminal_appeals')->default(0);

            // Common fields
            $table->string('court_name')->nullable();
            $table->string('magistrate_name')->nullable();
            $table->string('judge_name')->nullable();
            $table->string('judicial_division')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('returns', function (Blueprint $table) {
            // Restore old fields
            $table->integer('cases_forwarded')->default(0);
            $table->integer('cases_disposed')->default(0);
            $table->integer('bail_applications')->default(0);
            $table->integer('dpp_cases')->default(0);
            $table->integer('remand_applications')->default(0);
            $table->integer('private_complaints')->default(0);
            $table->integer('criminal_cases')->default(0);
            $table->integer('d_old_dpp_cases')->default(0);
            $table->integer('d_remand_applications')->default(0);
            $table->integer('d_private_complaints')->default(0);
            $table->integer('d_criminal_cases')->default(0);

            // Drop new fields
            $table->dropColumn([
                'bf_criminal_charges',
                'bf_remand_applications',
                'bf_continued_detention',
                'bf_private_complaints',
                'bf_old_dpp_cases',
                'pending_criminal_charges',
                'pending_remand_applications',
                'pending_continued_detention',
                'pending_private_complaints',
                'pending_old_dpp_cases',
                'bf_criminal_cases_hc',
                'bf_bail_applications',
                'bf_criminal_appeals',
                'pending_criminal_cases_hc',
                'pending_bail_applications',
                'pending_criminal_appeals',
                'court_name',
                'magistrate_name',
                'judge_name',
                'judicial_division',
            ]);
        });
    }
};
