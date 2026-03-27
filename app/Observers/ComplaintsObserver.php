<?php

namespace App\Observers;

use App\HistoryCategory;
use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;

class ComplaintsObserver
{
    /**
     * Handle the Complaint "created" event.
     */
    public function created(Complaint $complaint): void
    {
        Auth::user()->profile->histories()->create([
            'history_category_id' => HistoryCategory::COMPLAINT_MANAGEMENT->value,
            'description' => "Filed a complaint with the title '{$complaint->title}'.",
        ]);
    }

    /**
     * Handle the Complaint "updated" event.
     */
    public function updated(Complaint $complaint): void
    {
        //
    }

    /**
     * Handle the Complaint "deleted" event.
     */
    public function deleted(Complaint $complaint): void
    {
        //
    }

    /**
     * Handle the Complaint "restored" event.
     */
    public function restored(Complaint $complaint): void
    {
        //
    }

    /**
     * Handle the Complaint "force deleted" event.
     */
    public function forceDeleted(Complaint $complaint): void
    {
        //
    }
}
