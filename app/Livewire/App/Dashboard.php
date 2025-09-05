<?php

namespace App\Livewire\App;

use App\ComplaintStatus;
use App\Models\Complaint;
use App\Models\Profiles\Police;
use App\Models\Suspect;
use App\Traits\CommissionerAccess;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    use CommissionerAccess;

    public $user = null;

    public $complaints = null;

    public $suspects = null;

    public $statsData = [];

    public function mount()
    {
        dd(Auth::user()->roles->first()?->permissions->where('name', 'create report')->first());
        $this->user = Auth::user()->profile;
        if ($this->isCommissioner()) {
            $this->loadCommissionerData();
        } else {
            $this->loadPoliceData();
        }
    }

    protected function loadCommissionerData(): void
    {
        // For commissioners, load data from all divisions
        $this->complaints = Complaint::with(['status'])
            ->latest()
            ->limit(10)
            ->get();

        $this->suspects = Suspect::with(['status'])
            ->latest()
            ->limit(10)
            ->get();

        $this->statsData = [
            'open_complaints' => Complaint::whereIn('complaint_status_id', [
                ComplaintStatus::UNDER_INVESTIGATION->value,
                ComplaintStatus::CONCLUDED_INVESTIGATION->value,
            ])->count(),
            'closed_complaints' => Complaint::where('complaint_status_id', ComplaintStatus::CLOSED->value)->count(),
            'charged_to_court' => Complaint::where('complaint_status_id', ComplaintStatus::CHARGED_TO_COURT->value)->count(),
            'transferred_complaints' => Complaint::whereNotNull('complaint_from_id')->count(),
            'suspects' => Suspect::count(),
            'suspects_detained' => Suspect::whereNotNull('detained_at')->count(),
            'arrested_with_warrant' => Suspect::where('arrest_warrant', true)->count(),
            'arrested_without_warrant' => Suspect::where('arrest_warrant', false)->count(),
            'total_divisions' => Police::count(),

        ];
    }

    protected function loadPoliceData(): void
    {
        // For police officers, load only their own data
        $this->user = $this->user->load([
            'complaints' => fn ($query) => $query->with(['status'])->latest()->limit(10),
            'suspects' => fn ($query) => $query->with(['status'])->latest()->limit(10),
        ])->loadCount([
            'complaints as open_complaints' => fn ($query) => $query->whereIn('complaint_status_id', [
                ComplaintStatus::UNDER_INVESTIGATION->value,
                ComplaintStatus::CONCLUDED_INVESTIGATION->value,
            ]),
            'complaints as closed_complaints' => fn ($query) => $query->where('complaint_status_id', ComplaintStatus::CLOSED->value),
            'complaints as charged_to_court' => fn ($query) => $query->where('complaint_status_id', ComplaintStatus::CHARGED_TO_COURT->value),
            'transferred as transferred_complaints' => fn ($query) => $query->whereNotNull('complaint_from_id'),
            'suspects',
            'suspects as suspects_detained' => fn ($query) => $query->whereNotNull('detained_at'),
            'suspects as arrested_with_warrant' => fn ($query) => $query->where('arrest_warrant', true),
            'suspects as arrested_without_warrant' => fn ($query) => $query->where('arrest_warrant', false),
        ]);

        $this->complaints = $this->user->complaints;
        $this->suspects = $this->user->suspects;
        $this->statsData = [
            'open_complaints' => $this->user->open_complaints,
            'closed_complaints' => $this->user->closed_complaints,
            'charged_to_court' => $this->user->charged_to_court,
            'transferred_complaints' => $this->user->transferred_complaints,
            'suspects' => $this->user->suspects_count,
            'suspects_detained' => $this->user->suspects_detained,
            'arrested_with_warrant' => $this->user->arrested_with_warrant,
            'arrested_without_warrant' => $this->user->arrested_without_warrant,
        ];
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
            'recentComplaints' => $this->complaints ?? collect(),
            'recentSuspects' => $this->suspects ?? collect(),
            'totalDivisions' => $this->statsData['total_divisions'] ?? 0,
        ]);
    }
}
