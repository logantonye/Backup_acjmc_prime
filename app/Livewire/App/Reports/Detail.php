<?php

namespace App\Livewire\App\Reports;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $report;

    public function mount(int $id)
    {
        if (Auth::user()->cannot('view reports') && Auth::user()->cannot('create report')) {
            abort(403);
        }
        $this->report = $this->getReportsQuery()
            ->with([
                'suspects',
                'type',
                'files',
                'reportable',
            ])
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.reports.detail');
    }
}
