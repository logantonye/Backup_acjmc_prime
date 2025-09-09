<?php

namespace App\Livewire\App\Case\Create;

use App\Concerns\AccessControl;
use App\Models\Cases as CasesModel;
use Livewire\Attributes\On;
use Livewire\Component;

class Cases extends Component
{
    use AccessControl;

    public string $search = '';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public string $filter = 'all';

    public array $selected = [];

    public string $eventPrefix = 'cases';

    public function mount(string $eventPrefix = 'cases')
    {
        $this->eventPrefix = $eventPrefix;
        $this->resetFilters();
        $this->authorize('view cases');
    }

    #[On('new_case_added')]
    public function refreshCasesList($caseData = null)
    {
        // Clear any existing selections since we're refreshing
        $this->selected = [];

        // Reset to 'all' filter to ensure new case is visible
        $this->filter = 'all';

        // Clear search to make sure new case appears in list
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
        $this->selected = $this->getCases()->pluck('id')->map(fn ($id) => (string) $id)->toArray();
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

        $selectedCases = CasesModel::whereIn('id', $this->selected)->get();
        $this->dispatch($this->eventPrefix.'-selected', $selectedCases);
        $this->resetFilters();
    }

    protected function getCases()
    {
        return $this->getCasesQuery()
            ->with(['category', 'status'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('court_number', 'like', "%{$this->search}%")
                        ->orWhere('charge_number', 'like', "%{$this->search}%")
                        ->orWhere('court_name', 'like', "%{$this->search}%")
                        ->orWhere('magistrate_name', 'like', "%{$this->search}%");
                });
            })
            ->when($this->startDate, fn ($query) => $query->whereDate('created_at', '>=', $this->startDate))
            ->when($this->endDate, fn ($query) => $query->whereDate('created_at', '<=', $this->endDate))
            ->when($this->filter !== 'all', function ($query) {
                if ($this->filter === 'with_court_number') {
                    $query->whereNotNull('court_number');
                } elseif ($this->filter === 'without_court_number') {
                    $query->whereNull('court_number');
                } elseif ($this->filter === 'disposed') {
                    $query->whereNotNull('disposed_at');
                } elseif ($this->filter === 'active') {
                    $query->whereNull('disposed_at');
                }
            })
            ->latest()
            ->get();
    }

    public function render()
    {
        return view('livewire.app.case.create.cases', [
            'cases' => $this->getCases(),
        ]);
    }
}
