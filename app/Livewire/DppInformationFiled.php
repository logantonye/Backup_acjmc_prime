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
    use WithPagination, AccessControl;

    #[Url]
    public $search = '';

    public function mount()
    {
        // Check for existing permissions - using similar logic to other DPP components
        abort_if(Auth::user()->cannot('view dpp legal advice')
            && Auth::user()->cannot('receive dpp legal advice'), 403);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    #[Computed()]
    public function dppInformation()
    {
        if (Auth::user()->can('receive dpp legal advice')) {
            $query = Auth::user()->profile->dppInformationFiles();
        } else {
            $query = $this->getDppInformationFiledQuery();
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
