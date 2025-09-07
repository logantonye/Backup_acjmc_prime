<?php

namespace App\Livewire\App\Division;

use Livewire\Component;

class Detail extends Component
{
    public function mount()
    {
        $this->authorize('view divisions');
    }

    public function render()
    {
        return view('livewire.app.division.detail');
    }
}
