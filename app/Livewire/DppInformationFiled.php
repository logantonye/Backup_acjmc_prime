<?php

namespace App\Livewire;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class DppInformationFiled extends Component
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
        // Check for existing permissions - using similar logic to other DPP components
        abort_if(Auth::user()->cannot('view dpp legal advice')
            && Auth::user()->cannot('send dpp legal advice'), 403);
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
    public function dppInformation()
    {
        if (Auth::user()->can('send dpp legal advice')) {
            $query = Auth::user()->profile->dppInformationFiles();
        } else {
            $query = $this->getDppInformationFiledQuery();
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
                $query->where('ccr_number', 'like', "%{$this->search}%")
                    ->orWhere('complainant', 'like', "%{$this->search}%")
                    ->orWhere('ipo', 'like', "%{$this->search}%")
                    ->orWhereHas('suspects', function ($query) {
                        $query->where('fname', 'like', "%{$this->search}%")
                            ->orWhere('lname', 'like', "%{$this->search}%");
                    });
            });
        }

        return $query->latest()->paginate(5);
    }

    public function render()
    {
        return view('livewire.dpp-information-filed');
    }
}
