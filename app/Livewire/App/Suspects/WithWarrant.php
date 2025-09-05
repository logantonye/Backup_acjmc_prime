<?php

namespace App\Livewire\App\Suspects;


use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;

class WithWarrant extends Component
{
    #[Computed()]
    public function suspects()
    {
        return Auth::user()->profile->suspects()->with(['status'])
            ->where('arrest_warrant', true)
            ->get();
    }

    public function render()
    {
        return view('livewire.app.suspects.with-warrant');
    }
}
