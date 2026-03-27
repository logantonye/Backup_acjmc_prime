<?php

namespace App\Livewire\App\Suspects;

use App\Concerns\AccessControl;
use App\SuspectStatus;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Detention extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('view suspects');
    }

    #[Computed()]
    public function suspects()
    {
        return $this->getSuspectsQuery()
            ->where('suspect_status_id', SuspectStatus::IN_DETENTION->value)
            ->get();
    }

    public function render()
    {
        return view('livewire.app.suspects.detention');
    }
}
