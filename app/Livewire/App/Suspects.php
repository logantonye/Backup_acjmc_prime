<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Suspects extends Component
{
    use AccessControl, WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $filter = 'all';

    #[Url]
    public ?string $division = null;

    #[Url]
    public ?string $role = null;

    public ?string $startDate = null;

    public ?string $endDate = null;

    public function mount()
    {
        $this->authorize('view suspects');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStartDate(): void
    {
        $this->resetPage();
    }

    public function updatedEndDate(): void
    {
        $this->resetPage();
    }

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
        $this->resetPage();
    }

    #[On('new_suspect_added')]
    public function updateSuspects()
    {
        unset($this->suspects);
        $this->resetPage();
    }

    #[On('suspect-updated')]
    public function refreshSuspects()
    {
        unset($this->suspects);
        $this->resetPage();
    }

    public function clearDateFilters(): void
    {
        $this->startDate = null;
        $this->endDate = null;
        unset($this->suspects);
        $this->resetPage();
    }

    #[Computed()]
    public function suspects()
    {
        return $this->getSuspectsQuery()
            ->with(['status', 'images', 'profile'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%'.$this->search.'%';
                    $q->where('fname', 'like', $searchTerm)
                        ->orWhere('lname', 'like', $searchTerm)
                        ->orWhere('mname', 'like', $searchTerm)
                        ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm])
                        ->orWhereRaw("CONCAT(fname, ' ', mname, ' ', lname) like ?", [$searchTerm]);
                });
            })
            // ->when($this->filter === 'defendant', function ($query) {
            //     $query->whereHas('status', function ($q) {
            //         $q->where('name', 'like', '%defendant%');
            //     });
            // })
            ->when($this->filter === 'with_warrant', function ($query) {
                $query->where('arrest_warrant', true);
            })
            ->when($this->filter === 'without_warrant', function ($query) {
                $query->where('arrest_warrant', false);
            })
            ->when($this->startDate, function ($query) {
                $query->whereDate('created_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('created_at', '<=', $this->endDate);
            })
            ->when($this->division, function ($query) {
                $query->whereHasMorph('profile', '*', function ($profileQuery) {
                    $profileQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            })
            ->when($this->role, function ($query) {
                $models = static::modelsForAdminRoleFilter($this->role);
                if (! empty($models)) {
                    $query->whereIn('profile_type', $models);
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
    }

    public function render()
    {
        return view('livewire.app.suspects');
    }
}
