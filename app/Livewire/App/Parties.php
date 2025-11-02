<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Parties extends Component
{
    use AccessControl, WithPagination;

    protected $listeners = ['party-updated' => '$refresh'];

    public $search = '';

    #[Url]
    public ?string $division = null;

    public $selectedGender = 'all';

    public $startDate = '';

    public $endDate = '';

    public $sortBy = 'prosecutor';

    public $sortDirection = 'asc';

    public $perPage = 15;

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedGender' => ['except' => 'all'],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => ''],
        'sortBy' => ['except' => 'prosecutor'],
        'sortDirection' => ['except' => 'asc'],
    ];

    public function mount()
    {
        $this->authorize('view parties');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedCategory()
    {
        $this->resetPage();
    }

    public function updatingSelectedGender()
    {
        $this->resetPage();
    }

    public function updatingStartDate()
    {
        $this->resetPage();
    }

    public function updatingEndDate()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->selectedGender = 'all';
        $this->startDate = '';
        $this->endDate = '';
        $this->sortBy = 'prosecutor';
        $this->sortDirection = 'asc';
        $this->resetPage();
    }

    #[Computed()]
    public function parties()
    {
        $query = $this->getPartiesQuery()
            ->with(['offences']);

        // Division filter
        if ($this->division) {
            $query->whereHasMorph('partyable', '*', function ($partyableQuery) {
                $partyableQuery->whereHas('user', function ($userQuery) {
                    $userQuery->where('id', $this->division);
                });
            });
        }

        // Search functionality
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('fname', 'like', '%' . $this->search . '%')
                    ->orWhere('lname', 'like', '%' . $this->search . '%')
                    ->orWhere('mname', 'like', '%' . $this->search . '%')
                    ->orWhere('prosecutor', 'like', '%' . $this->search . '%')
                    ->orWhereHas('offences', function ($offenceQuery) {
                        $offenceQuery->where('name', 'like', '%' . $this->search . '%');
                    });
            });
        }

        // Gender filter
        if ($this->selectedGender !== 'all') {
            $query->where('gender', $this->selectedGender);
        }

        // Date range filters
        if ($this->startDate) {
            $query->where('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->where('created_at', '<=', $this->endDate . ' 23:59:59');
        }

        // Sorting
        $query->orderBy($this->sortBy, $this->sortDirection);

        return $query->paginate($this->perPage);
    }

    #[Computed()]
    public function genders()
    {
        return [
            ['value' => 'male', 'label' => 'Male'],
            ['value' => 'female', 'label' => 'Female'],
        ];
    }

    public function render()
    {
        return view('livewire.app.parties');
    }
}
