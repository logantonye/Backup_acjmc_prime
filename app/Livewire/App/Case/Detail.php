<?php

namespace App\Livewire\App\Case;

use App\Concerns\AccessControl;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $case;

    public function mount(int $id)
    {
        $this->authorize('view cases');
        $this->case = $this->getCasesQuery()
            ->with([
                'parties',
                'status',
                'category',
                'quarter',
                'detentionCenter',
                'chargeNumbers',
            ])
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.case.detail');
    }
}
