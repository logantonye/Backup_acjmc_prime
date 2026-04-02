<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class TransferredCases extends Component
{
    use AccessControl, WithPagination;

    #[Url]
    public ?string $role = null;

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
            ->when($this->role, function ($query) {
                $models = static::modelsForAdminRoleFilter($this->role);
                if (! empty($models)) {
                    $query->whereIn('complaint_from_type', $models);
                }
            })
            ->orderBy('created_at', 'asc')
            ->paginate(10);
    }

    public function render()
    {
        return view('livewire.app.transferred-cases');
    }
}
