<?php

namespace App\Livewire\App\PodReports;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $report;

    public function mount(int $id)
    {
        abort_unless(Auth::user()->can('create pod report') || Auth::user()->can('view pod reports'), 403);
        $this->report = $this->getPodReportsQuery()
            ->with('recipient.profile')
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.pod-reports.detail');
    }
}
