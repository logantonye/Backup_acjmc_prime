<?php

namespace App\Livewire\App;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class InformationFiled extends Component
{
    use WithPagination;

    #[Url]
    public $search = '';

    public function mount()
    {
        $this->authorize('receive case file');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    #[Computed()]
    public function information()
    {
        $query = Auth::user()->profile->informationFiles();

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
