<?php

namespace App\Observers;

use App\HistoryCategory;
use App\Models\PodReport;
use Illuminate\Support\Facades\Auth;

class PodReportObserver
{
    /**
     * Handle the PodReport "created" event.
     */
    public function created(PodReport $podReport): void
    {
        Auth::user()->profile->histories()->create([
            'history_category_id' => HistoryCategory::REPORT_MANAGEMENT->value,
            'description' => "Created a report with the title '{$podReport->title}'.",
        ]);
    }

    /**
     * Handle the PodReport "updated" event.
     */
    public function updated(PodReport $podReport): void
    {
        //
    }

    /**
     * Handle the PodReport "deleted" event.
     */
    public function deleted(PodReport $podReport): void
    {
        //
    }

    /**
     * Handle the PodReport "restored" event.
     */
    public function restored(PodReport $podReport): void
    {
        //
    }

    /**
     * Handle the PodReport "force deleted" event.
     */
    public function forceDeleted(PodReport $podReport): void
    {
        //
    }
}
