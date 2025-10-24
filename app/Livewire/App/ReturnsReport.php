<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

        $start = Carbon::parse($this->startDate)->startOfDay();
        $end = Carbon::parse($this->endDate)->endOfDay();

        // Get all returns within the date range for the selected model
        $returns = Auth::user()->returns()->where('returnable_type', $this->selectedModel)
            ->where(function ($query) use ($start, $end) {
                $query->where(function ($subQuery) use ($start, $end) {
                    $subQuery->whereNotNull('started_at')
                        ->whereBetween('started_at', [$start, $end]);
                })
                    ->orWhere(function ($subQuery) use ($start, $end) {
                        $subQuery->whereNotNull('ended_at')
                            ->whereBetween('ended_at', [$start, $end]);
                    })
                    ->orWhere(function ($subQuery) use ($start, $end) {
                        $subQuery->whereNotNull('started_at')
                            ->whereNotNull('ended_at')
                            ->where('started_at', '<=', $start)
                            ->where('ended_at', '>=', $end);
                    });
            })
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
                    $profileMap[$user->profileable_id] = $user->profile->fname . ' ' . $user->profile->lname;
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

    public function downloadExcel(): ?StreamedResponse
    {
        if (empty($this->reportData)) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Generate the report before exporting.',
            ]);

            return null;
        }

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Export prepared successfully.',
        ]);

        $spreadsheet = $this->buildSpreadsheet('Returns Report');

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, $this->makeExportFilename('returns-report'), [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function buildSpreadsheet(string $sheetTitle): Spreadsheet
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle($sheetTitle);

        $headers = array_merge(['Offence'], $this->profiles, ['Total']);
        $headerColumnCount = count($headers);

        foreach ($headers as $index => $header) {
            $columnLetter = Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue($columnLetter . '1', $header);
        }

        $currentRow = 2;
        $totalColumnLetter = Coordinate::stringFromColumnIndex($headerColumnCount);

        foreach ($this->offences as $offence) {
            $sheet->setCellValue('A' . $currentRow, $offence);

            $rowTotal = 0;

            foreach ($this->profiles as $profileIndex => $profile) {
                $count = $this->reportData[$offence][$profile] ?? 0;
                $rowTotal += $count;

                $columnLetter = Coordinate::stringFromColumnIndex($profileIndex + 2);
                $sheet->setCellValue($columnLetter . $currentRow, $count);
            }

            $sheet->setCellValue($totalColumnLetter . $currentRow, $rowTotal);
            $currentRow++;
        }

        $sheet->setCellValue('A' . $currentRow, 'Total');

        $grandTotal = 0;

        foreach ($this->profiles as $profileIndex => $profile) {
            $columnTotal = 0;

            foreach ($this->offences as $offence) {
                $columnTotal += $this->reportData[$offence][$profile] ?? 0;
            }

            $grandTotal += $columnTotal;
            $columnLetter = Coordinate::stringFromColumnIndex($profileIndex + 2);
            $sheet->setCellValue($columnLetter . $currentRow, $columnTotal);
        }

        $sheet->setCellValue($totalColumnLetter . $currentRow, $grandTotal);

        $headerRange = 'A1:' . $totalColumnLetter . '1';
        $sheet->getStyle($headerRange)->getFont()->setBold(true);
        $sheet->getStyle('A' . $currentRow . ':' . $totalColumnLetter . $currentRow)->getFont()->setBold(true);

        for ($columnIndex = 1; $columnIndex <= $headerColumnCount; $columnIndex++) {
            $columnLetter = Coordinate::stringFromColumnIndex($columnIndex);
            $sheet->getColumnDimension($columnLetter)->setAutoSize(true);
        }

        return $spreadsheet;
    }

    private function makeExportFilename(string $prefix): string
    {
        $modelName = $this->selectedModel ? class_basename($this->selectedModel) : 'profiles';
        $start = $this->startDate ? Carbon::parse($this->startDate)->format('Y-m-d') : now()->format('Y-m-d');
        $end = $this->endDate ? Carbon::parse($this->endDate)->format('Y-m-d') : $start;

        return Str::slug("{$prefix} {$modelName} {$start} {$end}") . '.xlsx';
    }

    public function render()
    {
        return view('livewire.app.returns-report', [
            'availableModels' => $this->getAvailableModels(),
        ]);
    }
}
