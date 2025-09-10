<?php

namespace App\Livewire\App\CourtCases;

use Livewire\Component;
use App\Concerns\AccessControl;

class Detail extends Component
{
    use AccessControl;

    public $case;

    public function mount(int $id)
    {
        $this->authorize('view court cases');
        $this->case = $this->getCourtCasesQuery()
            ->with([
                'parties',
                'status',
                'quarter',
                'detentionCenter',
            ])
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.court-cases.detail');
    }
}
