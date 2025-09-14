<?php

namespace App\Livewire\App;

use Livewire\Component;

class InformationFiled extends Component
{
    public function mount()
    {
        $this->authorize('receive case file');
    }

    public function render()
    {
        return view('livewire.app.information-filed');
    }
}
