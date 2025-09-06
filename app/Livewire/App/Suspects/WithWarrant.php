<?php

namespace App\Livewire\App\Suspects;

use App\Concerns\AccessControl;
use Livewire\Component;
use Livewire\Attributes\Computed;

class WithWarrant extends Component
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
            ->where('arrest_warrant', true)
            ->get();
    }

    public function render()
    {
        return view('livewire.app.suspects.with-warrant');
    }
}
