<?php

namespace App\Livewire\App\Complaints\Create;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Suspects extends Component
{
    use AccessControl;

    public string $search = '';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public string $filter = 'all';

    public array $selected = [];

    public function mount()
    {
        $this->authorize('view suspects');
    }

    #[Computed]
    public function suspects()
    {
        return $this->getSuspectsQuery()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('fname', 'like', "%{$this->search}%")
                        ->orWhere('mname', 'like', "%{$this->search}%")
                        ->orWhere('lname', 'like', "%{$this->search}%");
                });
            })
            ->when($this->startDate, fn ($query) => $query->whereDate('created_at', '>=', $this->startDate))
            ->when($this->endDate, fn ($query) => $query->whereDate('created_at', '<=', $this->endDate))
            ->when($this->filter !== 'all', function ($query) {
                if ($this->filter === 'with_warrant') {
                    $query->where('arrest_warrant', true);
                } elseif ($this->filter === 'without_warrant') {
                    $query->where('arrest_warrant', false);
                }
            })
            ->latest()
            ->get();
    }

    #[On('suspect-created-broadcast')]
    public function handleSuspectCreated($suspectData)
    {
        // Just refresh suspects list to show new suspect
        unset($this->suspects);
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->startDate = null;
        $this->endDate = null;
        $this->filter = 'all';
        $this->selected = [];
        unset($this->suspects); // Force recompute
    }

    public function selectAll()
    {
        $this->selected = $this->suspects->pluck('id')->map(fn ($id) => (string) $id)->toArray();
    }

    public function unselectAll()
    {
        $this->selected = [];
    }

    public function toggleFilter($filter)
    {
        $this->filter = $filter;
        $this->selected = [];
        unset($this->suspects); // Force recompute
    }

    public function done()
    {
        if (empty($this->selected)) {
            return;
        }

        $selectedSuspects = $this->suspects->whereIn('id', $this->selected)->values();

        // Dispatch selected suspects to SuspectLinker component
        $this->dispatch('suspects-updated', $selectedSuspects->toArray());
        $this->clearFilters();
    }

    public function render()
    {
        return view('livewire.app.complaints.create.suspects');
    }
}
