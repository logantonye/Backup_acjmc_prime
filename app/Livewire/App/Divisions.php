<?php

namespace App\Livewire\App;

use App\Models\Profiles\Police;
use Livewire\Component;
use Livewire\WithPagination;

class Divisions extends Component
{
    use WithPagination;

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
        return Police::query()
            ->with(['user' => ['roles']])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('fname', 'like', '%' . $this->search . '%')
                        ->orWhere('lname', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->roleFilter, function ($query) {
                $query->whereHas('user.roles', function ($q) {
                    $q->where('name', $this->roleFilter);
                });
            })
            ->paginate(10);
    }

    public function render()
    {
        return view('livewire.app.divisions');
    }
}
