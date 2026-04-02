<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\InmateCategory;
use App\Models\InmateStatus;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Inmates extends Component
{
    use AccessControl, WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public ?string $division = null;

    #[Url]
    public ?string $role = null;

    #[Url]
    public string $statusFilter = 'all';

    #[Url]
    public string $categoryFilter = 'all';

    #[Url]
    public string $genderFilter = 'all';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public function mount()
    {
        $this->authorize('view inmates');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatedGenderFilter(): void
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

    public function setStatusFilter(string $filter): void
    {
        $this->statusFilter = $filter;
        $this->resetPage();
    }

    public function setCategoryFilter(string $filter): void
    {
        $this->categoryFilter = $filter;
        $this->resetPage();
    }

    public function setGenderFilter(string $filter): void
    {
        $this->genderFilter = $filter;
        $this->resetPage();
    }

    public function clearDateFilters(): void
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->division = null;
        $this->statusFilter = 'all';
        $this->categoryFilter = 'all';
        $this->genderFilter = 'all';
        $this->startDate = null;
        $this->endDate = null;
        $this->resetPage();
    }

    #[Computed()]
    public function inmates()
    {
        return $this->getInmatesQuery()
            ->with(['status', 'category', 'image', 'offences'])
            ->when($this->division, function ($query) {
                $query->whereHasMorph('inmateable', '*', function ($inmateableQuery) {
                    $inmateableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            })
            ->when($this->role, function ($query) {
                $models = static::modelsForAdminRoleFilter($this->role);
                if (! empty($models)) {
                    $query->whereIn('inmateable_type', $models);
                }
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('custody_number', 'like', '%'.$this->search.'%')
                        ->orWhere('charge_number', 'like', '%'.$this->search.'%')
                        ->orWhere('prosecuting_agency', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->statusFilter !== 'all', function ($query) {
                $query->where('inmate_status_id', $this->statusFilter);
            })
            ->when($this->categoryFilter !== 'all', function ($query) {
                $query->where('inmate_category_id', $this->categoryFilter);
            })
            ->when($this->genderFilter !== 'all', function ($query) {
                $query->where('gender', $this->genderFilter);
            })
            ->when($this->startDate, function ($query) {
                $query->whereDate('admitted_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('admitted_at', '<=', $this->endDate);
            })
            ->latest('admitted_at')
            ->paginate(20);
    }

    #[Computed()]
    public function statuses()
    {
        return InmateStatus::all(['id', 'name']);
    }

    #[Computed()]
    public function categories()
    {
        return InmateCategory::all(['id', 'name']);
    }

    #[Computed()]
    public function genders()
    {
        return ['male', 'female'];
    }

    public function render()
    {
        return view('livewire.app.inmates');
    }
}
