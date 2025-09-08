<?php

namespace App\Livewire\App;

use Livewire\Component;

class Parties extends Component
{
    public function mount()
    {
        $this->authorize('view parties');
    }

    public function render()
    {
        return view('livewire.app.parties');
    }
}
