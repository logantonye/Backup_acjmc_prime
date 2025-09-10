<?php

namespace App\Observers;

use App\HistoryCategory;
use App\Models\CourtCase;
use Illuminate\Support\Facades\Auth;

class CourtCaseObserver
{
    /**
     * Handle the CourtCase "created" event.
     */
    public function created(CourtCase $courtCase): void
    {
        Auth::user()->profile->histories()->create([
            'history_category_id' => HistoryCategory::CASE_MANAGEMENT->value,
            'description' => "Created a new case with charge number : {$courtCase->charge_number}",
        ]);
    }

    /**
     * Handle the CourtCase "updat  ed" event.
     */
    public function updated(CourtCase $courtCase): void
    {
        //
    }

    /**
     * Handle the CourtCase "deleted" event.
     */
    public function deleted(CourtCase $courtCase): void
    {
        //
    }

    /**
     * Handle the CourtCase "restored" event.
     */
    public function restored(CourtCase $courtCase): void
    {
        //
    }

    /**
     * Handle the CourtCase "force deleted" event.
     */
    public function forceDeleted(CourtCase $courtCase): void
    {
        //
    }
}
