<?php

namespace App\Livewire\App\NonCustodialReports\PreSentenceFastDeliveryForm;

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
        return $this->getPreSentenceFastDeliveryFormQuery()
            ->with(['reportable'])
            ->when($this->search, function ($query) {
                $searchTerm = '%' . $this->search . '%';
                $query->where(function ($searchQuery) use ($searchTerm) {
                    $searchQuery->where('defendant_name', 'like', $searchTerm)
                        ->orWhere('officer_name', 'like', $searchTerm)
                        ->orWhere('officer_rank', 'like', $searchTerm)
                        ->orWhere('court_name', 'like', $searchTerm)
                        ->orWhere('charge_number', 'like', $searchTerm)
                        ->orWhere('arresting_agency', 'like', $searchTerm)
                        ->orWhere('office_address', 'like', $searchTerm)
                        ->orWhereHas('reportable', function ($reportableQuery) use ($searchTerm) {
                            $reportableQuery->where('fname', 'like', $searchTerm)
                                ->orWhere('lname', 'like', $searchTerm)
                                ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm]);
                        });
                });
            })
            ->latest()
            ->paginate(15);
    }

    public function render()
    {
        return view('livewire.app.non-custodial-reports.pre-sentence-fast-delivery-form.list-page');
    }
}
