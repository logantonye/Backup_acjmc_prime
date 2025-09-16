<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class TransferredCases extends Component
{
    use AccessControl, WithPagination;

    public function mount()
    {
        $this->authorize('view transferred complaints');
    }

    #[Computed()]
    public function complaints()
    {
        return $this->getComplaintTransferredQuery()
            ->with(['status', 'offences', 'owner', 'from'])
            ->whereNotNull('complaint_from_id')
            ->orderBy('created_at', 'asc')
            ->paginate(10);
    }

    public function render()
    {
        return view('livewire.app.transferred-cases');
    }
}
