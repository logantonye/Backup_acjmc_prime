<?php

namespace App\Livewire;

use App\Concerns\AccessControl;
use App\Models\User;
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

    #[Url]
    public ?string $role = null;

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
        // If filtering by division, get information filed from that division
        if ($this->division) {
            $divisionUser = User::find($this->division);
            if ($divisionUser && $divisionUser->profile) {
                $query = $divisionUser->profile->dppInformationFiles();
            } else {
                $query = $this->getDppInformationFiledQuery();
            }
        } else {
            if (Auth::user()->hasRole('commissioner') || Auth::user()->can('send dpp legal advice')) {
                $query = $this->getDppInformationFiledQuery();
            } elseif (method_exists(Auth::user()->profile, 'dppInformationFiles')) {
                $query = Auth::user()->profile->dppInformationFiles();
            } else {
                $query = $this->getDppInformationFiledQuery();
            }
        }

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        if ($this->role) {
            $models = static::modelsForAdminRoleFilter($this->role);
            if (! empty($models)) {
                $query->whereIn('fileable_type', $models);
            }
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
