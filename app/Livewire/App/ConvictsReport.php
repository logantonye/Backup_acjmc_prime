<?php

namespace App\Livewire\App;

use Livewire\Component;
use App\Concerns\AccessControl;

class ConvictsReport extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('generate convicts report');
    }

    public function render()
    {
        return view('livewire.app.convicts-report');
    }
}
