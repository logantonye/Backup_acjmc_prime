<?php

namespace App\Livewire;

use Livewire\Component;

class ConvictsReport extends Component
{
    public function mount()
    {
        $this->authorize('generate convicts report');
    }

    public function render()
    {
        return view('livewire.convicts-report');
    }
}
