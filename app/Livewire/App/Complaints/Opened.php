<?php

namespace App\Livewire\App\Complaints;

use App\ComplaintStatus;
use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Opened extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('view complaints');
    }

    #[Computed()]
    public function complaints()
    {
        return $this->getComplaintsQuery()
            ->with(['status', 'offences', 'creator'])
            ->whereIn('complaint_status_id', [
                ComplaintStatus::UNDER_INVESTIGATION->value,
                ComplaintStatus::CONCLUDED_INVESTIGATION->value,
            ])
            ->get();
    }

    public function render()
    {
        return view('livewire.app.complaints.opened');
    }
}
