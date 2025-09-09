<?php

namespace App\Observers;

use App\Models\Returns;
use App\HistoryCategory;
use Illuminate\Support\Facades\Auth;

class ReturnsObserver
{
    /**
     * Handle the Returns "created" event.
     */
    public function created(Returns $returns): void
    {
        Auth::user()->profile->histories()->create([
            'history_category_id' => HistoryCategory::REPORT_MANAGEMENT->value,
            'description' => "Created a return with the title '{$returns->title}'.",
        ]);
    }

    /**
     * Handle the Returns "updated" event.
     */
    public function updated(Returns $returns): void
    {
        //
    }

    /**
     * Handle the Returns "deleted" event.
     */
    public function deleted(Returns $returns): void
    {
        //
    }

    /**
     * Handle the Returns "restored" event.
     */
    public function restored(Returns $returns): void
    {
        //
    }

    /**
     * Handle the Returns "force deleted" event.
     */
    public function forceDeleted(Returns $returns): void
    {
        //
    }
}
