<?php

namespace App\Livewire\App\CourtCases;

use App\Concerns\AccessControl;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $case;

    public function mount(int $id)
    {
        $this->authorize('view court cases');
        $this->case = $this->getCourtCasesQuery()
            ->with([
                'parties' => ['image'],
                'status',
                'quarter',
                'detentionCenter',
                'category',
            ])
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.court-cases.detail');
    }
}
