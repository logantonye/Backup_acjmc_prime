<?php

namespace App\Observers;

use App\HistoryCategory;
use App\Models\CaseFile;
use Illuminate\Support\Facades\Auth;

class CaseFileObserver
{
    /**
     * Handle the CaseFile "created" event.
     */
    public function created(CaseFile $caseFile): void
    {
        Auth::user()->profile->histories()->create([
            'history_category_id' => HistoryCategory::CASE_FILE_MANAGEMENT->value,
            'description' => "Case file successfully sent to {$caseFile->forwardable->fullName()}",
        ]);
    }

    /**
     * Handle the CaseFile "updated" event.
     */
    public function updated(CaseFile $caseFile): void
    {
        //
    }

    /**
     * Handle the CaseFile "deleted" event.
     */
    public function deleted(CaseFile $caseFile): void
    {
        //
    }

    /**
     * Handle the CaseFile "restored" event.
     */
    public function restored(CaseFile $caseFile): void
    {
        //
    }

    /**
     * Handle the CaseFile "force deleted" event.
     */
    public function forceDeleted(CaseFile $caseFile): void
    {
        //
    }
}
