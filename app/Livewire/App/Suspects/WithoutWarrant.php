<?php

namespace App\Livewire\App\Suspects;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;

class WithoutWarrant extends Component
{
    #[Computed()]
    public function suspects()
    {
        return Auth::user()->profile->suspects()->with(['status'])
            ->where('arrest_warrant', false)
            ->get();
    }

    public function render()
    {
        return view('livewire.app.suspects.without-warrant');
    }
}
