<?php

namespace App\Livewire\App\Complaints;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;

class WithoutWarrant extends Component
{
    #[Computed()]
    public function complaints()
    {
        return Auth::user()->complaints()->with(['status', 'offences', 'creator'])
            ->where('arrest_warrant', false)
            ->get();
    }

    public function render()
    {
        return view('livewire.app.complaints.without-warrant');
    }
}
