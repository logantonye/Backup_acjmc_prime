<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class InformationFiled extends Component
{
    use AccessControl, WithPagination;

    #[Url]
    public $search = '';

    #[Url]
    public ?string $division = null;

    public ?string $startDate = null;

    public ?string $endDate = null;

    public function mount()
    {
        abort_unless(Auth::user()->can('receive case file') || Auth::user()->can('view case file'), 403);
    }

    public function updatedSearch()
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

    #[Computed()]
    public function information()
    {
        if (Auth::user()->can('receive case file')) {
            $query = Auth::user()->profile->informationFiles();
        } else {
            $query = $this->getInformationFiledQuery();
        }

        // Division filter
        if ($this->division) {
            $query->whereHasMorph('fileable', '*', function ($fileableQuery) {
                $fileableQuery->whereHas('user', function ($userQuery) {
                    $userQuery->where('id', $this->division);
                });
            });
        }

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        if ($this->search) {
            $query->where(function ($query) {
                $query->where('remand_application_number', 'like', "%{$this->search}%")
                    ->orWhere('ccr_number', 'like', "%{$this->search}%")
                    ->orWhere('court_number', 'like', "%{$this->search}%")
                    ->orWhere('court_name', 'like', "%{$this->search}%")
                    ->orWhereHas('parties', function ($query) {
                        $query->where('fname', 'like', "%{$this->search}%")
                            ->orWhere('lname', 'like', "%{$this->search}%");
                    });
            });
        }

        return $query->latest()->paginate(5);
    }

    public function render()
    {
        return view('livewire.app.information-filed');
    }
}
