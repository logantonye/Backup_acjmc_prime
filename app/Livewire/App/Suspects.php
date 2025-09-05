<?php

namespace App\Livewire\App;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Suspects extends Component
{
    #[Computed()]
    public function suspects()
    {
        return Auth::user()->profile->suspects()->with(['status', 'images'])->get();
    }

    public function render()
    {
        return view('livewire.app.suspects');
    }
}
