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
                ->with(['status'])
                ->latest()
                ->take(10)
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
                ->with(['type'])
                ->latest()
                ->take(10)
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
                ->with(['status'])
                ->latest()
                ->take(10)
                ->get();
        }

        return collect();
    }

    #[Computed]
    public function cases()
    {
        // Get cases related to this profile (various types)
        $cases = collect();

        if (method_exists($this->division->profile, 'cases')) {
            $cases = $cases->merge(
                $this->division->profile->cases()
                    ->with(['status', 'category'])
                    ->latest()
                    ->take(5)
                    ->get()
            );
        }

        if (method_exists($this->division->profile, 'courtCases')) {
            $cases = $cases->merge(
                $this->division->profile->courtCases()
                    ->with(['category'])
                    ->latest()
                    ->take(5)
                    ->get()
            );
        }

        // if (method_exists($this->division->profile, 'caseFiles')) {
        //     $cases = $cases->merge(
        //         $this->division->profile->caseFiles()
        //             ->latest()
        //             ->take(5)
        //             ->get()
        //     );
        // }

        return $cases;
    }

    #[Computed]
    public function convicts()
    {
        // Get convicts related to this profile
        if (method_exists($this->division->profile, 'convicts')) {
            return $this->division->profile->convicts()
                ->latest()
                ->take(10)
                ->get();
        }

        return collect();
    }

    #[Computed]
    public function profileStats()
    {
        return [
            'complaints_count' => $this->complaints->count(),
            'reports_count' => $this->reports->count(),
            'suspects_count' => $this->suspects->count(),
            'cases_count' => $this->cases->count(),
            'convicts_count' => $this->convicts->count(),
        ];
    }

    public function render()
    {
        return view('livewire.app.division.detail');
    }
}
