<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\PartyCategory;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class OldCases extends Component
{
    use AccessControl, WithPagination;

    protected array $categoryIds = [];

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public ?string $division = null;

    #[Url]
    public ?string $role = null;

    public string $status = '';

    public ?string $startDate = null;

    public ?string $endDate = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
        'startDate' => ['except' => null],
        'endDate' => ['except' => null],
    ];

    public function mount(): void
    {
        abort_unless(Auth::user()->can('create old case file') || Auth::user()->can('view old case files'), 403);

        $this->categoryIds = PartyCategory::query()
            ->whereIn('name', ['Complainant', 'Nominal Complainant', 'Defendant'])
            ->pluck('id', 'name')
            ->map(fn ($value) => (int) $value)
            ->toArray();

        // Ensure all required keys exist with fallback to 0
        $this->categoryIds = [
            'complainant' => $this->categoryIds['Complainant'] ?? 0,
            'nominalComplainant' => $this->categoryIds['Nominal Complainant'] ?? 0,
            'defendant' => $this->categoryIds['Defendant'] ?? 0,
        ];
    }

    public function updatedStartDate(): void
    {
        $this->resetPage();
    }

    public function updatedEndDate(): void
    {
        $this->resetPage();
    }

    public function clearDateFilters(): void
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->resetPage();
    }

    #[Computed()]
    public function cases()
    {
        $query = $this->getOldCasesQuery();

        // Division filter
        if ($this->division) {
            $query->where(function ($q) {
                $q->whereHasMorph('forwardable', '*', function ($forwardableQuery) {
                    $forwardableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                })->orWhereHasMorph('receivable', '*', function ($receivableQuery) {
                    $receivableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            });
        }

        // Role filter for admin navigation
        if ($this->role) {
            $models = static::modelsForAdminRoleFilter($this->role);
            if (! empty($models)) {
                $query->where(function ($q) use ($models) {
                    $q->whereIn('sendable_type', $models)
                        ->orWhereIn('forwardable_type', $models)
                        ->orWhereIn('receivable_type', $models);
                });
            }
        }

        if ($this->status !== '') {
            if ($this->status === 'ack') {
                $query->where('receivable_acknowledged', true);
            } elseif ($this->status === 'unack') {
                $query->where(function ($q) {
                    $q->whereNull('receivable_acknowledged')->orWhere('receivable_acknowledged', false);
                });
            }
        }

        if ($this->startDate) {
            $query->whereDate('old_case_files.sent_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('old_case_files.sent_at', '<=', $this->endDate);
        }

        if ($this->search !== '') {
            $search = trim($this->search);
            $query->notOld()->where(function ($q) use ($search) {
                $q->where('remand_application_number', 'like', "%{$search}%")
                    ->orWhere('ccr_number', 'like', "%{$search}%")
                    ->orWhere('court_number', 'like', "%{$search}%")
                    ->orWhere('court_name', 'like', "%{$search}%")
                    ->orWhereHas('parties', function ($p) use ($search) {
                        $p->where('fname', 'like', "%{$search}%")
                            ->orWhere('lname', 'like', "%{$search}%")
                            ->orWhereRaw("concat(fname, ' ', lname) like ?", ["%{$search}%"]);
                    });
            });
        }

        return $query->with(['parties.category'])->latest('id')->paginate(10);
    }

    public function render()
    {
        return view('livewire.app.old-cases');
    }

    protected function buildCaseTitle(object $case): string
    {
        $complainantNames = $this->collectPartyNames($case->parties, $this->categoryIds['complainant'] ?? 0);
        $nominalComplainantNames = $this->collectPartyNames($case->parties, $this->categoryIds['nominalComplainant'] ?? 0);
        $defendantNames = $this->collectPartyNames($case->parties, $this->categoryIds['defendant'] ?? 0);

        $complainants = ! empty($complainantNames)
            ? implode(', ', array_map(fn ($name) => $this->formatPartyName($name), $complainantNames))
            : (! empty($nominalComplainantNames)
                ? implode(', ', array_map(fn ($name) => $this->formatPartyName($name), $nominalComplainantNames))
                : 'Complainant');

        $defendants = ! empty($defendantNames)
            ? implode(', ', array_map(fn ($name) => $this->formatPartyName($name), $defendantNames))
            : 'Defendant';

        return "{$complainants} Vs. {$defendants}";
    }

    protected function collectPartyNames($parties, int $categoryId): array
    {
        return $parties
            ->where('party_category_id', $categoryId)
            ->map(fn ($party) => $party->fullName())
            ->filter(fn ($name) => filled($name))
            ->toArray();
    }

    protected function formatPartyName(string $name): string
    {
        return ucwords(strtolower($name));
    }

    protected function getCategoryIds(): array
    {
        return $this->categoryIds;
    }
}
