<?php

namespace App\Livewire\App\Suspects;

use App\Concerns\AccessControl;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $suspect;

    public function mount(int $id)
    {
        $this->suspect = $this->getSuspectsQuery()
            ->with([
                'surety',
                'complaints',
                'offenceCategory',
            ])
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.suspects.detail');
    }
}
