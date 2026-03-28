<?php

namespace App\Livewire\App\Case\Create;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Parties extends Component
{
    use AccessControl;

    public string $search = '';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public string $filter = 'all';

    public array $selected = [];

    public function mount()
    {
        $this->authorize('view parties');
    }

    #[Computed]
    public function parties()
    {
        return $this->getPartiesQuery()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('fname', 'like', "%{$this->search}%")
                        ->orWhere('mname', 'like', "%{$this->search}%")
                        ->orWhere('lname', 'like', "%{$this->search}%")
                        ->orWhere('prosecutor', 'like', "%{$this->search}%")
                        ->orWhere('division', 'like', "%{$this->search}%");
                });
            })
            ->when($this->startDate, fn ($query) => $query->whereDate('created_at', '>=', $this->startDate))
            ->when($this->endDate, fn ($query) => $query->whereDate('created_at', '<=', $this->endDate))
            ->when($this->filter !== 'all', function ($query) {
                if ($this->filter === 'with_email') {
                    $query->whereNotNull('email');
                } elseif ($this->filter === 'without_email') {
                    $query->whereNull('email');
                }
            })
            ->latest()
            ->get();
    }

    #[On('party-created-broadcast')]
    public function handlePartyCreated($partyData)
    {
        // Just refresh parties list to show new party
        unset($this->parties);
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->startDate = null;
        $this->endDate = null;
        $this->filter = 'all';
        $this->selected = [];
        unset($this->parties); // Force recompute
    }

    public function selectAll()
    {
        $this->selected = $this->parties->pluck('id')->map(fn ($id) => (string) $id)->toArray();
    }

    public function unselectAll()
    {
        $this->selected = [];
    }

    public function toggleFilter($filter)
    {
        $this->filter = $filter;
        $this->selected = [];
        unset($this->parties); // Force recompute
    }

    public function done()
    {
        if (empty($this->selected)) {
            return;
        }

        $selectedParties = $this->parties->whereIn('id', $this->selected)->values();

        // Dispatch selected parties to PartyLinker component
        $this->dispatch('parties-updated', $selectedParties->toArray());
        $this->clearFilters();
    }

    public function render()
    {
        return view('livewire.app.case.create.parties');
    }
}
