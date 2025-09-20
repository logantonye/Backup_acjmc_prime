<?php

namespace App\Livewire\App;

use Livewire\Component;
use Livewire\WithPagination;
use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;

class OldCases extends Component
{
    use AccessControl, WithPagination;

    public string $search = '';

    public string $status = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
    ];

    public function mount()
    {
        abort_unless(Auth::user()->can('create old case file') || Auth::user()->can('view old case files'), 403);
    }

    #[Computed()]
    public function cases()
    {
        $query = $this->getOldCasesQuery();

        if ($this->status !== '') {
            if ($this->status === 'ack') {
                $query->where('receivable_acknowledged', true);
            } elseif ($this->status === 'unack') {
                $query->where(function ($q) {
                    $q->whereNull('receivable_acknowledged')->orWhere('receivable_acknowledged', false);
                });
            }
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
