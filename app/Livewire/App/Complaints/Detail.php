<?php

namespace App\Livewire\App\Complaints;

use App\Concerns\AccessControl;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $complaint;

    public function mount(int $id)
    {
        $this->authorize('view complaints');
        $this->complaint = $this->getComplaintsQuery()
            ->with([
                'suspects' => ['images'],
                'status',
                'offences',
                'officers',
                'victims' => ['image'],
                'witnesses' => ['image'],
                'files',
                'creator',
            ])
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.complaints.detail');
    }
}
