<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CaseFiles extends Component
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

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
    ];

    public function mount(string $type): void
    {
        abort_if(($type != 'sent') && ($type != 'received') && ($type != 'forwarded') && ($type != 'view'), 404);
        if ($type == 'sent') {
            $this->authorize('send case file');
        } elseif ($type == 'received') {
            $this->authorize('receive case file');
        } elseif ($type == 'forwarded') {
            $this->authorize('forward case file');
        } else {
            $this->authorize('view case file');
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
    public function caseFiles()
    {
        $profile = Auth::user()->profile;

        $query = (Auth::user()->can('view case file'))
            ? $this->getCaseFilesQuery()
            : $profile->caseFiles()->with(['parties']);

        // Division filter
        if ($this->division) {
            // Filter based on forwardable (sender) or receivable (receiver)
            $query->where(function ($q) {
                $q->whereHasMorph('forwardable', '*', function ($forwardableQuery) {
                    $forwardableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                })->orWhereHasMorph('receivable', '*', function ($receivableQuery) {
                    $receivableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                })->orWhereHasMorph('fileable', '*', function ($fileableQuery) {
                    $fileableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            });
        }

        // Status filter (acknowledged/unacknowledged) depends on which column is relevant to type
        if ($this->status !== '') {
            $column = match ($this->type) {
                'sent' => 'forwardable_acknowledged',
                'forwarded' => 'receivable_acknowledged',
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
                $q->where('remand_application_number', 'like', "%{$search}%")
                    ->orWhere('ccr_number', 'like', "%{$search}%")
                    ->orWhere('court_number', 'like', "%{$search}%")
                    ->orWhere('court_name', 'like', "%{$search}%")
                    ->orWhereHas('parties', function ($p) use ($search) {
                        $p->where('fname', 'like', "%{$search}%")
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
        return view('livewire.app.case-files');
    }
}
