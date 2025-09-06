<?php

namespace App\Livewire\App;

use App\ComplaintStatus;
use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Dashboard extends Component
{
    use AccessControl;

    public $user = null;

    public $statsData = [];

    public function mount()
    {
        if (Auth::user()->can('view complaints')) {
            $this->statsData = array_merge($this->statsData, [
                'open_complaints' => $this->getComplaintsQuery()->whereIn('complaint_status_id', [
                    ComplaintStatus::UNDER_INVESTIGATION->value,
                    ComplaintStatus::CONCLUDED_INVESTIGATION->value,
                ])->count(),
                'closed_complaints' => $this->getComplaintsQuery()->where('complaint_status_id', ComplaintStatus::CLOSED->value)->count(),
                'charged_to_court' => $this->getComplaintsQuery()->where('complaint_status_id', ComplaintStatus::CHARGED_TO_COURT->value)->count(),
            ]);
        }
        if (Auth::user()->can('view suspects')) {
            $this->statsData['total_suspects'] = $this->getSuspectsQuery()->count();
            $this->statsData['suspects_detained'] = $this->getSuspectsQuery()->whereNotNull('detained_at')->count();
            $this->statsData['arrests_with_warrant'] = $this->getSuspectsQuery()->where('arrest_warrant', true)->count();
            $this->statsData['arrests_without_warrant'] = $this->getSuspectsQuery()->where('arrest_warrant', false)->count();
        }
        if (Auth::user()->can('view divisions')) {
            $this->statsData['total_divisions'] = $this->getDivisionsQuery()->count();
        }
        if (Auth::user()->can('view transferred complaints')) {
            $this->statsData['transferred_complaints'] = $this->getComplaintTransferredQuery()->whereNotNull('complaint_from_id')->count();
        }
    }

    #[Computed]
    public function reports()
    {
        return $this->getReportsQuery()->with(['type'])
            ->latest()
            ->limit(10)
            ->get();
    }

    #[Computed()]
    public function suspects()
    {
        return $this->getSuspectsQuery()->with(['status'])
            ->latest()
            ->limit(10)
            ->get();
    }

    #[Computed]
    public function complaints()
    {
        return $this->getComplaintsQuery()->with(['status'])
            ->latest()
            ->limit(10)
            ->get();
    }

    public function render()
    {
        return view('livewire.app.dashboard');
    }
}
