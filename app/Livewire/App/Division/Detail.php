<?php

namespace App\Livewire\App\Division;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $division;

    public function mount(int $id)
    {
        $this->authorize('view divisions');
        $this->division = $this->getDivisionsQuery()
            ->with(['profile'])
            ->findOrFail($id);
    }

    #[Computed]
    public function complaints()
    {
        // Get complaints related to this profile
        if (method_exists($this->division->profile, 'complaints')) {
            return $this->division->profile->complaints()
                ->with(['status', 'owner'])
                ->latest()
                ->take(5)
                ->get();
        }

        return collect();
    }

    #[Computed]
    public function reports()
    {
        // Get reports related to this profile
        if (method_exists($this->division->profile, 'reports')) {
            return $this->division->profile->reports()
                ->with(['type', 'reportable'])
                ->latest()
                ->take(5)
                ->get();
        }

        return collect();
    }

    #[Computed]
    public function suspects()
    {
        // Get suspects related to this profile
        if (method_exists($this->division->profile, 'suspects')) {
            return $this->division->profile->suspects()
                ->with(['status', 'profile'])
                ->latest()
                ->take(5)
                ->get();
        }

        return collect();
    }

    #[Computed]
    public function cases()
    {
        // Get magistrate cases related to this profile
        if (method_exists($this->division->profile, 'cases')) {
            return $this->division->profile->cases()
                ->with(['status', 'category', 'caseable'])
                ->latest()
                ->take(5)
                ->get();
        }

        return collect();
    }

    #[Computed]
    public function courtCases()
    {
        // Get high court cases related to this profile
        if (method_exists($this->division->profile, 'courtCases')) {
            return $this->division->profile->courtCases()
                ->with(['category', 'caseable'])
                ->latest()
                ->take(5)
                ->get();
        }

        return collect();
    }

    #[Computed]
    public function convicts()
    {
        // Get convicts related to this profile
        if (method_exists($this->division->profile, 'convicts')) {
            return $this->division->profile->convicts()
                ->with(['category', 'convictable'])
                ->latest()
                ->take(5)
                ->get();
        }

        return collect();
    }

    #[Computed]
    public function parties()
    {
        // Get parties related to this profile
        if (method_exists($this->division->profile, 'parties')) {
            return $this->division->profile->parties()
                ->with(['partyable'])
                ->latest()
                ->take(5)
                ->get();
        }

        return collect();
    }

    #[Computed]
    public function inmates()
    {
        // Get inmates related to this profile
        if (method_exists($this->division->profile, 'inmates')) {
            return $this->division->profile->inmates()
                ->with(['inmateable', 'category'])
                ->latest()
                ->take(5)
                ->get();
        }

        return collect();
    }

    #[Computed]
    public function returns()
    {
        // Get returns related to this profile
        if (method_exists($this->division->profile, 'returns')) {
            return $this->division->profile->returns()
                ->with(['returnable'])
                ->latest()
                ->take(5)
                ->get();
        }

        return collect();
    }

    #[Computed]
    public function profileStats()
    {
        $stats = [];

        // Count complaints
        if (method_exists($this->division->profile, 'complaints')) {
            $stats['complaints_count'] = $this->division->profile->complaints()->count();
        }

        // Count reports
        if (method_exists($this->division->profile, 'reports')) {
            $stats['reports_count'] = $this->division->profile->reports()->count();
        }

        // Count suspects
        if (method_exists($this->division->profile, 'suspects')) {
            $stats['suspects_count'] = $this->division->profile->suspects()->count();
        }

        // Count magistrate cases
        if (method_exists($this->division->profile, 'cases')) {
            $stats['cases_count'] = $this->division->profile->cases()->count();
        }

        // Count high court cases
        if (method_exists($this->division->profile, 'courtCases')) {
            $stats['court_cases_count'] = $this->division->profile->courtCases()->count();
        }

        // Count convicts
        if (method_exists($this->division->profile, 'convicts')) {
            $stats['convicts_count'] = $this->division->profile->convicts()->count();
        }

        // Count parties
        if (method_exists($this->division->profile, 'parties')) {
            $stats['parties_count'] = $this->division->profile->parties()->count();
        }

        // Count inmates
        if (method_exists($this->division->profile, 'inmates')) {
            $stats['inmates_count'] = $this->division->profile->inmates()->count();
        }

        // Count returns
        if (method_exists($this->division->profile, 'returns')) {
            $stats['returns_count'] = $this->division->profile->returns()->count();
        }

        return $stats;
    }

    public function render()
    {
        return view('livewire.app.division.detail');
    }
}
