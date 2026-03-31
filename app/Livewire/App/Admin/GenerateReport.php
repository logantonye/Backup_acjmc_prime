<?php

namespace App\Livewire\App\Admin;

use App\Concerns\AccessControl;
use App\Concerns\ValidatesDateInputs;
use App\Models\ConvictCategory;
use App\Models\DppCaseFile;
use App\Models\InmateCategory;
use App\Models\NonCustodialConvictCategory;
use App\Models\Profiles\Custodial;
use App\Models\Profiles\HighCourt;
use App\Models\Profiles\HighCourtFamilyCourt;
use App\Models\Profiles\MagistrateCourt;
use App\Models\Profiles\MagistrateFamilyCourt;
use App\Models\Profiles\Police;
use App\Models\Profiles\TacticalDivision;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Livewire\Component;

class GenerateReport extends Component
{
    use AccessControl;
    use ValidatesDateInputs;

    public string $reportCategory = '';

    public string $filterType = 'all';

    public ?string $specificId = null;

    public ?string $startDate = null;

    public ?string $endDate = null;

    /** Warrant type filter for suspects: 'with_warrant', 'without_warrant', or '' for all. */
    public string $warrantType = '';

    /** DPP sub-section navigation: 'court', 'police', or 'agencies'. */
    public string $dppSection = 'court';

    /** Custodial centre sub-section navigation for inmates. */
    public string $custodialSection = '';

    /** Convict category filter for convictions/registry. */
    public string $convictCategoryFilter = 'all';

    /** Specific convict category ID when convictCategoryFilter is 'specific'. */
    public ?string $convictCategoryId = null;

    /** Court filter for returns and custodial reports. */
    public string $courtFilter = 'all';

    /** Specific court ID when courtFilter is 'specific'. */
    public ?string $courtId = null;

    /** Case category for DPP Court sub-section. */
    public string $caseCategoryFilter = 'remand_application';

    public array $previewData = [];

    public bool $showPreview = false;

    public string $reportTitle = '';

    protected array $dateInputFields = ['startDate', 'endDate'];

    /**
     * All available report categories.
     *
     * @var array<string, string>
     */
    protected array $allCategories = [
        'police_suspects' => 'Police Divisions / Tactical Teams - Suspects',
        'other_agencies_suspects' => 'Other Law Enforcement Agencies - Suspects',
        'high_court_convictions' => 'High Court - Convictions',
        'high_court_family_court_convictions' => 'High Court Family Court - Convictions',
        'magistrate_court_convictions' => 'Magistrate Court - Convictions',
        'magistrate_court_family_convictions' => 'Magistrate Court Family Division - Convictions',
        'high_court_returns' => 'High Court - Returns',
        'high_court_family_court_returns' => 'High Court Family Court - Returns',
        'magistrate_court_returns' => 'Magistrate Court - Returns',
        'magistrate_court_family_returns' => 'Magistrate Court Family Division - Returns',
        'magistrate_forwarded_case_files' => 'Magistrate Court - Forwarded Case Files',
        'magistrate_family_forwarded_case_files' => 'Magistrate Court Family Division - Forwarded Case Files',
        'dpp_report' => 'DPP Report',
        'ccrr_convicts' => 'CCRR - Convicts Registry',
        'custodial_inmates' => 'Custodial - Inmates',
        'non_custodial_convicts' => 'Non-Custodial - Convicts',
    ];

    /**
     * Categories visible to each role.
     *
     * @var array<string, array<string>>
     */
    protected array $roleCategories = [
        'commissioner' => [
            'police_suspects',
            'other_agencies_suspects',
        ],
        'chief-judge' => [
            'high_court_convictions',
            'high_court_family_court_convictions',
            'high_court_returns',
            'high_court_family_court_returns',
        ],
        'chief-registrar' => [
            'magistrate_court_convictions',
            'magistrate_court_family_convictions',
            'magistrate_court_returns',
            'magistrate_court_family_returns',
            'magistrate_forwarded_case_files',
            'magistrate_family_forwarded_case_files',
        ],
        'attorney-general' => [
            'dpp_report',
        ],
        'ccrr' => [
            'ccrr_convicts',
        ],
        'custodial' => [
            'custodial_inmates',
        ],
        'non-custodial' => [
            'non_custodial_convicts',
        ],
    ];

    /** @var array<string, string> */
    public array $categories = [];

    public function mount(): void
    {
        $this->authorize('generate reports');
        $this->categories = $this->buildRoleCategories();
    }

    /**
     * Build the categories array based on the current user's role.
     *
     * @return array<string, string>
     */
    protected function buildRoleCategories(): array
    {
        $role = auth()->user()->roles->first()->name;

        if ($role === 'admin') {
            return $this->allCategories;
        }

        $allowed = $this->roleCategories[$role] ?? [];

        return array_filter(
            $this->allCategories,
            fn (string $key): bool => in_array($key, $allowed, strict: true),
            ARRAY_FILTER_USE_KEY,
        );
    }

    /**
     * Available police divisions and tactical divisions for the dropdown.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAvailableDivisionsProperty(): array
    {
        return Police::query()->orderBy('name')->get()->concat(
            TacticalDivision::query()->orderBy('name')->get()
        )->map(fn ($d) => [
            'id' => $d->getKey(),
            'type' => get_class($d),
            'name' => $d->name,
        ])->all();
    }

    /**
     * Available custodial centres for navigation tabs.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAvailableCustodialCentresProperty(): array
    {
        return Custodial::query()->orderBy('name')->get()->map(fn ($c) => [
            'id' => $c->getKey(),
            'name' => $c->name,
        ])->all();
    }

    /**
     * Available convict categories for the dropdown.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAvailableConvictCategoriesProperty(): array
    {
        return ConvictCategory::query()->orderBy('name')->get()->map(fn ($c) => [
            'id' => $c->getKey(),
            'name' => $c->name,
        ])->all();
    }

    /**
     * Available inmate categories for the dropdown.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAvailableInmateCategoriesProperty(): array
    {
        return InmateCategory::query()->orderBy('name')->get()->map(fn ($c) => [
            'id' => $c->getKey(),
            'name' => $c->name,
        ])->all();
    }

    /**
     * Available non-custodial convict categories for the dropdown.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAvailableNonCustodialCategoriesProperty(): array
    {
        return NonCustodialConvictCategory::query()->orderBy('name')->get()->map(fn ($c) => [
            'id' => $c->getKey(),
            'name' => $c->name,
        ])->all();
    }

    /**
     * Available High Court instances for the dropdown.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAvailableHighCourtsProperty(): array
    {
        return HighCourt::query()->orderBy('name')->get()->concat(
            HighCourtFamilyCourt::query()->orderBy('name')->get()
        )->map(fn ($c) => [
            'id' => $c->getKey(),
            'type' => get_class($c),
            'name' => $c->name,
        ])->all();
    }

    /**
     * Available Magistrate Court instances for the dropdown.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAvailableMagistrateCourtsProperty(): array
    {
        return MagistrateCourt::query()->orderBy('name')->get()->concat(
            MagistrateFamilyCourt::query()->orderBy('name')->get()
        )->map(fn ($c) => [
            'id' => $c->getKey(),
            'type' => get_class($c),
            'name' => $c->name,
        ])->all();
    }

    public function rules(): array
    {
        return [
            'reportCategory' => 'required|string',
            'startDate' => 'nullable|date',
            'endDate' => 'nullable|date|after_or_equal:startDate',
            'warrantType' => 'nullable|in:with_warrant,without_warrant',
            'dppSection' => 'nullable|in:court,police,agencies',
            'custodialSection' => 'nullable|string',
            'convictCategoryFilter' => 'nullable|in:all,specific',
            'convictCategoryId' => 'nullable|integer',
            'courtFilter' => 'nullable|in:all,specific',
            'courtId' => 'nullable|integer',
            'caseCategoryFilter' => 'nullable|in:remand_application,old_dpp,legal_advice,information_filed',
        ];
    }

    public function generatePreview(): void
    {
        $this->validate();

        $this->previewData = $this->fetchReportData();
        $this->showPreview = ! empty($this->previewData);
        $this->reportTitle = $this->buildReportTitle();

        if (empty($this->previewData)) {
            flash()->info(
                title: 'No Data Found',
                message: 'No records found for the selected criteria.'
            );
        }
    }

    protected function buildReportTitle(): string
    {
        $base = $this->allCategories[$this->reportCategory] ?? 'Report';

        if ($this->reportCategory === 'dpp_report') {
            $section = match ($this->dppSection) {
                'court' => ' - Court',
                'police' => ' - Police Divisions / Tactical Teams',
                'agencies' => ' - Other Law Enforcement Agencies',
                default => '',
            };

            return $base.$section;
        }

        if ($this->reportCategory === 'custodial_inmates' && $this->custodialSection) {
            return $base.' - '.$this->custodialSection;
        }

        return $base;
    }

    protected function fetchReportData(): array
    {
        return match ($this->reportCategory) {
            'police_suspects', 'other_agencies_suspects' => $this->getSuspectsData(),
            'high_court_convictions',
            'high_court_family_court_convictions',
            'magistrate_court_convictions',
            'magistrate_court_family_convictions' => $this->getConvictionsData(),
            'ccrr_convicts' => $this->getCcrrConvictsData(),
            'high_court_returns',
            'high_court_family_court_returns',
            'magistrate_court_returns',
            'magistrate_court_family_returns' => $this->getReturnsData(),
            'magistrate_forwarded_case_files',
            'magistrate_family_forwarded_case_files' => $this->getForwardedCaseFilesData(),
            'dpp_report' => $this->getDppReportData(),
            'custodial_inmates' => $this->getInmatesData(),
            'non_custodial_convicts' => $this->getNonCustodialData(),
            default => [],
        };
    }

    protected function getSuspectsData(): array
    {
        $isPolice = $this->reportCategory === 'police_suspects';

        $profileTypes = $isPolice
            ? ['App\\Models\\Profiles\\Police', 'App\\Models\\Profiles\\TacticalDivision']
            : ['App\\Models\\Profiles\\Dss', 'App\\Models\\Profiles\\Efcc', 'App\\Models\\Profiles\\Ndlea', 'App\\Models\\Profiles\\Naptip', 'App\\Models\\Profiles\\CivilDefence'];

        $query = $this->getSuspectsQuery()
            ->whereIn('profile_type', $profileTypes)
            ->with(['profile', 'complaints.offences', 'status']);

        if ($this->startDate) {
            $query->whereDate('arrested_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('arrested_at', '<=', Carbon::parse($this->endDate));
        }

        if ($this->warrantType === 'with_warrant') {
            $query->where('arrest_warrant', true);
        } elseif ($this->warrantType === 'without_warrant') {
            $query->where('arrest_warrant', false);
        }

        if ($this->filterType === 'specific' && $this->specificId) {
            $query->where('profile_id', $this->specificId);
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
                'offence' => $suspect->complaints->flatMap(fn ($complaint) => $complaint->offences->pluck('name'))->unique()->implode(', ') ?: 'N/A',
                'arrest_date' => $suspect->arrested_at?->format('d/m/Y') ?? 'N/A',
                'status' => $suspect->status?->name ?? 'N/A',
                'release_date' => $suspect->released_at?->format('d/m/Y') ?? 'N/A',
            ];
        }

        return $data;
    }

    protected function getConvictionsData(): array
    {
        $profileTypes = match ($this->reportCategory) {
            'high_court_convictions' => ['App\\Models\\Profiles\\HighCourt'],
            'high_court_family_court_convictions' => ['App\\Models\\Profiles\\HighCourtFamilyCourt'],
            'magistrate_court_convictions' => ['App\\Models\\Profiles\\MagistrateCourt'],
            'magistrate_court_family_convictions' => ['App\\Models\\Profiles\\MagistrateFamilyCourt'],
            default => [],
        };

        $query = $this->getConvictsQuery()
            ->whereIn('convictable_type', $profileTypes)
            ->with(['convictable', 'offences', 'category']);

        if ($this->startDate) {
            $query->whereDate('convicted_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('convicted_at', '<=', Carbon::parse($this->endDate));
        }

        if ($this->convictCategoryFilter === 'specific' && $this->convictCategoryId) {
            $query->where('category_id', $this->convictCategoryId);
        }

        if ($this->courtFilter === 'specific' && $this->courtId) {
            $query->where('convictable_id', $this->courtId);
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
                'conviction_type' => $convict->status?->name ?? 'N/A',
            ];
        }

        return $data;
    }

    protected function getReturnsData(): array
    {
        $profileTypes = match ($this->reportCategory) {
            'high_court_returns' => ['App\\Models\\Profiles\\HighCourt'],
            'high_court_family_court_returns' => ['App\\Models\\Profiles\\HighCourtFamilyCourt'],
            'magistrate_court_returns' => ['App\\Models\\Profiles\\MagistrateCourt'],
            'magistrate_court_family_returns' => ['App\\Models\\Profiles\\MagistrateFamilyCourt'],
            default => [],
        };

        $query = $this->getReturnsQuery()
            ->whereIn('returnable_type', $profileTypes)
            ->with(['returnable', 'type']);

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('created_at', '<=', Carbon::parse($this->endDate));
        }

        if ($this->courtFilter === 'specific' && $this->courtId) {
            $query->where('returnable_id', $this->courtId);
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

    protected function getForwardedCaseFilesData(): array
    {
        $forwardableTypes = $this->reportCategory === 'magistrate_forwarded_case_files'
            ? ['App\\Models\\Profiles\\MagistrateCourt']
            : ['App\\Models\\Profiles\\MagistrateFamilyCourt'];

        $query = $this->getCaseFilesQuery()
            ->whereIn('forwardable_type', $forwardableTypes)
            ->with(['forwardable', 'fileable', 'parties']);

        if ($this->startDate) {
            $query->whereDate('forwarded_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('forwarded_at', '<=', Carbon::parse($this->endDate));
        }

        if ($this->caseCategoryFilter === 'remand_application') {
            $query->where('category', 2);
        } elseif ($this->caseCategoryFilter === 'old_dpp') {
            $query->where('category', 1);
        }

        if ($this->courtFilter === 'specific' && $this->courtId) {
            $query->where('forwardable_id', $this->courtId);
        }

        $results = $query->get();
        $data = [];
        $serial = 1;

        foreach ($results as $caseFile) {
            $data[] = [
                'serial_number' => $serial++,
                'application_charge_number' => $caseFile->remand_application_number ?? $caseFile->ccr_number ?? 'N/A',
                'offences' => $caseFile->offences ?? 'N/A',
                'parties' => $caseFile->parties->pluck('name')->implode(', ') ?: 'N/A',
                'court_name' => $caseFile->forwardable?->name ?? 'N/A',
                'court_number' => $caseFile->court_number ?? 'N/A',
                'magistrate_name' => $caseFile->magistrate_name ?? 'N/A',
                'forwarded_at' => $caseFile->forwarded_at?->format('d/m/Y') ?? 'N/A',
                'received_at' => $caseFile->received_at?->format('d/m/Y') ?? 'N/A',
            ];
        }

        return $data;
    }

    protected function getDppReportData(): array
    {
        return match ($this->dppSection) {
            'court' => $this->getDppCourtData(),
            'police' => $this->getDppPoliceData(),
            'agencies' => $this->getDppAgenciesData(),
            default => [],
        };
    }

    protected function getDppCourtData(): array
    {
        $query = $this->getCaseFilesQuery()->with(['forwardable', 'fileable', 'parties']);

        if ($this->startDate) {
            $query->whereDate('forwarded_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('forwarded_at', '<=', Carbon::parse($this->endDate));
        }

        if ($this->caseCategoryFilter === 'remand_application') {
            $query->where('category', 2);
        } elseif ($this->caseCategoryFilter === 'old_dpp') {
            $query->where('category', 1);
        }

        if ($this->courtFilter === 'specific' && $this->courtId) {
            $query->where('forwardable_id', $this->courtId);
        }

        $results = $query->get();
        $data = [];
        $serial = 1;

        foreach ($results as $caseFile) {
            $data[] = [
                'serial_number' => $serial++,
                'application_charge_number' => $caseFile->remand_application_number ?? $caseFile->ccr_number ?? 'N/A',
                'offences' => $caseFile->offences ?? 'N/A',
                'parties' => $caseFile->parties->pluck('name')->implode(', ') ?: 'N/A',
                'court_name' => $caseFile->forwardable?->name ?? 'N/A',
                'court_number' => $caseFile->court_number ?? 'N/A',
                'magistrate_name' => $caseFile->magistrate_name ?? 'N/A',
                'forwarded_at' => $caseFile->forwarded_at?->format('d/m/Y') ?? 'N/A',
                'received_at' => $caseFile->received_at?->format('d/m/Y') ?? 'N/A',
            ];
        }

        return $data;
    }

    protected function getDppPoliceData(): array
    {
        $profileTypes = ['App\\Models\\Profiles\\Police', 'App\\Models\\Profiles\\TacticalDivision'];

        $query = DppCaseFile::query()
            ->whereIn('sendable_type', $profileTypes)
            ->with(['sendable', 'suspects.complaints.offences']);

        if ($this->startDate) {
            $query->whereDate('sent_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('sent_at', '<=', Carbon::parse($this->endDate));
        }

        if ($this->filterType === 'specific' && $this->specificId) {
            $query->where('sendable_id', $this->specificId);
        }

        $results = $query->get();
        $data = [];
        $serial = 1;

        foreach ($results as $dppCaseFile) {
            $suspectNames = $dppCaseFile->suspects->map(
                fn ($s) => trim("{$s->fname} {$s->mname} {$s->lname}")
            )->filter()->implode(', ') ?: 'N/A';

            $suspectOffences = $dppCaseFile->suspects->flatMap(
                fn ($s) => $s->complaints->flatMap(fn ($complaint) => $complaint->offences->pluck('name'))
            )->unique()->implode(', ') ?: 'N/A';

            $data[] = [
                'serial_number' => $serial++,
                'crime_registration_number' => $dppCaseFile->ccr_number ?? 'N/A',
                'offences' => $suspectOffences,
                'suspect_names' => $suspectNames,
                'division_name' => $dppCaseFile->sendable?->name ?? 'N/A',
                'ipo' => $dppCaseFile->ipo ?? 'N/A',
                'sent_at' => $dppCaseFile->sent_at?->format('d/m/Y') ?? 'N/A',
                'received_at' => $dppCaseFile->received_at?->format('d/m/Y') ?? 'N/A',
            ];
        }

        return $data;
    }

    protected function getDppAgenciesData(): array
    {
        $profileTypes = [
            'App\\Models\\Profiles\\Dss',
            'App\\Models\\Profiles\\Efcc',
            'App\\Models\\Profiles\\Ndlea',
            'App\\Models\\Profiles\\Naptip',
            'App\\Models\\Profiles\\CivilDefence',
        ];

        $query = DppCaseFile::query()
            ->whereIn('sendable_type', $profileTypes)
            ->with(['sendable', 'suspects.complaints.offences']);

        if ($this->startDate) {
            $query->whereDate('sent_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('sent_at', '<=', Carbon::parse($this->endDate));
        }

        $results = $query->get();
        $data = [];
        $serial = 1;

        foreach ($results as $dppCaseFile) {
            $suspectNames = $dppCaseFile->suspects->map(
                fn ($s) => trim("{$s->fname} {$s->mname} {$s->lname}")
            )->filter()->implode(', ') ?: 'N/A';

            $suspectOffences = $dppCaseFile->suspects->flatMap(
                fn ($s) => $s->complaints->flatMap(fn ($complaint) => $complaint->offences->pluck('name'))
            )->unique()->implode(', ') ?: 'N/A';

            $data[] = [
                'serial_number' => $serial++,
                'crime_registration_number' => $dppCaseFile->ccr_number ?? 'N/A',
                'offences' => $suspectOffences,
                'suspect_names' => $suspectNames,
                'division_name' => $dppCaseFile->sendable?->name ?? 'N/A',
                'ipo' => $dppCaseFile->ipo ?? 'N/A',
                'sent_at' => $dppCaseFile->sent_at?->format('d/m/Y') ?? 'N/A',
                'received_at' => $dppCaseFile->received_at?->format('d/m/Y') ?? 'N/A',
            ];
        }

        return $data;
    }

    protected function getInmatesData(): array
    {
        $query = $this->getInmatesQuery()
            ->with(['inmateable', 'offences', 'category', 'status']);

        if ($this->custodialSection) {
            $centreIds = Custodial::query()
                ->where('name', 'like', "%{$this->custodialSection}%")
                ->pluck('id');

            $query->where('inmateable_type', 'App\\Models\\Profiles\\Custodial')
                ->whereIn('inmateable_id', $centreIds);
        }

        if ($this->startDate) {
            $query->whereDate('admitted_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('admitted_at', '<=', Carbon::parse($this->endDate));
        }

        if ($this->convictCategoryFilter === 'specific' && $this->convictCategoryId) {
            $query->where('inmate_category_id', $this->convictCategoryId);
        }

        if ($this->courtFilter === 'specific' && $this->courtId) {
            $query->where('court_id', $this->courtId);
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
                'charge_number' => $inmate->charge_number ?? 'N/A',
                'offence' => $inmate->offences->pluck('name')->implode(', ') ?: 'N/A',
                'section_of_law' => $inmate->section_of_law ?? 'N/A',
                'arraigned_at' => $inmate->arraigned_at?->format('d/m/Y') ?? 'N/A',
                'facility' => $inmate->inmateable?->name ?? 'N/A',
                'admitted_at' => $inmate->admitted_at?->format('d/m/Y') ?? 'N/A',
                'status' => $inmate->status?->name ?? 'N/A',
                'judge_magistrate' => $inmate->judge_magistrate ?? 'N/A',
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

        if ($this->convictCategoryFilter === 'specific' && $this->convictCategoryId) {
            $query->where('convict_category_id', $this->convictCategoryId);
        }

        $results = $query->get();
        $data = [];
        $serial = 1;

        foreach ($results as $convict) {
            $data[] = [
                'serial_number' => $serial++,
                'category' => $convict->category?->name ?? 'N/A',
                'convict_name' => $convict->name ?? 'N/A',
                'gender' => $convict->gender ?? 'N/A',
                'charge_number' => $convict->charge_number ?? 'N/A',
                'offence' => $convict->offences->pluck('name')->implode(', ') ?: 'N/A',
                'section_of_law' => $convict->section_of_law ?? 'N/A',
                'arraigned_at' => $convict->arraigned_at?->format('d/m/Y') ?? 'N/A',
                'judge_magistrate' => $convict->judge_magistrate ?? 'N/A',
                'sentence' => $convict->sentence ?? 'N/A',
                'sentenced_at' => $convict->admitted_at?->format('d/m/Y') ?? 'N/A',
                'released_at' => $convict->released_at?->format('d/m/Y') ?? 'N/A',
                'status' => $convict->status?->name ?? 'N/A',
            ];
        }

        return $data;
    }

    protected function getCcrrConvictsData(): array
    {
        $query = $this->getConvictsQuery()
            ->with(['convictable', 'offences', 'category', 'status']);

        if ($this->startDate) {
            $query->whereDate('convicted_at', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('convicted_at', '<=', Carbon::parse($this->endDate));
        }

        if ($this->convictCategoryFilter === 'specific' && $this->convictCategoryId) {
            $query->where('category_id', $this->convictCategoryId);
        }

        if ($this->courtFilter === 'specific' && $this->courtId) {
            $query->where('convictable_id', $this->courtId);
        }

        $results = $query->get();
        $data = [];
        $serial = 1;

        foreach ($results as $convict) {
            $data[] = [
                'serial_number' => $serial++,
                'charge_number' => $convict->charge_number ?? 'N/A',
                'convict_name' => trim("{$convict->fname} {$convict->mname} {$convict->lname}") ?: 'N/A',
                'gender' => $convict->gender ?? 'N/A',
                'offence' => $convict->offences->pluck('name')->implode(', ') ?: 'N/A',
                'conviction_date' => $convict->convicted_at?->format('d/m/Y') ?? 'N/A',
                'sentence' => $convict->sentence ?? 'N/A',
                'conviction_type' => $convict->status?->name ?? 'N/A',
                'court_name' => $convict->convictable?->name ?? 'N/A',
                'court_number' => $convict->court_number ?? 'N/A',
            ];
        }

        return $data;
    }

    public function updatedReportCategory(): void
    {
        $this->resetPreview();
        $this->reset([
            'warrantType',
            'filterType',
            'specificId',
            'dppSection',
            'custodialSection',
            'convictCategoryFilter',
            'convictCategoryId',
            'courtFilter',
            'courtId',
            'caseCategoryFilter',
        ]);
        $this->dppSection = 'court';
        $this->convictCategoryFilter = 'all';
        $this->courtFilter = 'all';
        $this->caseCategoryFilter = 'remand_application';
        $this->filterType = 'all';
    }

    public function updatedDppSection(): void
    {
        $this->resetPreview();
    }

    public function updatedCustodialSection(): void
    {
        $this->resetPreview();
    }

    public function downloadPdf(): mixed
    {
        if (empty($this->previewData)) {
            flash()->error(
                title: 'Error',
                message: 'Generate a preview first before downloading.'
            );

            return null;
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

        $filename = str($this->reportTitle)->slug().'-'.now()->format('Y-m-d').'.pdf';

        return response()->streamDownload(fn () => print ($pdf->output()), $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    protected function getPdfView(): string
    {
        return match ($this->reportCategory) {
            'police_suspects', 'other_agencies_suspects' => 'pdf.admin.suspects',
            'high_court_convictions',
            'high_court_family_court_convictions',
            'magistrate_court_convictions',
            'magistrate_court_family_convictions' => 'pdf.admin.convictions',
            'ccrr_convicts' => 'pdf.admin.ccrr-convicts',
            'high_court_returns',
            'high_court_family_court_returns',
            'magistrate_court_returns',
            'magistrate_court_family_returns' => 'pdf.admin.returns',
            'magistrate_forwarded_case_files',
            'magistrate_family_forwarded_case_files',
            'dpp_report' => 'pdf.admin.case-files',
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

    public function render(): View
    {
        return view('livewire.app.admin.generate-report');
    }
}
