<?php

namespace App\Livewire\App\CourtCase\Create;

use App\Concerns\AccessControl;
use App\Models\CourtCase;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class CourtCases extends Component
{
    use AccessControl;

    public string $search = '';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public string $filter = 'all';

    public array $selected = [];

    public string $eventPrefix = 'court-cases';

    public function mount(string $eventPrefix = 'court-cases')
    {
        $this->eventPrefix = $eventPrefix;
        $this->resetFilters();

        try {
            $this->authorize('view court cases');
        } catch (\Exception $e) {
            abort(403);
        }
    }

    #[On('new_court_case_added')]
    public function refreshCasesList($caseData = null)
    {
        $this->selected = [];
        $this->filter = 'all';
        $this->search = '';
        unset($this->cases);
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->startDate = null;
        $this->endDate = null;
        $this->filter = 'all';
        $this->selected = [];
    }

    public function selectAll()
    {
        $this->selected = $this->cases
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->toArray();
    }

    public function unselectAll()
    {
        $this->selected = [];
    }

    public function toggleFilter($filter)
    {
        $this->filter = $filter;
        $this->selected = [];
        unset($this->cases);
    }

    public function done()
    {
        if (empty($this->selected)) {
            return;
        }

        $selectedCases = CourtCase::whereIn('id', $this->selected)
            ->with(['status', 'category'])
            ->get();

        $this->dispatch($this->eventPrefix.'-selected', $selectedCases);
        $this->resetFilters();
    }

    #[Computed]
    public function cases()
    {
        $query = $this->getCourtCasesQuery();

        return $query
            ->with(['status', 'category'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('charge_number', 'like', "%{$this->search}%")
                        ->orWhere('court_name', 'like', "%{$this->search}%")
                        ->orWhere('judge_name', 'like', "%{$this->search}%");
                });
            })
            ->when(
                $this->startDate,
                fn ($query) => $query->whereDate(
                    'created_at',
                    '>=',
                    $this->startDate,
                ),
            )
            ->when(
                $this->endDate,
                fn ($query) => $query->whereDate(
                    'created_at',
                    '<=',
                    $this->endDate,
                ),
            )
            ->when($this->filter !== 'all', function ($query) {
                if ($this->filter === 'with_charge_number') {
                    $query
                        ->whereNotNull('charge_number')
                        ->where('charge_number', '!=', '');
                } elseif ($this->filter === 'without_charge_number') {
                    $query->where(function ($q) {
                        $q->whereNull('charge_number')->orWhere(
                            'charge_number',
                            '',
                        );
                    });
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
        return view('livewire.app.court-case.create.court-cases');
    }
}
