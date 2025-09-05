<?php

namespace App\Livewire\App\Complaints;

use Livewire\Component;
use App\ComplaintStatus;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;

class Court extends Component
{
    #[Computed()]
    public function complaints()
    {
        return Auth::user()->profile->complaints()->with(['status', 'offences', 'creator'])
            ->where('complaint_status_id', ComplaintStatus::CHARGED_TO_COURT->value)
            ->get();
    }

    public function render()
    {
        return view('livewire.app.complaints.court');
    }
}
