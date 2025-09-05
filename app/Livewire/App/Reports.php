<?php

namespace App\Livewire\App;

use Livewire\Component;

class Reports extends Component
{
    // public function mount()
    // {
    //     $this->authorize('view reports');
    // }

    public function render()
    {
        return view('livewire.app.reports');
    }
}
