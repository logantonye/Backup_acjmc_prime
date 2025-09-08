<?php

namespace App\Livewire\App\Case;

use App\Concerns\AccessControl;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('view cases');
    }

    public function render()
    {
        return view('livewire.app.case.detail');
    }
}
