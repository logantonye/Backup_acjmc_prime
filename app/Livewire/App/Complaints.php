<?php

namespace App\Livewire\App;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Complaints extends Component
{
    // public function mount()
    // {
    //     $complaints = Complaint::query()->where('complaint_id', Auth::id())
    //         ->where('complaint_type', User::class)
    //         ->with(['status', 'offences'])->get();

    //     dd($complaints);
    // }

    #[Computed()]
    public function complaints()
    {
        return Complaint::query()->where('complaint_id', Auth::id())
            ->where('complaint_type', User::class)
            ->with(['status', 'offences'])->get();
    }

    public function render()
    {
        return view('livewire.app.complaints');
    }
}
