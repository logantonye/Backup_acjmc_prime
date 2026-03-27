<?php

namespace App\Livewire\App\Inmates\Create;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Inmates extends Component
{
    use AccessControl;

    public string $search = '';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public string $filter = 'all';

    public array $selected = [];

    public function mount()
    {
        $this->authorize('view inmates');
    }

    #[Computed]
    public function inmates()
    {
        return $this->getInmatesQuery()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('custody_number', 'like', "%{$this->search}%")
                        ->orWhere('charge_number', 'like', "%{$this->search}%");
                });
            })
            ->when($this->startDate, fn ($query) => $query->whereDate('admitted_at', '>=', $this->startDate))
            ->when($this->endDate, fn ($query) => $query->whereDate('admitted_at', '<=', $this->endDate))
            ->when($this->filter !== 'all', function ($query) {
                if ($this->filter === 'released') {
                    $query->whereNotNull('released_at');
                } elseif ($this->filter === 'active') {
                    $query->whereNull('released_at');
                } elseif ($this->filter === 'with_sentence') {
                    $query->whereNotNull('sentence');
                }
            })
            ->with(['status', 'category'])
            ->latest('admitted_at')
            ->get();
    }

    #[On('inmate-created-broadcast')]
    public function handleInmateCreated($inmateData)
    {
        // Just refresh inmates list to show new inmate
        unset($this->inmates);
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->startDate = null;
        $this->endDate = null;
        $this->filter = 'all';
        $this->selected = [];
        unset($this->inmates); // Force recompute
    }

    public function selectAll()
    {
        $this->selected = $this->inmates->pluck('id')->map(fn ($id) => (string) $id)->toArray();
    }

    public function unselectAll()
    {
        $this->selected = [];
    }

    public function toggleFilter($filter)
    {
        $this->filter = $filter;
        $this->selected = [];
        unset($this->inmates); // Force recompute
    }

    public function done()
    {
        if (empty($this->selected)) {
            return;
        }

        $selectedInmates = $this->inmates->whereIn('id', $this->selected)->values();

        // Dispatch selected inmates to InmateLinker component
        $this->dispatch('inmates-updated', $selectedInmates->toArray());
        $this->clearFilters();
    }

    public function render()
    {
        return view('livewire.app.inmates.create.inmates');
    }
}
