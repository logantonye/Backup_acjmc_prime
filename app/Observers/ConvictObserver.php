<?php

namespace App\Observers;

use App\HistoryCategory;
use App\Models\Convict;
use Illuminate\Support\Facades\Auth;

class ConvictObserver
{
    /**
     * Handle the Convict "created" event.
     */
    public function created(Convict $convict): void
    {
        Auth::user()->profile->histories()->create([
            'history_category_id' => HistoryCategory::CONVICT_MANAGEMENT->value,
            'description' => "Created a convict with the name '{$convict->fullName()}'.",
        ]);
    }

    /**
     * Handle the Convict "updated" event.
     */
    public function updated(Convict $convict): void
    {
        //
    }

    /**
     * Handle the Convict "deleted" event.
     */
    public function deleted(Convict $convict): void
    {
        //
    }

    /**
     * Handle the Convict "restored" event.
     */
    public function restored(Convict $convict): void
    {
        //
    }

    /**
     * Handle the Convict "force deleted" event.
     */
    public function forceDeleted(Convict $convict): void
    {
        //
    }
}
