<?php

namespace App\Livewire;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class DppLegalAdvices extends Component
{
    use AccessControl, WithPagination;

    public string $type;

    #[Url]
    public string $search = '';

    #[Url]
    public ?string $division = null;

    public string $status = '';

    public ?string $startDate = null;

    public ?string $endDate = null;

<<<<<<< HEAD
    #[Computed]
    public function divisionName()
    {
        if (! $this->division) {
            return null;
        }
        $user = \App\Models\User::find($this->division);

        return $user?->profile?->fullName();
    }

=======
>>>>>>> main
    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
    ];

    public function mount(string $type): void
    {
        abort_if(($type != 'sent') && ($type != 'received') && ($type != 'view'), 404);
        if ($type == 'sent') {
            $this->authorize('send dpp legal advice');
        } elseif ($type == 'received') {
            $this->authorize('receive dpp legal advice');
        } else {
            $this->authorize('view dpp legal advice');
        }
        $this->type = $type;
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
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
    public function dppLegalAdvices()
    {
<<<<<<< HEAD
        // If filtering by division, get advices from that division
        if ($this->division) {
            $divisionUser = \App\Models\User::find($this->division);
            if ($divisionUser && $divisionUser->profile) {
                $query = $divisionUser->profile->dppLegalAdvices()->with(['status'])
                    ->where('sent_at', '!=', null);
            } else {
                $query = $this->getDppLegalAdvicesQuery()->with(['status']);
            }
        } else {
            $profile = Auth::user()->profile;

            if (Auth::user()->can('receive dpp legal advice')) {
                $query = $profile->dppLegalAdvices()->with(['status'])
                    ->where('sent_at', '!=', null);
            } elseif (Auth::user()->can('send dpp legal advice')) {
                $query = $profile->dppLegalAdvices()->with(['status']);
            } else {
                $query = $this->getDppLegalAdvicesQuery()->with(['status']);
            }
        }

        // Status filter (acknowledged/unacknowledged) - only when not filtering by division
        if (! $this->division && $this->status !== '') {
=======
        $profile = Auth::user()->profile;

        if (Auth::user()->can('receive dpp legal advice')) {
            $query = $profile->dppLegalAdvices()->with(['status'])
                ->where('sent_at', '!=', null);
        } elseif (Auth::user()->can('send dpp legal advice')) {
            $query = $profile->dppLegalAdvices()->with(['status']);
        } else {
            $query = $this->getDppLegalAdvicesQuery()->with(['status']);
        }

        // Division filter
        if ($this->division) {
            $query->where(function ($q) {
                $q->whereHasMorph('sendable', '*', function ($sendableQuery) {
                    $sendableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                })->orWhereHasMorph('receivable', '*', function ($receivableQuery) {
                    $receivableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            });
        }

        // Status filter (acknowledged/unacknowledged)
        if ($this->status !== '') {
>>>>>>> main
            $column = match ($this->type) {
                'sent' => 'receivable_acknowledged',
                'received' => 'receivable_acknowledged',
                default => null,
            };
            if ($column) {
                if ($this->status === 'ack') {
                    $query->where($column, true);
                } elseif ($this->status === 'unack') {
                    $query->where(function ($q) use ($column) {
                        $q->whereNull($column)->orWhere($column, false);
                    });
                }
            }
        }

        if ($this->search !== '') {
            $search = trim($this->search);
            $query->where(function ($q) use ($search) {
                $q->where('ccr_number', 'like', "%{$search}%")
                    ->orWhere('complainant', 'like', "%{$search}%")
                    ->orWhere('ipo', 'like', "%{$search}%");
            });
        }

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        return $query->latest('id')->paginate(10);
    }

    public function render()
    {
        return view('livewire.dpp-legal-advices');
    }
}
