<?php

namespace App\Livewire\App\Complaints;

use Livewire\Component;

class Detail extends Component
{
    public function mount()
    {
        $this->authorize('view complaints');
    }

    public function render()
    {
        return view('livewire.app.complaints.detail');
    }
}
