<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\Offence;
use App\Models\Returns;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ReturnsReport extends Component
{
    use AccessControl;

    public $startDate;

    public $endDate;

    public $selectedModel;

    public $reportData = [];

    public $offences = [];

    public $profiles = [];

    public $chartData = [];

    public function mount()
    {
        $this->authorize('generate returns');
    }

    public function generateReport()
    {
        $this->validate([
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
            'selectedModel' => 'required|string',
        ]);

        // Get all users/profiles of the selected model type
        $users = User::where('profileable_type', $this->selectedModel)
            ->with('profile')
            ->get();

        if ($users->isEmpty()) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'No profiles found for the selected model.',
            ]);

            return;
        }

        // Get all returns within the date range for the selected model
        $returns = Returns::where('returnable_type', $this->selectedModel)
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->with(['cases.offences', 'courtCases.offences', 'returnable'])
            ->get();

        if ($returns->isEmpty()) {
            flash()->info(
                title: 'No Data Found',
                message: 'No returns found for the selected date range and profile model. Please try different criteria.'
            );

            return;
        }

        // Initialize data structures
        $offenceCounts = [];
        $profileMap = [];

        // Map profile IDs to names
        foreach ($users as $user) {
            if ($user->profile) {
                if (method_exists($user->profile, 'fullName')) {
                    $profileMap[$user->profileable_id] = (string) $user->profile->fullName();
                } elseif (isset($user->profile->name)) {
                    $profileMap[$user->profileable_id] = (string) $user->profile->name;
                } elseif (isset($user->profile->fname) && isset($user->profile->lname)) {
                    $profileMap[$user->profileable_id] = $user->profile->fname.' '.$user->profile->lname;
                } else {
                    $profileMap[$user->profileable_id] = 'Unknown';
                }
            }
        }

        // Process each return
        foreach ($returns as $return) {
            $returnableId = $return->returnable_id;

            // Skip if returnable_id is not in our profile map
            if (! isset($profileMap[$returnableId])) {
                continue;
            }

            $profileName = $profileMap[$returnableId];

            // Process offences from cases
            foreach ($return->cases as $case) {
                foreach ($case->offences as $offence) {
                    $offenceName = (string) $offence->name;
                    if (! isset($offenceCounts[$offenceName])) {
                        $offenceCounts[$offenceName] = [];
                    }
                    if (! isset($offenceCounts[$offenceName][$profileName])) {
                        $offenceCounts[$offenceName][$profileName] = 0;
                    }
                    $offenceCounts[$offenceName][$profileName]++;
                }
            }

            // Process offences from court cases
            foreach ($return->courtCases as $courtCase) {
                foreach ($courtCase->offences as $offence) {
                    $offenceName = (string) $offence->name;
                    if (! isset($offenceCounts[$offenceName])) {
                        $offenceCounts[$offenceName] = [];
                    }
                    if (! isset($offenceCounts[$offenceName][$profileName])) {
                        $offenceCounts[$offenceName][$profileName] = 0;
                    }
                    $offenceCounts[$offenceName][$profileName]++;
                }
            }
        }

        // Prepare data for display
        $this->offences = array_keys($offenceCounts);
        $this->profiles = array_unique(array_values($profileMap));
        $this->reportData = $offenceCounts;

        // Prepare chart data
        $this->prepareChartData();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Report generated successfully!',
        ]);
    }

    private function prepareChartData()
    {
        $datasets = [];
        $colors = [
            'rgba(59, 130, 246, 0.8)', // blue
            'rgba(16, 185, 129, 0.8)', // green
            'rgba(251, 146, 60, 0.8)', // orange
            'rgba(234, 179, 8, 0.8)', // yellow
            'rgba(99, 102, 241, 0.8)', // indigo
            'rgba(168, 85, 247, 0.8)', // purple
            'rgba(20, 184, 166, 0.8)', // teal
            'rgba(239, 68, 68, 0.8)', // red
            'rgba(236, 72, 153, 0.8)', // pink
            'rgba(6, 182, 212, 0.8)', // cyan
        ];

        foreach ($this->profiles as $index => $profile) {
            $data = [];
            foreach ($this->offences as $offence) {
                $data[] = $this->reportData[$offence][$profile] ?? 0;
            }

            $datasets[] = [
                'label' => $profile,
                'data' => $data,
                'backgroundColor' => $colors[$index % count($colors)],
                'borderColor' => str_replace('0.8', '1', $colors[$index % count($colors)]),
                'borderWidth' => 1,
            ];
        }

        $this->chartData = [
            'labels' => $this->offences,
            'datasets' => $datasets,
        ];
    }

    public function getAvailableModels()
    {
        return $this->getAccessControlModels('generate returns');
    }

    public function render()
    {
        return view('livewire.app.returns-report', [
            'availableModels' => $this->getAvailableModels(),
        ]);
    }
}
