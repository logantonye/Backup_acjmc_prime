<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\CaseCategory;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Cases extends Component
{
    use AccessControl, WithPagination;

    public string $search = '';

    public string $selectedCategory = 'all';

    public string $selectedStatus = 'all';

    public string $selectedBailStatus = 'all';

    public string $selectedOwner = 'all';

    #[Url]
    public ?string $division = null;

    public string $sortBy = 'created_at';

    public string $sortDirection = 'desc';

    public function mount()
    {
        $this->authorize('view cases');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedCategory()
    {
        $this->resetPage();
    }

    public function updatedSelectedStatus()
    {
        $this->resetPage();
    }

    public function updatedSelectedBailStatus()
    {
        $this->resetPage();
    }

    public function updatedSelectedOwner()
    {
        $this->resetPage();
    }

    public function setCategory($category)
    {
        $this->selectedCategory = $category;
        $this->resetPage();
    }

    public function setStatus($status)
    {
        $this->selectedStatus = $status;
        $this->resetPage();
    }

    public function setBailStatus($bailStatus)
    {
        $this->selectedBailStatus = $bailStatus;
        $this->resetPage();
    }

    public function setOwner($owner)
    {
        $this->selectedOwner = $owner;
        $this->resetPage();
    }

    public function sortBy($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->selectedCategory = 'all';
        $this->selectedStatus = 'all';
        $this->selectedBailStatus = 'all';
        $this->selectedOwner = 'all';
        $this->sortBy = 'created_at';
        $this->sortDirection = 'desc';
        $this->resetPage();
    }

    #[On('case-updated')]
    public function refreshCases(): void
    {
        // Simply refresh the component to show updated data
        $this->dispatch('$refresh');
    }

    #[Computed()]
    public function cases()
    {
        return $this->getCasesQuery()
            ->with([
                'category',
                'status',
                'bailStatus',
                'parties' => fn($query) => $query->limit(2),
                'quarter',
            ])->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('magistrate_name', 'like', '%' . $this->search . '%')
                        ->orWhere('court_name', 'like', '%' . $this->search . '%')
                        ->orWhere('court_number', 'like', '%' . $this->search . '%')
                        ->orWhere('charge_number', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->selectedCategory !== 'all', function ($query) {
                $query->whereHas('category', function ($q) {
                    $q->where('name', $this->selectedCategory);
                });
            })
            ->when($this->selectedStatus !== 'all', function ($query) {
                $query->whereHas('status', function ($q) {
                    $q->where('name', $this->selectedStatus);
                });
            })
            ->when($this->selectedBailStatus !== 'all', function ($query) {
                $query->whereHas('bailStatus', function ($q) {
                    $q->where('name', $this->selectedBailStatus);
                });
            })
            ->when($this->selectedOwner !== 'all', function ($query) {
                // Parse the selectedOwner which is in format "type:id"
                $parts = explode(':', $this->selectedOwner);
                if (count($parts) === 2) {
                    $query->where('caseable_type', $parts[0])
                        ->where('caseable_id', $parts[1]);
                }
            })
            ->when($this->division, function ($query) {
                $query->whereHasMorph('caseable', '*', function ($caseableQuery) {
                    $caseableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(15);
    }

    #[Computed()]
    public function owners()
    {
        return $this->getCasesQuery()
            ->with('caseable')
            ->get()
            ->map(function ($case) {
                if ($case->caseable) {
                    return [
                        'value' => $case->caseable_type . ':' . $case->caseable_id,
                        'label' => method_exists($case->caseable, 'fullName')
                            ? $case->caseable->fullName()
                            : ($case->caseable->name ?? 'Unknown'),
                    ];
                }

                return null;
            })
            ->filter()
            ->unique('value')
            ->values()
            ->toArray();
    }

    #[Computed()]
    public function categories()
    {
        return CaseCategory::all(['id', 'name']);
    }

    #[Computed()]
    public function statuses()
    {
        return \App\Models\CaseStatus::all(['id', 'name']);
    }

    #[Computed()]
    public function bailStatuses()
    {
        return \App\Models\BailStatus::all(['id', 'name']);
    }

    public function render()
    {
        return view('livewire.app.cases');
    }
}
