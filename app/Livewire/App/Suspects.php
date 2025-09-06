<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Suspects extends Component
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
            ->with(['status', 'images'])
            ->get();
    }

    public function render()
    {
        return view('livewire.app.suspects');
    }
}
