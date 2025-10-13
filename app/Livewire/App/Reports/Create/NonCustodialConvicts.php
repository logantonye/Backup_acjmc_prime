<?php

namespace App\Livewire\App\Reports\Create;

use App\Concerns\AccessControl;
use App\Models\NonCustodialConvict;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Component;

class NonCustodialConvicts extends Component
{
    use AccessControl;

    public array $selected = [];

    public ?string $search = null;

    public ?string $startDate = null;

    public ?string $endDate = null;

    public function mount()
    {
        $this->authorize('view non custodial convicts');
    }

    #[Computed]
    public function convicts()
    {
        return $this->getNonCustodialConvictsQuery()
            ->with(['status', 'category'])
            ->when($this->search, function (Builder $query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->when($this->startDate, function (Builder $query) {
                $query->whereDate('admitted_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function (Builder $query) {
                $query->whereDate('admitted_at', '<=', $this->endDate);
            })
            ->latest()
            ->get();
    }

    public function selectAll()
    {
        $this->selected = $this->convicts->pluck('id')->map(fn($id) => (string) $id)->toArray();
    }

    public function unselectAll()
    {
        $this->selected = [];
    }

    public function clearFilters()
    {
        $this->search = null;
        $this->startDate = null;
        $this->endDate = null;
    }

    public function done()
    {
        if (empty($this->selected)) {
            return;
        }

        $selectedConvicts = $this->convicts->whereIn('id', $this->selected)->values();

        $this->dispatch('non-custodial-convicts-updated', $selectedConvicts);
    }

    public function render()
    {
        return view('livewire.app.reports.create.non-custodial-convicts');
    }
}
