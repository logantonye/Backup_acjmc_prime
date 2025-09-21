<?php

namespace App\Livewire\App\NonCustodialReports\RestorationInterventionScreeningForm;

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
        $this->authorize('create non custodial report');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function reports()
    {
        return $this->getRestorationInterventionScreeningFormQuery()
            ->with(['reportable'])
            ->when($this->search, function ($query) {
                $searchTerm = '%'.$this->search.'%';
                $query->whereHas('reportable', function ($reportableQuery) use ($searchTerm) {
                    $reportableQuery->where('fname', 'like', $searchTerm)
                        ->orWhere('lname', 'like', $searchTerm)
                        ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm]);
                });
            })
            ->latest()
            ->paginate(10);
    }

    public function render()
    {
        return view('livewire.app.non-custodial-reports.restoration-intervention-screening-form.list-page');
    }
}
