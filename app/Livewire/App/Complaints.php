<?php

namespace App\Livewire\App;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Complaints extends Component
{
    #[Computed()]
    public function complaints()
    {
        return Auth::user()->profile->complaints()
            ->with(['status', 'offences'])->get();
    }

    public function render()
    {
        return view('livewire.app.complaints');
    }
}
