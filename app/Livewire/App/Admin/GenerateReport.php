<?php

namespace App\Livewire\App\Admin;

use App\Concerns\AccessControl;
use App\Concerns\ValidatesDateInputs;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Livewire\Component;

class GenerateReport extends Component
{
    use AccessControl;
    use ValidatesDateInputs;

    public string $reportCategory = '';
<<<<<<< HEAD

    public string $filterType = 'all';

    public ?string $specificId = null;

    public ?string $startDate = null;

    public ?string $endDate = null;

    public array $previewData = [];

    public bool $showPreview = false;

=======
    public string $filterType = 'all';
    public ?string $specificId = null;
    public ?string $startDate = null;
    public ?string $endDate = null;

    public array $previewData = [];
    public bool $showPreview = false;
>>>>>>> main
    public string $reportTitle = '';

    protected array $dateInputFields = ['startDate', 'endDate'];

    /**
     * Available report categories based on admin permissions.
     */
    public array $categories = [
        'police_suspects' => 'Police Divisions / Tactical Teams - Suspects',
        'other_agencies_suspects' => 'Other Law Enforcement Agencies - Suspects',
        'high_court_convictions' => 'High Court - Convictions',
        'magistrate_court_convictions' => 'Magistrate Court - Convictions',
        'high_court_returns' => 'High Court - Returns',
        'magistrate_court_returns' => 'Magistrate Court - Returns',
        'custodial_inmates' => 'Custodial - Inmates',
        'non_custodial_convicts' => 'Non-Custodial - Convicts',
        'ccrr_convicts' => 'CCRR - Convicts Registry',
    ];

    public function mount(): void
    {
        $this->authorize('generate reports');
    }

    public function rules(): array
    {
        return [
            'reportCategory' => 'required|string',
            'filterType' => 'required|in:all,specific',
            'specificId' => 'nullable|required_if:filterType,specific',
            'startDate' => 'nullable|date',
            'endDate' => 'nullable|date|after_or_equal:startDate',
        ];
    }

    public function generatePreview(): void
    {
        $this->validate();

        $this->previewData = $this->fetchReportData();
<<<<<<< HEAD
        $this->showPreview = ! empty($this->previewData);
=======
        $this->showPreview = !empty($this->previewData);
>>>>>>> main
        $this->reportTitle = $this->categories[$this->reportCategory] ?? 'Report';

        if (empty($this->previewData)) {
            flash()->info(
                title: 'No Data Found',
                message: 'No records found for the selected criteria.'
            );
        }
    }

    protected function fetchReportData(): array
    {
        return match ($this->reportCategory) {
            'police_suspects', 'other_agencies_suspects' => $this->getSuspectsData(),
            'high_court_convictions', 'magistrate_court_convictions' => $this->getConvictionsData(),
            'high_court_returns', 'magistrate_court_returns' => $this->getReturnsData(),
            'custodial_inmates' => $this->getInmatesData(),
            'non_custodial_convicts' => $this->getNonCustodialData(),
            'ccrr_convicts' => $this->getCcrrConvictsData(),
            default => [],
        };
    }

    protected function getSuspectsData(): array
    {
        $profileTypes = $this->reportCategory === 'police_suspects'
            ? ['App\\Models\\Profiles\\Police', 'App\\Models\\Profiles\\TacticalDivision']
            : ['App\\Models\\Profiles\\Dss', 'App\\Models\\Profiles\\Efcc', 'App\\Models\\Profiles\\Ndlea', 'App\\Models\\Profiles\\Naptip', 'App\\Models\\Profiles\\CivilDefence'];

        $query = $this->getSuspectsQuery()
            ->whereIn('profile_type', $profileTypes)
            ->with(['profile', 'offences', 'status']);

        if ($this->startDate) {
            $query->whereDate('arrested_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('arrested_at', '<=', Carbon::parse($this->endDate));
        }

        $results = $query->get();
        $data = [];
        $serial = 1;

        foreach ($results as $suspect) {
            $data[] = [
                'serial_number' => $serial++,
                'crime_registration_number' => $suspect->crime_registration_number ?? 'N/A',
                'division_name' => $suspect->profile?->name ?? 'N/A',
                'suspect_name' => trim("{$suspect->fname} {$suspect->mname} {$suspect->lname}") ?: 'N/A',
                'gender' => $suspect->gender ?? 'N/A',
                'offence' => $suspect->offences->pluck('name')->implode(', ') ?: 'N/A',
                'arrest_date' => $suspect->arrested_at?->format('d/m/Y') ?? 'N/A',
                'status' => $suspect->status?->name ?? 'N/A',
                'release_date' => $suspect->released_at?->format('d/m/Y') ?? 'N/A',
            ];
        }

        return $data;
    }

    protected function getConvictionsData(): array
    {
        $profileTypes = $this->reportCategory === 'high_court_convictions'
            ? ['App\\Models\\Profiles\\HighCourt', 'App\\Models\\Profiles\\HighCourtFamilyCourt']
            : ['App\\Models\\Profiles\\MagistrateCourt', 'App\\Models\\Profiles\\MagistrateFamilyCourt'];

        $query = $this->getConvictsQuery()
            ->whereIn('convictable_type', $profileTypes)
            ->with(['convictable', 'offences', 'category']);

        if ($this->startDate) {
            $query->whereDate('convicted_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('convicted_at', '<=', Carbon::parse($this->endDate));
        }

        $results = $query->get();
        $data = [];
        $serial = 1;

        foreach ($results as $convict) {
            $data[] = [
                'serial_number' => $serial++,
                'category' => $convict->category?->name ?? 'N/A',
                'convict_name' => trim("{$convict->fname} {$convict->mname} {$convict->lname}") ?: 'N/A',
                'gender' => $convict->gender ?? 'N/A',
                'offence' => $convict->offences->pluck('name')->implode(', ') ?: 'N/A',
                'charge_number' => $convict->charge_number ?? 'N/A',
                'conviction_date' => $convict->convicted_at?->format('d/m/Y') ?? 'N/A',
                'sentence' => $convict->sentence ?? 'N/A',
                'court_name' => $convict->convictable?->name ?? 'N/A',
            ];
        }

        return $data;
    }

    protected function getReturnsData(): array
    {
        $profileTypes = $this->reportCategory === 'high_court_returns'
            ? ['App\\Models\\Profiles\\HighCourt', 'App\\Models\\Profiles\\HighCourtFamilyCourt']
            : ['App\\Models\\Profiles\\MagistrateCourt', 'App\\Models\\Profiles\\MagistrateFamilyCourt'];

        $query = $this->getReturnsQuery()
            ->whereIn('returnable_type', $profileTypes)
            ->with(['returnable', 'type']);

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('created_at', '<=', Carbon::parse($this->endDate));
        }

        $results = $query->get();
        $data = [];
        $serial = 1;

        foreach ($results as $return) {
            $data[] = [
                'serial_number' => $serial++,
                'court_name' => $return->returnable?->name ?? 'N/A',
                'return_type' => $return->type?->name ?? 'N/A',
                'period_start' => $return->started_at?->format('d/m/Y') ?? 'N/A',
                'period_end' => $return->ended_at?->format('d/m/Y') ?? 'N/A',
                'status' => $return->status ?? 'N/A',
                'submitted_at' => $return->created_at?->format('d/m/Y') ?? 'N/A',
            ];
        }

        return $data;
    }

    protected function getInmatesData(): array
    {
        $query = $this->getInmatesQuery()
            ->with(['inmateable', 'offences', 'category', 'status']);

        if ($this->startDate) {
            $query->whereDate('admitted_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('admitted_at', '<=', Carbon::parse($this->endDate));
        }

        $results = $query->get();
        $data = [];
        $serial = 1;

        foreach ($results as $inmate) {
            $data[] = [
                'serial_number' => $serial++,
                'category' => $inmate->category?->name ?? 'N/A',
                'inmate_name' => $inmate->name ?? 'N/A',
                'gender' => $inmate->gender ?? 'N/A',
                'offence' => $inmate->offences->pluck('name')->implode(', ') ?: 'N/A',
                'facility' => $inmate->inmateable?->name ?? 'N/A',
                'admitted_at' => $inmate->admitted_at?->format('d/m/Y') ?? 'N/A',
                'status' => $inmate->status?->name ?? 'N/A',
            ];
        }

        return $data;
    }

    protected function getNonCustodialData(): array
    {
        $query = $this->getNonCustodialConvictsQuery()
            ->with(['convictable', 'offences', 'category', 'status']);

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('created_at', '<=', Carbon::parse($this->endDate));
        }

        $results = $query->get();
        $data = [];
        $serial = 1;

        foreach ($results as $convict) {
            $data[] = [
                'serial_number' => $serial++,
                'category' => $convict->category?->name ?? 'N/A',
                'convict_name' => trim("{$convict->fname} {$convict->mname} {$convict->lname}") ?: 'N/A',
                'gender' => $convict->gender ?? 'N/A',
                'offence' => $convict->offences->pluck('name')->implode(', ') ?: 'N/A',
                'sentence' => $convict->sentence ?? 'N/A',
                'status' => $convict->status?->name ?? 'N/A',
            ];
        }

        return $data;
    }

    protected function getCcrrConvictsData(): array
    {
        // CCRR convicts are all convicts from the registry
        $query = $this->getConvictsQuery()
            ->with(['convictable', 'offences', 'category']);

        if ($this->startDate) {
            $query->whereDate('convicted_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('convicted_at', '<=', Carbon::parse($this->endDate));
        }

        $results = $query->get();
        $data = [];
        $serial = 1;

        foreach ($results as $convict) {
            $data[] = [
                'serial_number' => $serial++,
                'category' => $convict->category?->name ?? 'N/A',
                'convict_name' => trim("{$convict->fname} {$convict->mname} {$convict->lname}") ?: 'N/A',
                'gender' => $convict->gender ?? 'N/A',
                'offence' => $convict->offences->pluck('name')->implode(', ') ?: 'N/A',
                'charge_number' => $convict->charge_number ?? 'N/A',
                'conviction_date' => $convict->convicted_at?->format('d/m/Y') ?? 'N/A',
                'sentence' => $convict->sentence ?? 'N/A',
                'court_name' => $convict->convictable?->name ?? 'N/A',
            ];
        }

        return $data;
    }

    public function downloadPdf()
    {
        if (empty($this->previewData)) {
            flash()->error(
                title: 'Error',
                message: 'Generate a preview first before downloading.'
            );
<<<<<<< HEAD

=======
>>>>>>> main
            return;
        }

        $view = $this->getPdfView();
        $pdf = Pdf::loadView($view, [
            'data' => $this->previewData,
            'title' => $this->reportTitle,
            'filters' => [
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
            ],
        ])->setPaper('a4', 'landscape');

<<<<<<< HEAD
        $filename = str($this->reportTitle)->slug().'-'.now()->format('Y-m-d').'.pdf';

        return response()->streamDownload(fn () => print ($pdf->output()), $filename, [
=======
        $filename = str($this->reportTitle)->slug() . '-' . now()->format('Y-m-d') . '.pdf';

        return response()->streamDownload(fn () => print($pdf->output()), $filename, [
>>>>>>> main
            'Content-Type' => 'application/pdf',
        ]);
    }

    protected function getPdfView(): string
    {
        return match ($this->reportCategory) {
            'police_suspects', 'other_agencies_suspects' => 'pdf.admin.suspects',
            'high_court_convictions', 'magistrate_court_convictions', 'ccrr_convicts' => 'pdf.admin.convictions',
            'high_court_returns', 'magistrate_court_returns' => 'pdf.admin.returns',
            'custodial_inmates' => 'pdf.admin.inmates',
            'non_custodial_convicts' => 'pdf.admin.non-custodial',
            default => 'pdf.admin.generic',
        };
    }

    public function resetPreview(): void
    {
        $this->showPreview = false;
        $this->previewData = [];
    }

    public function render()
    {
        return view('livewire.app.admin.generate-report');
    }
}
