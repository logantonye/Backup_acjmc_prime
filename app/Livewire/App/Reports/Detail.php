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
<<<<<<< HEAD
        $this->report = \App\Models\Report::query()
=======
        $this->report = $this->getReportsQuery()
>>>>>>> main
            ->with([
                'suspects',
                'convicts',
                'inmates',
                'type',
                'files',
                'nonCustodialConvicts',
                'reportable' => ['user'],
            ])->findOrFail($id);
<<<<<<< HEAD

        // Only allow access if user can view all reports, or if it belongs to them
        $userCanViewAll = Auth::user()->can('view reports') || Auth::user()->can('create report');
        $isOwn = Auth::user()->profileable_id == $this->report->reportable_id
            && Auth::user()->profileable_type == $this->report->reportable_type;

        if (! $userCanViewAll && ! $isOwn) {
            abort(404);
        }

=======
>>>>>>> main
        if (
            $this->report->reportable_type != Auth::user()->profileable_type
            && Auth::id() != $this->report->reportable->user->id
        ) {
            if ($this->report->status != 'viewed') {
                $this->report->reportable->notifications()->create([
                    'title' => 'Report Viewed',
                    'message' => 'Your report titled "'.$this->report->title.'" has been viewed by '.Auth::user()->profile->fullName(),
                    'link' => route('reports.detail', ['id' => $this->report->id]),
                ]);
                $this->report->update([
                    'status' => 'viewed',
                ]);
            }
        }
    }

    public function render()
    {
        return view('livewire.app.reports.detail');
    }
}
