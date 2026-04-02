<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class DppCaseFiles extends Component
{
    use AccessControl, WithPagination;

    public string $type;

    #[Url]
    public string $search = '';

    #[Url]
    public ?string $division = null;

    #[Url]
    public ?string $role = null;

    public string $status = '';

    public ?string $startDate = null;

    public ?string $endDate = null;

    #[Computed]
    public function divisionName()
    {
        if (! $this->division) {
            return null;
        }
        $user = User::find($this->division);

        return $user?->profile?->fullName();
    }

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
    ];

    public function mount(string $type): void
    {
        abort_if(($type != 'sent') && ($type != 'received') && ($type != 'view'), 404);
        if ($type == 'sent') {
            $this->authorize('send dpp case file');
        } elseif ($type == 'received') {
            $this->authorize('receive dpp case file');
        } else {
            $this->authorize('view dpp case file');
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
    public function dppCaseFiles()
    {
        // If filtering by division, get case files from that division
        if ($this->division) {
            $divisionUser = User::find($this->division);
            if ($divisionUser && $divisionUser->profile) {
                $query = $divisionUser->profile->dppCaseFiles()
                    ->with(['suspects']);
            } else {
                $query = $this->getDppCaseFilesQuery()
                    ->with(['suspects']);
            }
        } else {
            $profile = Auth::user()->profile;

            $query = (Auth::user()->can('view dpp case file'))
                ? $this->getDppCaseFilesQuery()
                : $profile->dppCaseFiles()->with(['suspects']);
        }

        // Division filter - only apply if not already filtered by division param
        if (! $this->division) {
            // Original division filter logic removed as we now handle it above
        }

        // Role filter for admin navigation
        if ($this->role) {
            $models = static::modelsForAdminRoleFilter($this->role);
            if (! empty($models)) {
                $query->where(function ($q) use ($models) {
                    $q->whereIn('sendable_type', $models)
                        ->orWhereIn('receivable_type', $models);
                });
            }
        }

        // Status filter (acknowledged/unacknowledged) - only when not filtering by division
        if (! $this->division && $this->status !== '') {
            $column = 'receivable_acknowledged';
            if ($this->status === 'ack') {
                $query->where($column, true);
            } elseif ($this->status === 'unack') {
                $query->where(function ($q) use ($column) {
                    $q->whereNull($column)->orWhere($column, false);
                });
            }
        }

        if ($this->search !== '') {
            $search = trim($this->search);
            $query->where(function ($q) use ($search) {
                $q->where('ccr_number', 'like', "%{$search}%")
                    ->orWhere('complainant', 'like', "%{$search}%")
                    ->orWhere('ipo', 'like', "%{$search}%")
                    ->orWhereHas('suspects', function ($s) use ($search) {
                        $s->where('fname', 'like', "%{$search}%")
                            ->orWhere('lname', 'like', "%{$search}%")
                            ->orWhereRaw("concat(fname, ' ', lname) like ?", ["%{$search}%"]);
                    });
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
        return view('livewire.app.dpp-case-files');
    }
}
