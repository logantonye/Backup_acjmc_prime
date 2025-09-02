<?php

namespace App\Observers;

use App\HistoryCategory;
use App\Models\Complaint;
use App\Models\History;
use Illuminate\Support\Facades\Auth;

class ComplaintsObserver
{
    /**
     * Handle the Complaint "created" event.
     */
    public function created(Complaint $complaint): void
    {
        // History::create([
        //     'user_id' => Auth::id(),
        //     'history_id' => $complaint::class,
        //     'history_type' => $complaint->id,
        //     'history_category_id' => HistoryCategory::CASE_CREATED->value,
        // ]);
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
