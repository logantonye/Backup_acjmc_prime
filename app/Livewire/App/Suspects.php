<?php

namespace App\Livewire\App;

use App\Models\Suspect;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Suspects extends Component
{
    // public function mount()
    // {
    //     $suspects = Suspect::where('user_id', Auth::id())->with(['status'])->get();
    //     dd($suspects);
    // }

    #[Computed()]
    public function suspects()
    {
        return Suspect::where('user_id', Auth::id())->with(['status', 'images'])->get();
    }

    public function render()
    {
        return view('livewire.app.suspects');
    }
}
