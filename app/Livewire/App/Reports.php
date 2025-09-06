<?php

namespace App\Livewire\App;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Reports extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public function mount()
    {
        if (Auth::user()->cannot('view reports') && Auth::user()->cannot('create report')) {
            abort(403);
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function receivedReports()
    {
        return Auth::user()->reports()
            ->with(['type', 'reportable'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%' . $this->search . '%';
                    $q->where('title', 'like', $searchTerm)
                        ->orWhere('description', 'like', $searchTerm)
                        ->orWhere('status', 'like', $searchTerm)
                        ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                            $typeQuery->where('name', 'like', $searchTerm);
                        })
                        ->orWhereHas('reportable', function ($reportableQuery) use ($searchTerm) {
                            $reportableQuery->where('fname', 'like', $searchTerm)
                                ->orWhere('lname', 'like', $searchTerm)
                                ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm]);
                        });
                });
            })
            ->latest()
            ->paginate(15, ['*'], 'received_page');
    }

    #[Computed]
    public function sentReports()
    {
        return Auth::user()->profile->reports()
            ->with(['type', 'recipient'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%' . $this->search . '%';
                    $q->where('title', 'like', $searchTerm)
                        ->orWhere('description', 'like', $searchTerm)
                        ->orWhere('status', 'like', $searchTerm)
                        ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                            $typeQuery->where('name', 'like', $searchTerm);
                        });
                });
            })
            ->latest()
            ->paginate(15, ['*'], 'sent_page');
    }

    public function render()
    {
        return view('livewire.app.reports');
    }
}
