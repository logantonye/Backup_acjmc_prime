<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Component;
use Livewire\Attributes\Computed;

class Messages extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('message');
    }

    #[Computed]
    public function profiles()
    {
        return $this->getMessageProfilesQuery()->get();
    }

    public function render()
    {
        return view('livewire.app.messages');
    }
}
