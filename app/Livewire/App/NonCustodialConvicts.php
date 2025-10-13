<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\InmateCategory;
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
    public string $statusFilter = 'all';

    #[Url]
    public string $categoryFilter = 'all';

    #[Url]
    public string $genderFilter = 'all';

    #[Url]
    public string $dateFilter = 'all';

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

    public function updatedDateFilter(): void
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

    public function setDateFilter(string $filter): void
    {
        $this->dateFilter = $filter;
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
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        // ->orWhere('custody_number', 'like', '%' . $this->search . '%')
                        ->orWhere('charge_number', 'like', '%' . $this->search . '%')
                        ->orWhere('prosecuting_agency', 'like', '%' . $this->search . '%');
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
            ->when($this->dateFilter !== 'all', function ($query) {
                switch ($this->dateFilter) {
                    case 'this_week':
                        $query->whereBetween('admitted_at', [now()->startOfWeek(), now()->endOfWeek()]);
                        break;
                    case 'this_month':
                        $query->whereBetween('admitted_at', [now()->startOfMonth(), now()->endOfMonth()]);
                        break;
                    case 'this_year':
                        $query->whereBetween('admitted_at', [now()->startOfYear(), now()->endOfYear()]);
                        break;
                    case 'released':
                        $query->whereNotNull('released_at');
                        break;
                    case 'not_released':
                        $query->whereNull('released_at');
                        break;
                }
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
        return InmateCategory::all(['id', 'name']);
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
