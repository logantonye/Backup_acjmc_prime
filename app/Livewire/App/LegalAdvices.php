<?php

namespace App\Livewire\App;

use Livewire\Component;

class LegalAdvices extends Component
{
    public function mount()
    {
        $this->authorize('view legal advice');
    }

    public function render()
    {
        return view('livewire.app.legal-advices');
    }
}
