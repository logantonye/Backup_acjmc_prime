<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Component;

class TransferredCases extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('view complaints');
    }

    #[Computed()]
    public function complaints()
    {
        // todo
        return $this->getComplaintsQuery()
            ->with(['status', 'offences', 'owner', 'from'])
            ->whereNotNull('complaint_from_id')
            ->get();
    }

    public function render()
    {
        return view('livewire.app.transferred-cases');
    }
}
