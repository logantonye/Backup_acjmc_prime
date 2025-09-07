<?php

namespace App\Livewire\App\Complaints\Create;

use App\Concerns\AccessControl;
use App\Models\Suspect;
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
        $this->resetFilters();
        $this->authorize('view suspects');
    }

    #[On('new_suspect_added')]
    public function refreshSuspectsList($suspectData = null)
    {
        // Clear any existing selections since we're refreshing
        $this->selected = [];

        // Reset to 'all' filter to ensure new suspect is visible
        $this->filter = 'all';

        // Clear search to make sure new suspect appears in list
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
        $this->selected = $this->getSuspects()->pluck('id')->map(fn ($id) => (string) $id)->toArray();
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

        $selectedSuspects = Suspect::whereIn('id', $this->selected)->get();
        $this->dispatch('suspects-selected', $selectedSuspects);
        $this->resetFilters();
    }

    protected function getSuspects()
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

    public function render()
    {
        return view('livewire.app.complaints.create.suspects', [
            'suspects' => $this->getSuspects(),
        ]);
    }
}
