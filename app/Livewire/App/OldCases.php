<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class OldCases extends Component
{
    use AccessControl, WithPagination;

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
        'startDate' => ['except' => null],
        'endDate' => ['except' => null],
    ];

    public function mount()
    {
        abort_unless(Auth::user()->can('create old case file') || Auth::user()->can('view old case files'), 403);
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

    #[Computed()]
    public function cases()
    {
        $query = $this->getOldCasesQuery();

        // Division filter
        if ($this->division) {
            $query->where(function ($q) {
                $q->whereHasMorph('forwardable', '*', function ($forwardableQuery) {
                    $forwardableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                })->orWhereHasMorph('receivable', '*', function ($receivableQuery) {
                    $receivableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            });
        }

        if ($this->status !== '') {
            if ($this->status === 'ack') {
                $query->where('receivable_acknowledged', true);
            } elseif ($this->status === 'unack') {
                $query->where(function ($q) {
                    $q->whereNull('receivable_acknowledged')->orWhere('receivable_acknowledged', false);
                });
            }
        }

        if ($this->startDate) {
            $query->whereDate('old_case_files.sent_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('old_case_files.sent_at', '<=', $this->endDate);
        }

        if ($this->search !== '') {
            $search = trim($this->search);
            $query->notOld()->where(function ($q) use ($search) {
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

        return $query->latest('id')->paginate(10);
    }

    public function render()
    {
        return view('livewire.app.old-cases');
    }
}
