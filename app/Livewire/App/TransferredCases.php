<?php

namespace App\Livewire\App;

use App\Traits\CommissionerAccess;
use Livewire\Attributes\Computed;
use Livewire\Component;

class TransferredCases extends Component
{
    use CommissionerAccess;

    #[Computed()]
    public function complaints()
    {
        if ($this->isCommissioner()) {
            // For commissioners, show all transferred cases from all divisions
            return $this->getComplaintsQuery()
                ->with(['status', 'offences', 'owner', 'from'])
                ->whereNotNull('complaint_from_id')
                ->get();
        } else {
            // For police officers, show only their own transferred cases
            return \Illuminate\Support\Facades\Auth::user()->profile->transferred()
                ->with(['status', 'offences', 'owner', 'from'])
                ->get();
        }
    }

    public function render()
    {
        return view('livewire.app.transferred-cases');
    }
}
