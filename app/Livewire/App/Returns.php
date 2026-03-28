<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Returns extends Component
{
    use AccessControl, WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public ?string $division = null;

    public ?string $startDate = null;

    public ?string $endDate = null;

    public function mount()
    {
<<<<<<< HEAD
        // Allow access if user has returns permissions OR view divisions permission
        $hasReturnsPermission = Auth::user()->can('view returns') || Auth::user()->can('create return');

        if (! $hasReturnsPermission) {
            // Check if user has view divisions permission as fallback
            abort_unless(Auth::user()->can('view divisions'), 403);
        }

        // If division is specified, verify user has access to view that division
        if ($this->division) {
            $this->authorize('view divisions');
            $allowedTypes = $this->getAccessControlModels('view divisions');
            abort_if(empty($allowedTypes), 403, 'You do not have access to view this division.');
=======
        if (Auth::user()->cannot('view returns') && Auth::user()->cannot('create return')) {
            abort(403);
>>>>>>> main
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStartDate(): void
    {
        $this->resetPage();
    }

    public function updatedEndDate(): void
    {
        $this->resetPage();
    }

    public function clearDateFilters(): void
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->resetPage();
    }

    #[Computed]
<<<<<<< HEAD
    public function divisionName()
    {
        if (! $this->division) {
            return null;
        }
        $user = \App\Models\User::find($this->division);

        return $user?->profile?->fullName();
    }

    #[Computed]
    public function receivedReturns()
    {
        // If viewing a specific division, filter returns for that division
        if (! is_null($this->division)) {
            $divisionUser = \App\Models\User::find($this->division);
            if ($divisionUser && $divisionUser->profile && method_exists($divisionUser->profile, 'returns')) {
                $query = $divisionUser->profile->returns();
            } else {
                $query = $this->getReturnsQuery();
            }
=======
    public function receivedReturns()
    {
        if (! is_null($this->division)) {
            $query = $this->getReturnsQuery();
>>>>>>> main
        } else {
            $query = Auth::user()->returns();
        }

        return $query
            ->with(['type', 'returnable'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%'.$this->search.'%';
                    $q->where('returns.title', 'like', $searchTerm)
                        ->orWhere('returns.status', 'like', $searchTerm)
                        ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                            $typeQuery->where('return_types.name', 'like', $searchTerm);
                        })
                        ->orWhereHas('returnable', function ($returnableQuery) use ($searchTerm) {
                            $returnableQuery->where('fname', 'like', $searchTerm)
                                ->orWhere('lname', 'like', $searchTerm)
                                ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm]);
                        });
                });
            })
            ->when($this->startDate, function ($query) {
                $query->whereDate('returns.started_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('returns.ended_at', '<=', $this->endDate);
            })
            ->latest()
            ->paginate(15, ['*'], 'received_page');
    }

    #[Computed]
    public function sentReturns()
    {
<<<<<<< HEAD
        // If viewing a specific division, get returns from that division
        if ($this->division) {
            $divisionUser = \App\Models\User::find($this->division);
            if ($divisionUser && $divisionUser->profile) {
                $query = $divisionUser->profile->returns();
            } else {
                $query = Auth::user()->profile->returns();
            }
        } else {
            $query = Auth::user()->profile->returns();
        }

        return $query
            ->with(['type', 'recipient'])
=======
        return Auth::user()->profile->returns()
            ->with(['type', 'recipient'])
            ->when($this->division, function ($query) {
                $query->whereHasMorph('returnable', '*', function ($returnableQuery) {
                    $returnableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            })
>>>>>>> main
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%'.$this->search.'%';
                    $q->where('returns.title', 'like', $searchTerm)
                        ->orWhere('returns.status', 'like', $searchTerm)
                        ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                            $typeQuery->where('return_types.name', 'like', $searchTerm);
                        });
                });
            })
            ->when($this->startDate, function ($query) {
                $query->whereDate('returns.started_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('returns.ended_at', '<=', $this->endDate);
            })
            ->latest()
            ->paginate(15, ['*'], 'sent_page');
    }

    public function render()
    {
        return view('livewire.app.returns');
    }
}
