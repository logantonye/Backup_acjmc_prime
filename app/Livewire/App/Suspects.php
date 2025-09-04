<?php

namespace App\Livewire\App;

use App\Models\Suspect;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Suspects extends Component
{
    public function mount()
    {
        $suspects = Suspect::where('user_id', Auth::id())->with(['status', 'offences'])->get();
        dd($suspects);
    }

    public function render()
    {
        return view('livewire.app.suspects');
    }
}
