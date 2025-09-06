<?php

namespace App\Livewire\App;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;

class Reports extends Component
{
    public function mount()
    {
        if (Auth::user()->cannot('view reports') && Auth::user()->cannot('create report')) {
            abort(403);
        }
    }

    #[Computed]
    public function receivedReports()
    {
        return Auth::user()->reports()->with(['type', 'reportable'])->latest()->get();
    }

    #[Computed]
    public function sentReports()
    {
        return Auth::user()->profile->reports()->with(['type', 'recipients'])->latest()->get();
    }

    public function render()
    {
        return view('livewire.app.reports');
    }
}
