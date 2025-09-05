<?php

namespace App\Livewire\App;

use App\Traits\CommissionerAccess;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Complaints extends Component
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
            ->with(['status', 'offences'])
            ->get();
    }

    public function render()
    {
        return view('livewire.app.complaints');
    }
}
