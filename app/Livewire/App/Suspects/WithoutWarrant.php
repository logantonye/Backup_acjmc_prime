<?php

namespace App\Livewire\App\Suspects;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Component;

class WithoutWarrant extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('view suspects');
    }

    #[Computed()]
    public function suspects()
    {
        return $this->getSuspectsQuery()
            ->with(['status'])
            ->where('arrest_warrant', false)
            ->get();
    }

    public function render()
    {
        return view('livewire.app.suspects.without-warrant');
    }
}
