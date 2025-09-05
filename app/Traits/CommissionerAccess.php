<?php

namespace App\Traits;

use App\Models\Profiles\Commissioner;
use Illuminate\Support\Facades\Auth;

trait CommissionerAccess
{
    /**
     * Check if the authenticated user is a commissioner
     */
    protected function isCommissioner(): bool
    {
        return Auth::user()->profileable_type === Commissioner::class;
    }

    /**
     * Get query for complaints based on user role
     */
    protected function getComplaintsQuery()
    {
        if (Auth::user()->can('view all complaints') || $this->isCommissioner()) {
            return \App\Models\Complaint::query();
        }

        return Auth::user()->profile->complaints();
    }

    /**
     * Get query for suspects based on user role
     */
    protected function getSuspectsQuery()
    {
        if (Auth::user()->can('view all suspects') || $this->isCommissioner()) {
            return \App\Models\Suspect::query();
        }

        return Auth::user()->profile->suspects();
    }

    /**
     * Get query for history based on user role
     */
    protected function getHistoryQuery()
    {
        if (Auth::user()->can('view all history') || $this->isCommissioner()) {
            return \App\Models\History::query();
        }

        return Auth::user()->profile->history();
    }
}
