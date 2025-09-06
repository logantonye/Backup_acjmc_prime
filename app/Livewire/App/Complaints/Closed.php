<?php

namespace App\Livewire\App\Complaints;

use Livewire\Component;
use App\ComplaintStatus;
use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;

class Closed extends Component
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
            ->where('complaint_status_id', ComplaintStatus::CLOSED->value)
            ->get();
    }

    public function render()
    {
        return view('livewire.app.complaints.closed');
    }
}
