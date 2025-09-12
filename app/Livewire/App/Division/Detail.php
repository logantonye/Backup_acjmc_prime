<?php

namespace App\Livewire\App\Division;

use App\Concerns\AccessControl;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $division;

    public function mount(int $id)
    {
        $this->authorize('view divisions');
        $this->division = $this->getDivisionsQuery()
            ->findOrFail($id);
        $relationships = [];
        dd('Hold up bro, Unfinished business here');
        // foreach ($e as $item) {

        // }
    }

    public function render()
    {
        return view('livewire.app.division.detail');
    }
}
