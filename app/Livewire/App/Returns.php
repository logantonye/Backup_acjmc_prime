<?php

namespace App\Livewire\App;

use Livewire\Component;

class Returns extends Component
{
    public function mount()
    {
        $this->authorize('view returns');
    }

    public function render()
    {
        return view('livewire.app.returns');
    }
}
