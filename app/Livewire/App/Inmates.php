<?php

namespace App\Livewire\App;

use Livewire\Component;

class Inmates extends Component
{
    public function mount()
    {
        $this->authorize('view inmates');
    }

    public function render()
    {
        return view('livewire.app.inmates');
    }
}
