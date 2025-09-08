<?php

namespace App\Livewire\App;

use Livewire\Component;

class Convicts extends Component
{
    public function mount()
    {
        $this->authorize('view convicts');
    }

    public function render()
    {
        return view('livewire.app.convicts');
    }
}
