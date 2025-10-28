<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Component;

class InmatesReport extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('create inmates report');
    }

    public function render()
    {
        return view('livewire.app.inmates-report');
    }
}
