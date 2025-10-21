<?php

namespace App\Livewire\App;

use Illuminate\Database\Eloquent\Collection;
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

    #[Url]
    public ?string $division = null;

    public ?string $startDate = null;

    public ?string $endDate = null;

    public function mount()
    {
        if (Auth::user()->cannot('view reports') && Auth::user()->cannot('create report')) {
            abort(403);
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
        $this->resetPage('received_page');
        $this->resetPage('sent_page');
        $this->resetPage('all_page');
    }

    public function updatedStartDate(): void
    {
        $this->resetPage();
        $this->resetPage('received_page');
        $this->resetPage('sent_page');
        $this->resetPage('all_page');
    }

    public function updatedEndDate(): void
    {
        $this->resetPage();
        $this->resetPage('received_page');
        $this->resetPage('sent_page');
        $this->resetPage('all_page');
    }

    public function clearDateFilters(): void
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->resetPage();
        $this->resetPage('received_page');
        $this->resetPage('sent_page');
        $this->resetPage('all_page');
    }

    #[Computed]
    public function allReports()
    {
        $receivedReports = Auth::user()->reports()
            ->with(['type', 'reportable'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%'.$this->search.'%';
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
            ->when($this->startDate, function ($query) {
                $query->whereDate('created_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('created_at', '<=', $this->endDate);
            })
            ->when($this->division, function ($query) {
                $query->whereHasMorph('reportable', '*', function ($reportableQuery) {
                    $reportableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            })
            ->selectRaw("*, 'received' as report_direction")
            ->get();
        $sentReports = new Collection;
        if (Auth::user()->can('create report')) {
            $sentReports = Auth::user()->profile->reports()
                ->with(['type', 'recipient'])
                ->when($this->search, function ($query) {
                    $query->where(function ($q) {
                        $searchTerm = '%'.$this->search.'%';
                        $q->where('title', 'like', $searchTerm)
                            ->orWhere('description', 'like', $searchTerm)
                            ->orWhere('status', 'like', $searchTerm)
                            ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                                $typeQuery->where('name', 'like', $searchTerm);
                            });
                    });
                })
                ->when($this->startDate, function ($query) {
                    $query->whereDate('created_at', '>=', $this->startDate);
                })
                ->when($this->endDate, function ($query) {
                    $query->whereDate('created_at', '<=', $this->endDate);
                })
                ->selectRaw("*, 'sent' as report_direction")
                ->get();
        }

        $allReports = $receivedReports->merge($sentReports)
            ->sortBy('created_at');

        return new \Illuminate\Pagination\LengthAwarePaginator(
            $allReports->forPage(request()->get('all_page', 1), 15),
            $allReports->count(),
            15,
            request()->get('all_page', 1),
            [
                'path' => request()->url(),
                'pageName' => 'all_page',
            ]
        );
    }

    #[Computed]
    public function receivedReports()
    {
        return Auth::user()->reports()
            ->with(['type', 'reportable'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%'.$this->search.'%';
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
            ->when($this->startDate, function ($query) {
                $query->whereDate('created_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('created_at', '<=', $this->endDate);
            })
            ->orderBy('created_at', 'asc')
            ->paginate(15, ['*'], 'received_page');
    }

    #[Computed]
    public function sentReports()
    {
        return Auth::user()->profile->reports()
            ->with(['type', 'recipient'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%'.$this->search.'%';
                    $q->where('title', 'like', $searchTerm)
                        ->orWhere('description', 'like', $searchTerm)
                        ->orWhere('status', 'like', $searchTerm)
                        ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                            $typeQuery->where('name', 'like', $searchTerm);
                        });
                });
            })
            ->when($this->startDate, function ($query) {
                $query->whereDate('created_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('created_at', '<=', $this->endDate);
            })
            ->when($this->division, function ($query) {
                $query->where('reportable_id', function ($subQuery) {
                    $subQuery->select('profileable_id')
                        ->from('users')
                        ->where('id', $this->division)
                        ->limit(1);
                })
                    ->where('reportable_type', function ($subQuery) {
                        $subQuery->select('profileable_type')
                            ->from('users')
                            ->where('id', $this->division)
                            ->limit(1);
                    });
            })
            ->orderBy('created_at', 'asc')
            ->paginate(15, ['*'], 'sent_page');
    }

    public function render()
    {
        return view('livewire.app.reports');
    }
}
