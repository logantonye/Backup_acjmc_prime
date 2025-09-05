<?php

namespace App\Livewire\App\Complaints;

use Livewire\Component;
use App\ComplaintStatus;
use App\Traits\CommissionerAccess;
use Livewire\Attributes\Computed;

class Court extends Component
{
    use CommissionerAccess;

    public function mount()
    {
        $this->authorize('view complaints');
    }

    #[Computed()]
    public function complaints()
    {
        return $this->getComplaintsQuery()
            ->with(['status', 'offences', 'creator'])
            ->where('complaint_status_id', ComplaintStatus::CHARGED_TO_COURT->value)
            ->get();
    }

    public function render()
    {
        return view('livewire.app.complaints.court');
    }
}
