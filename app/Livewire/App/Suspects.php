<?php

namespace App\Livewire\App;

use App\Traits\CommissionerAccess;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Suspects extends Component
{
    use CommissionerAccess;

    #[Computed()]
    public function suspects()
    {
        return $this->getSuspectsQuery()
            ->with(['status', 'images'])
            ->get();
    }

    public function render()
    {
        return view('livewire.app.suspects');
    }
}
