<?php

namespace App\Livewire\App\Returns;

use Livewire\Component;

class Detail extends Component
{
    public function mount()
    {
        $this->authorize('view returns');
    }


    public function render()
    {
        return view('livewire.app.returns.detail');
    }
}
