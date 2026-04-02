<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Complaints extends Component
{
    use AccessControl, WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $filter = 'all';

    #[Url]
    public string $selectedOwner = 'all';

    #[Url]
    public ?string $division = null;

    #[Url]
    public ?string $role = null;

    public ?string $startDate = null;

    public ?string $endDate = null;

    public function mount()
    {
        $this->authorize('view complaints');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedOwner(): void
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

    public function setOwner(string $owner): void
    {
        $this->selectedOwner = $owner;
        $this->resetPage();
    }

    public function clearDateFilters(): void
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->resetPage();
    }

    #[Computed()]
    public function complaints()
    {
        return $this->getComplaintsQuery()
            ->with(['status', 'offences', 'creator'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%'.$this->search.'%';
                    $q->where('title', 'like', $searchTerm)
                        ->orWhere('description', 'like', $searchTerm)
                        ->orWhere('crime_number', 'like', $searchTerm)
                        ->orWhere('location', 'like', $searchTerm)
                        ->orWhereHas('offences', function ($offenceQuery) use ($searchTerm) {
                            $offenceQuery->where('name', 'like', $searchTerm);
                        })
                        ->orWhereHas('creator', function ($creatorQuery) use ($searchTerm) {
                            $creatorQuery->where('fname', 'like', $searchTerm)
                                ->orWhere('lname', 'like', $searchTerm)
                                ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm]);
                        });
                });
            })
            ->when($this->filter === 'under_investigation', function ($query) {
                $query->whereHas('status', function ($q) {
                    $q->where('name', 'like', '%under investigation%')
                        ->orWhere('name', 'like', '%investigation%');
                });
            })
            ->when($this->filter === 'concluded_investigation', function ($query) {
                $query->whereHas('status', function ($q) {
                    $q->where('name', 'like', '%concluded%')
                        ->orWhere('name', 'like', '%completed%');
                });
            })
            ->when($this->filter === 'charged_to_court', function ($query) {
                $query->whereHas('status', function ($q) {
                    $q->where('name', 'like', '%charged%')
                        ->orWhere('name', 'like', '%court%');
                });
            })
            ->when($this->filter === 'open', function ($query) {
                $query->whereHas('status', function ($q) {
                    $q->where('name', 'like', '%open%')
                        ->orWhere('name', 'like', '%active%');
                });
            })
            ->when($this->filter === 'closed', function ($query) {
                $query->whereHas('status', function ($q) {
                    $q->where('name', 'like', '%closed%')
                        ->orWhere('name', 'like', '%resolved%');
                });
            })
            ->when($this->selectedOwner !== 'all', function ($query) {
                // Parse the selectedOwner which is in format "type:id"
                $parts = explode(':', $this->selectedOwner);
                if (count($parts) === 2) {
                    $query->where('complaint_type', $parts[0])
                        ->where('complaint_id', $parts[1]);
                }
            })
            ->when($this->startDate, function ($query) {
                $query->whereDate('created_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('created_at', '<=', $this->endDate);
            })
            ->when($this->division, function ($query) {
                // Filter by division - check owner's profile relationship
                $query->where(function ($q) {
                    $q->whereHasMorph('owner', '*', function ($ownerQuery) {
                        $ownerQuery->whereHas('user', function ($userQuery) {
                            $userQuery->where('id', $this->division);
                        });
                    });
                });
            })
            ->when($this->role, function ($query) {
                $models = static::modelsForAdminRoleFilter($this->role);
                if (! empty($models)) {
                    $query->whereIn('complaint_type', $models);
                }
            })
            ->orderBy('created_at', 'asc')
            ->paginate(15);
    }

    #[Computed()]
    public function owners()
    {
        return $this->getComplaintsQuery()
            ->with('owner')
            ->get()
            ->map(function ($complaint) {
                if ($complaint->owner) {
                    return [
                        'value' => $complaint->complaint_type.':'.$complaint->complaint_id,
                        'label' => method_exists($complaint->owner, 'fullName')
                            ? $complaint->owner->fullName()
                            : ($complaint->owner->name ?? 'Unknown'),
                    ];
                }

                return null;
            })
            ->filter()
            ->unique('value')
            ->values()
            ->toArray();
    }

    public function render()
    {
        return view('livewire.app.complaints');
    }
}
