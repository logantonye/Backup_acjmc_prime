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

    #[Computed()]
    public function complaints()
    {
        return $this->getComplaintsQuery()
            ->with(['status', 'offences', 'creator'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%' . $this->search . '%';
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
                $query->where('complaint_type', $this->selectedOwner);
            })
            ->orderBy('created_at', 'asc')
            ->paginate(15);
    }

    #[Computed()]
    public function owners()
    {
        return $this->getComplaintsQuery()
            ->select('complaint_type')
            ->distinct()
            ->pluck('complaint_type')
            ->map(function ($type) {
                // Convert class name to readable format
                $parts = explode('\\', $type);
                return [
                    'value' => $type,
                    'label' => end($parts),
                ];
            })
            ->toArray();
    }

    public function render()
    {
        return view('livewire.app.complaints');
    }
}
