<?php

namespace App\Livewire\App\Complaints;

use Livewire\Component;
use App\ComplaintStatus;
use App\Traits\CommissionerAccess;
use Livewire\Attributes\Computed;

class Opened extends Component
{
    use CommissionerAccess;

    #[Computed()]
    public function complaints()
    {
        return $this->getComplaintsQuery()
            ->with(['status', 'offences', 'creator'])
            ->whereIn('complaint_status_id', [
                ComplaintStatus::UNDER_INVESTIGATION->value,
                ComplaintStatus::CONCLUDED_INVESTIGATION->value
            ])
            ->get();
    }

    public function render()
    {
        return view('livewire.app.complaints.opened');
    }
}
