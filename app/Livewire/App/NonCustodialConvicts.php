<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\NonCustodialConvictCategory;
use App\Models\NonCustodialConvictStatus;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class NonCustodialConvicts extends Component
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

    #[Url]
    public string $releaseFilter = 'all';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public function mount()
    {
        $this->authorize('view non custodial convicts');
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

    public function updatedReleaseFilter(): void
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

    public function setReleaseFilter(string $filter): void
    {
        $this->releaseFilter = $filter;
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
        $this->statusFilter = 'all';
        $this->categoryFilter = 'all';
        $this->genderFilter = 'all';
        $this->releaseFilter = 'all';
        $this->startDate = null;
        $this->endDate = null;
        $this->resetPage();
    }

    #[Computed()]
    public function convicts()
    {
        return $this->getNonCustodialConvictsQuery()
            ->with(['status', 'category', 'image', 'offences'])
            ->when($this->division, function ($query) {
                $query->whereHasMorph('convictable', '*', function ($convictableQuery) {
                    $convictableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            })
            ->when($this->role, function ($query) {
                $models = static::modelsForAdminRoleFilter($this->role);
                if (! empty($models)) {
                    $query->whereIn('convictable_type', $models);
                }
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        // ->orWhere('custody_number', 'like', '%' . $this->search . '%')
                        ->orWhere('charge_number', 'like', '%'.$this->search.'%')
                        ->orWhere('prosecuting_agency', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->statusFilter !== 'all', function ($query) {
                $query->where('convict_status_id', $this->statusFilter);
            })
            ->when($this->categoryFilter !== 'all', function ($query) {
                $query->where('convict_category_id', $this->categoryFilter);
            })
            ->when($this->genderFilter !== 'all', function ($query) {
                $query->where('gender', $this->genderFilter);
            })
            ->when($this->releaseFilter !== 'all', function ($query) {
                if ($this->releaseFilter === 'released') {
                    $query->whereNotNull('released_at');
                } elseif ($this->releaseFilter === 'not_released') {
                    $query->whereNull('released_at');
                }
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
        return NonCustodialConvictStatus::all(['id', 'name']);
    }

    #[Computed()]
    public function categories()
    {
        return NonCustodialConvictCategory::all(['id', 'name']);
    }

    #[Computed()]
    public function genders()
    {
        return $this->getNonCustodialConvictsQuery()
            ->whereNotNull('gender')
            ->distinct()
            ->pluck('gender')
            ->filter()
            ->sort()
            ->values();
    }

    public function render()
    {
        return view('livewire.app.non-custodial-convicts');
    }
}
