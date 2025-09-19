<?php

namespace App\Observers;

use App\Models\Party;
use App\HistoryCategory;
use Illuminate\Support\Facades\Auth;

class PartyObserver
{
    /**
     * Handle the Party "created" event.
     */
    public function created(Party $party): void
    {
        Auth::user()->profile->histories()->create([
            'history_category_id' => HistoryCategory::PARTY_MANAGEMENT->value,
            'description' => "Created a convict with the name '{$party->fullName()}'.",
        ]);
    }

    /**
     * Handle the Party "updated" event.
     */
    public function updated(Party $party): void
    {
        //
    }

    /**
     * Handle the Party "deleted" event.
     */
    public function deleted(Party $party): void
    {
        //
    }

    /**
     * Handle the Party "restored" event.
     */
    public function restored(Party $party): void
    {
        //
    }

    /**
     * Handle the Party "force deleted" event.
     */
    public function forceDeleted(Party $party): void
    {
        //
    }
}
