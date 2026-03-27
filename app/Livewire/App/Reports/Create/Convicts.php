<?php

namespace App\Livewire\App\Reports\Create;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Convicts extends Component
{
    use AccessControl;

    public string $search = '';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public string $filter = 'all';

    public array $selected = [];

    public function mount()
    {
        $this->authorize('view convicts');
    }

    #[Computed]
    public function convicts()
    {
        return $this->getConvictsQuery()
            ->with(['status', 'category'])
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
                if ($this->filter === 'with_status') {
                    $query->whereNotNull('status_id');
                } elseif ($this->filter === 'without_status') {
                    $query->whereNull('status_id');
                }
            })
            ->latest()
            ->get();
    }

    #[On('convict-created-broadcast')]
    public function handleConvictCreated($convictData)
    {
        // Just refresh convicts list to show new convict
        unset($this->convicts);
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->startDate = null;
        $this->endDate = null;
        $this->filter = 'all';
        $this->selected = [];
        unset($this->convicts); // Force recompute
    }

    public function selectAll()
    {
        $this->selected = $this->convicts->pluck('id')->map(fn ($id) => (string) $id)->toArray();
    }

    public function unselectAll()
    {
        $this->selected = [];
    }

    public function toggleFilter($filter)
    {
        $this->filter = $filter;
        $this->selected = [];
        unset($this->convicts); // Force recompute
    }

    public function done()
    {
        if (empty($this->selected)) {
            return;
        }

        $selectedConvicts = $this->convicts->whereIn('id', $this->selected)->values();

        // Dispatch selected convicts to ConvictLinker component
        $this->dispatch('convicts-updated', $selectedConvicts->toArray());
        $this->clearFilters();
    }

    public function render()
    {
        return view('livewire.app.reports.create.convicts');
    }
}
