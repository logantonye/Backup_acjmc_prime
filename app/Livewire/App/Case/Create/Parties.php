<?php

namespace App\Livewire\App\Case\Create;

use App\Concerns\AccessControl;
use App\Models\Party;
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
        $this->resetFilters();
        $this->authorize('view parties');
    }

    #[On('new_party_added')]
    public function refreshPartiesList($partyData = null)
    {
        // Clear any existing selections since we're refreshing
        $this->selected = [];

        // Reset to 'all' filter to ensure new party is visible
        $this->filter = 'all';

        // Clear search to make sure new party appears in list
        $this->search = '';

        // Refresh the component to show the updated list
        $this->dispatch('$refresh');

        // Dispatch event to update parent components about selection changes
        $this->dispatch('selection-updated');
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->startDate = null;
        $this->endDate = null;
        $this->filter = 'all';
        $this->selected = [];
        $this->dispatch('selection-updated');
    }

    public function selectAll()
    {
        $this->selected = $this->getParties()->pluck('id')->map(fn ($id) => (string) $id)->toArray();
        $this->dispatch('selection-updated');
    }

    public function unselectAll()
    {
        $this->selected = [];
        $this->dispatch('selection-updated');
    }

    public function toggleFilter($filter)
    {
        $this->filter = $filter;
        $this->dispatch('selection-updated');
    }

    public function done()
    {
        if (empty($this->selected)) {
            return;
        }

        $selectedParties = Party::whereIn('id', $this->selected)->get();
        $this->dispatch('parties-selected', $selectedParties);
        $this->resetFilters();
    }

    protected function getParties()
    {
        return $this->getPartiesQuery()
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
                if ($this->filter === 'with_email') {
                    $query->whereNotNull('email');
                } elseif ($this->filter === 'without_email') {
                    $query->whereNull('email');
                }
            })
            ->latest()
            ->get();
    }

    public function render()
    {
        return view('livewire.app.case.create.parties', [
            'parties' => $this->getParties(),
        ]);
    }
}
