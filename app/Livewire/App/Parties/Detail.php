<?php

namespace App\Livewire\App\Parties;

use App\Concerns\AccessControl;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $party;

    public function mount(int $id)
    {
        $this->authorize('view parties');

        $this->party = $this->getPartiesQuery()
            ->with([
                'status',
                'offences',
                'image',
                'partyable',
            ])
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.parties.detail');
    }
}
