<?php

namespace App\Livewire\App\NonCustodialReports\PreSentenceSupervisionIntakeForm;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ListPage extends Component
{
    use AccessControl, WithPagination;

    #[Url]
    public string $search = '';

    public function mount()
    {
        $this->authorize('view non custodial reports');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function reports()
    {
        return $this->getPreSentenceSupervisionIntakeFormQuery()
            ->with(['reportable'])
            ->when($this->search, function ($query) {
                $searchTerm = '%' . $this->search . '%';
                $query->where(function ($searchQuery) use ($searchTerm) {
                    $searchQuery->where('defendant_name', 'like', $searchTerm)
                        ->orWhere('officer_name', 'like', $searchTerm)
                        ->orWhere('officer_rank', 'like', $searchTerm)
                        ->orWhere('offences', 'like', $searchTerm)
                        ->orWhere('charge_numbers', 'like', $searchTerm)
                        ->orWhere('arrest_place', 'like', $searchTerm)
                        ->orWhere('arresting_agency', 'like', $searchTerm)
                        ->orWhereHas('reportable', function ($reportableQuery) use ($searchTerm) {
                            $reportableQuery->where('fname', 'like', $searchTerm)
                                ->orWhere('lname', 'like', $searchTerm);
                        });
                });
            })
            // ->latest()
            ->paginate(15);
    }

    public function render()
    {
        return view('livewire.app.non-custodial-reports.pre-sentence-supervision-intake-form.list-page');
    }
}
