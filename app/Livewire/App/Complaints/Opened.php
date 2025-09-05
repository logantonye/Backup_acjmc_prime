<?php

namespace App\Livewire\App\Complaints;

use Livewire\Component;
use App\ComplaintStatus;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;

class Opened extends Component
{
    #[Computed()]
    public function complaints()
    {
        return Auth::user()->profile->complaints()->with(['status', 'offences', 'creator'])
            ->where('complaint_status_id', ComplaintStatus::UNDER_INVESTIGATION->value)
            ->orWhere('complaint_status_id', ComplaintStatus::CONCLUDED_INVESTIGATION->value)->get();
    }

    public function render()
    {
        return view('livewire.app.complaints.opened');
    }
}
