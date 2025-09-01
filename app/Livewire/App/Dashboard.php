<?php

namespace App\Livewire\App;

use App\ComplaintStatus;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public $user = null;

    public function mount()
    {
        $this->user = User::query()
            ->with([
                'complaints' => fn($query) => $query->with(['status'])->limit(10),
                'suspects' => fn($query) => $query->limit(10),
            ])
            ->withCount([
                'complaints as open_complaints' => fn($query) => $query->where('complaint_status_id', ComplaintStatus::UNDER_INVESTIGATION->value)
                    ->orWhere('complaint_status_id', ComplaintStatus::CONCLUDED_INVESTIGATION->value),
                'complaints as closed_complaints' => fn($query) => $query->where('complaint_status_id', ComplaintStatus::CLOSED->value),
                'complaints as charged_to_court' => fn($query) => $query->where('complaint_status_id', ComplaintStatus::CHARGED_TO_COURT->value),
                'suspects',
            ])
            ->find(Auth::id());
    }

    public function render()
    {
        return view('livewire.app.dashboard');
    }
}
