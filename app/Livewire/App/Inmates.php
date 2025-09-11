<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Inmates extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('view inmates');
    }

    #[Computed()]
    public function inmates()
    {
        return $this->getInmatesQuery()
            ->with(['status', 'category', 'image', 'offences'])
            ->get();
    }

    public function render()
    {
        return view('livewire.app.inmates');
    }
}
