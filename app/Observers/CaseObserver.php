<?php

namespace App\Observers;

use App\HistoryCategory;
use App\Models\Cases;
use Illuminate\Support\Facades\Auth;

class CaseObserver
{
    /**
     * Handle the Cases "created" event.
     */
    public function created(Cases $cases): void
    {
        Auth::user()->profile->histories()->create([
            'history_category_id' => HistoryCategory::CASE_MANAGEMENT->value,
            'description' => "Created a new case with charge number : {$cases->charge_number}",
        ]);
    }

    /**
     * Handle the Cases "updated" event.
     */
    public function updated(Cases $cases): void
    {
        //
    }

    /**
     * Handle the Cases "deleted" event.
     */
    public function deleted(Cases $cases): void
    {
        //
    }

    /**
     * Handle the Cases "restored" event.
     */
    public function restored(Cases $cases): void
    {
        //
    }

    /**
     * Handle the Cases "force deleted" event.
     */
    public function forceDeleted(Cases $cases): void
    {
        //
    }
}
