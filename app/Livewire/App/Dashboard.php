<?php

namespace App\Livewire\App;

use App\ComplaintStatus;
use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    use AccessControl;

    public $user = null;

    public $complaints = null;

    public $suspects = null;

    public $statsData = [];

    public function mount()
    {
        $this->complaints = $this->getComplaintsQuery()->with(['status'])
            ->latest()
            ->limit(10)
            ->get();

        $this->suspects = $this->getSuspectsQuery()->with(['status'])
            ->latest()
            ->limit(10)
            ->get();

        $this->statsData = [
            'open_complaints' => $this->getComplaintsQuery()->whereIn('complaint_status_id', [
                ComplaintStatus::UNDER_INVESTIGATION->value,
                ComplaintStatus::CONCLUDED_INVESTIGATION->value,
            ])->count(),
            'closed_complaints' => $this->getComplaintsQuery()->where('complaint_status_id', ComplaintStatus::CLOSED->value)->count(),
            'charged_to_court' => $this->getComplaintsQuery()->where('complaint_status_id', ComplaintStatus::CHARGED_TO_COURT->value)->count(),
            // todo
            'transferred_complaints' => $this->getComplaintsQuery()->whereNotNull('complaint_from_id')->count(),
            'suspects' => $this->getSuspectsQuery()->count(),
            'suspects_detained' => $this->getSuspectsQuery()->whereNotNull('detained_at')->count(),
            'arrested_with_warrant' => $this->getSuspectsQuery()->where('arrest_warrant', true)->count(),
            'arrested_without_warrant' => $this->getSuspectsQuery()->where('arrest_warrant', false)->count(),
        ];
        if (Auth::user()->can('view divisions')) {
            $this->statsData['total_divisions'] = $this->getDivisionsQuery()->count();
        }
    }

    public function render()
    {
        return view('livewire.app.dashboard', [
            'openComplaints' => $this->statsData['open_complaints'] ?? 0,
            'totalSuspects' => $this->statsData['suspects'] ?? 0,
            'caseTransfers' => $this->statsData['transferred_complaints'] ?? 0,
            'closedCases' => $this->statsData['closed_complaints'] ?? 0,
            'suspectsDetained' => $this->statsData['suspects_detained'] ?? 0,
            'chargedToCourt' => $this->statsData['charged_to_court'] ?? 0,
            'arrestsWithWarrant' => $this->statsData['arrested_with_warrant'] ?? 0,
            'arrestsWithoutWarrant' => $this->statsData['arrested_without_warrant'] ?? 0,
            'recentComplaints' => $this->complaints ?? [],
            'recentSuspects' => $this->suspects ?? [],
            'totalDivisions' => $this->statsData['total_divisions'] ?? 0,
        ]);
    }
}
