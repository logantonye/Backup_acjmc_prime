<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Parties extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('view parties');
    }

    #[Computed()]
    public function parties()
    {
        return $this->getPartiesQuery()
            ->with(['offences'])
            ->get();
    }

    public function render()
    {
        return view('livewire.app.parties');
    }
}
