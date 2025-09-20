<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\DppCaseFile;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class DppCaseFiles extends Component
{
    use AccessControl, WithPagination;

    public string $type;

    public string $search = '';

    public string $status = '';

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

    #[Computed]
    public function dppCaseFiles()
    {
        $profile = Auth::user()->profile;

        $query = (Auth::user()->can('view dpp case file'))
            ? $this->getDppCaseFilesQuery()
            : $profile->dppCaseFiles()->with(['suspects']);

        // Status filter (acknowledged/unacknowledged)
        if ($this->status !== '') {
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

        return $query->latest('id')->paginate(10);
    }

    public function render()
    {
        return view('livewire.app.dpp-case-files');
    }
}
