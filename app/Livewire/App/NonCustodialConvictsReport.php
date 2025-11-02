<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Concerns\ValidatesDateInputs;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NonCustodialConvictsReport extends Component
{
    use AccessControl;
    use ValidatesDateInputs;

    public $startDate;

    public $endDate;

    public $reportData = [];

    public $offences = [];

    public $chartData = [];

    public $totalConvicts = 0;

    protected array $dateInputFields = [
        'startDate',
        'endDate',
    ];

    public function mount(): void
    {
        $this->authorize('generate non custodial convicts report');
    }

    public function generateReport(): void
    {
        $this->validate([
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
        ]);

        $start = Carbon::parse($this->startDate)->startOfDay();
        $end = Carbon::parse($this->endDate)->endOfDay();

        $convicts = $this->getNonCustodialConvictsQuery()
            ->with('offences:id,name')
            ->when($this->startDate, fn($query) => $query->whereDate('admitted_at', '>=', $start))
            ->when($this->endDate, fn($query) => $query->whereDate('admitted_at', '<=', $end))
            ->get();

        if ($convicts->isEmpty()) {
            $this->resetReportData();

            flash()->info(
                title: 'No Data Found',
                message: 'No non-custodial convicts found in the selected date range. Please try different criteria.'
            );

            return;
        }

        $this->totalConvicts = $convicts->count();

        $offenceCounts = [];

        foreach ($convicts as $convict) {
            foreach ($convict->offences as $offence) {
                $offenceName = (string) $offence->name;
                $offenceCounts[$offenceName] = ($offenceCounts[$offenceName] ?? 0) + 1;
            }
        }

        if (empty($offenceCounts)) {
            $this->resetReportData();
            $this->totalConvicts = $convicts->count();

            flash()->info(
                title: 'No Offences Recorded',
                message: 'Non-custodial convicts within the selected date range do not have recorded offences.'
            );

            return;
        }

        ksort($offenceCounts);

        $this->offences = array_keys($offenceCounts);
        $this->reportData = $offenceCounts;

        $this->prepareChartData();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Report generated successfully!',
        ]);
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

        $spreadsheet = $this->buildSpreadsheet('Non-Custodial Convicts Report');

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, $this->makeExportFilename(), [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function prepareChartData(): void
    {
        $totals = [];

        foreach ($this->offences as $offence) {
            $totals[] = $this->reportData[$offence] ?? 0;
        }

        $this->chartData = [
            'labels' => $this->offences,
            'datasets' => [
                [
                    'label' => 'Non-Custodial Convicts',
                    'data' => $totals,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.8)',
                    'borderColor' => 'rgba(59, 130, 246, 1)',
                    'borderWidth' => 1,
                ],
            ],
        ];
    }

    private function buildSpreadsheet(string $sheetTitle): Spreadsheet
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle($sheetTitle);

        $sheet->setCellValue('A1', 'Offence');
        $sheet->setCellValue('B1', 'Total');

        $currentRow = 2;
        $grandTotal = 0;

        foreach ($this->offences as $offence) {
            $count = $this->reportData[$offence] ?? 0;
            $sheet->setCellValue('A' . $currentRow, $offence);
            $sheet->setCellValue('B' . $currentRow, $count);
            $grandTotal += $count;
            $currentRow++;
        }

        $sheet->setCellValue('A' . $currentRow, 'Total');
        $sheet->setCellValue('B' . $currentRow, $grandTotal);
        $currentRow++;

        $sheet->setCellValue('A' . $currentRow, 'Total Non-Custodial Convicts');
        $sheet->setCellValue('B' . $currentRow, $this->totalConvicts);

        $sheet->getStyle('A1:B1')->getFont()->setBold(true);
        $sheet->getStyle('A' . ($currentRow - 1) . ':B' . $currentRow)->getFont()->setBold(true);

        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('B')->setAutoSize(true);

        return $spreadsheet;
    }

    private function makeExportFilename(): string
    {
        $start = $this->startDate ? Carbon::parse($this->startDate)->format('Y-m-d') : now()->format('Y-m-d');
        $end = $this->endDate ? Carbon::parse($this->endDate)->format('Y-m-d') : $start;

        return Str::slug("non custodial convicts report {$start} {$end}") . '.xlsx';
    }

    private function resetReportData(): void
    {
        $this->reportData = [];
        $this->offences = [];
        $this->chartData = [];
        $this->totalConvicts = 0;
    }

    public function render()
    {
        return view('livewire.app.non-custodial-convicts-report');
    }
}
