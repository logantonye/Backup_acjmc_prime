<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\ConvictCategory;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Convicts extends Component
{
    use AccessControl, WithPagination;

    public string $search = '';

    #[Url]
    public string $selectedCategory = 'all';

    #[Url]
    public ?string $division = null;

    #[Url]
    public ?string $role = null;

    public string $selectedGender = 'all';

    public string $sortBy = 'created_at';

    public string $sortDirection = 'desc';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public function mount()
    {
        $this->authorize('view convicts');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedCategory()
    {
        $this->resetPage();
    }

    public function updatedSelectedGender()
    {
        $this->resetPage();
    }

    public function updatedStartDate()
    {
        $this->resetPage();
    }

    public function updatedEndDate()
    {
        $this->resetPage();
    }

    public function setCategory($category)
    {
        $this->selectedCategory = $category;
        $this->resetPage();
    }

    public function setGender($gender)
    {
        $this->selectedGender = $gender;
        $this->resetPage();
    }

    public function sortBy($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function clearDateFilters(): void
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->selectedCategory = 'all';
        $this->selectedGender = 'all';
        $this->startDate = null;
        $this->endDate = null;
        $this->sortBy = 'created_at';
        $this->sortDirection = 'desc';
        $this->resetPage();
    }

    #[Computed]
    public function divisionName()
    {
        if (! $this->division) {
            return null;
        }
        $user = User::find($this->division);

        return $user?->profile?->fullName();
    }

    #[Computed()]
    public function convicts()
    {
        return $this->getConvictsQuery()
            ->with(['offences', 'category'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('fname', 'like', '%'.$this->search.'%')
                        ->orWhere('lname', 'like', '%'.$this->search.'%')
                        ->orWhere('mname', 'like', '%'.$this->search.'%')
                        ->orWhereRaw("CONCAT(fname, ' ', COALESCE(mname, ''), ' ', lname) like ?", ['%'.$this->search.'%'])
                        ->orWhereHas('offences', function ($offenceQuery) {
                            $offenceQuery->where('name', 'like', '%'.$this->search.'%');
                        });
                });
            })
            ->when($this->selectedCategory !== 'all', function ($query) {
                $query->whereHas('category', function ($q) {
                    $q->where('name', $this->selectedCategory);
                });
            })
            ->when($this->selectedGender !== 'all', function ($query) {
                $query->where('gender', $this->selectedGender);
            })
            ->when($this->startDate, function ($query) {
                $query->whereDate('created_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('created_at', '<=', $this->endDate);
            })
            ->when($this->division, function ($query) {
                $query->whereHasMorph('convictable', '*', function ($convictableQuery) {
                    $convictableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            })
            ->when($this->role, function ($query) {
                $models = static::modelsForAdminRoleFilter($this->role);
                if (! empty($models)) {
                    $query->whereIn('convictable_type', $models);
                }
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(15);
    }

    #[Computed()]
    public function categories()
    {
        return ConvictCategory::all(['id', 'name']);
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
        return view('livewire.app.convicts');
    }
}
