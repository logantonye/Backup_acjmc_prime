<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class PodReports extends Component
{
    use AccessControl;

    public function mount()
    {
        abort_unless(Auth::user()->can('create pod report') || Auth::user()->can('view pod reports'), 403);
    }

    public function render()
    {
        return view('livewire.app.pod-reports');
    }
}
