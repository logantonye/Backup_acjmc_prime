<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class Divisions extends Component
{
    use AccessControl, WithPagination;

    public $search = '';

    public $roleFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'roleFilter' => ['except' => ''],
    ];

    public function mount()
    {
        $this->authorize('view divisions');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRoleFilter()
    {
        $this->resetPage();
    }

    #[\Livewire\Attributes\Computed()]
    public function divisions()
    {
        return $this->getDivisionsQuery()
            ->when($this->search, function ($query) {
                $query->where('profileable_type', 'like', '%' . $this->search . '%')
                    ->orWhereHas('profile', function ($subQ) {
                        $subQ->where('name', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->roleFilter, function ($query) {
                $query->where('profileable_type', $this->roleFilter);
            })
            ->paginate(10);
    }

    #[Computed()]
    public function profiles()
    {
        return $this->getAccessControlModels('view divisions');
    }

    public function render()
    {
        return view('livewire.app.divisions');
    }
}
