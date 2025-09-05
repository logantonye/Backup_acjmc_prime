<?php

namespace App\Livewire\App\Suspects;

use App\Traits\CommissionerAccess;
use Livewire\Component;
use Livewire\Attributes\Computed;

class WithWarrant extends Component
{
    use CommissionerAccess;

    #[Computed()]
    public function suspects()
    {
        return $this->getSuspectsQuery()
            ->with(['status'])
            ->where('arrest_warrant', true)
            ->get();
    }

    public function render()
    {
        return view('livewire.app.suspects.with-warrant');
    }
}
