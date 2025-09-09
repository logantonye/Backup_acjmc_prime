<?php

namespace App\Livewire\App\Convicts;

use App\Concerns\AccessControl;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('view convicts');
    }

    public function render()
    {
        return view('livewire.app.convicts.detail');
    }
}
