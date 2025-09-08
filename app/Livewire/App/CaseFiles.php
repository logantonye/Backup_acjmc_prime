<?php

namespace App\Livewire\App;

use Livewire\Component;

class CaseFiles extends Component
{
    public function mount()
    {
        $this->authorize('send case files');
    }

    public function render()
    {
        return view('livewire.app.case-files');
    }
}
