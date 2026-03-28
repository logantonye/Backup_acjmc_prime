<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Enums\CaseFileCategory;
<<<<<<< HEAD
use App\Models\CaseFile;
=======
>>>>>>> main
use App\Models\PartyCategory;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CaseFiles extends Component
{
    use AccessControl, WithPagination;

    protected array $categoryIds = [];

    public string $type;

    #[Url]
    public string $search = '';

    #[Url]
    public ?string $division = null;

    #[Url]
    public ?int $category = null;

    public string $status = '';

    public ?string $startDate = null;

    public ?string $endDate = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
        'category' => ['except' => null],
    ];

    public function mount(string $type): void
    {
        abort_if(
            $type != 'sent' &&
                $type != 'received' &&
                $type != 'forwarded' &&
                $type != 'view',
            404,
        );
<<<<<<< HEAD

        // Check if viewing a specific division's files
        $isDivisionView = request()->has('division');

        if ($type == 'sent') {
            // Allow if user has send permission OR viewing a division they can view cases for
            if (! $isDivisionView) {
                $this->authorize('send case file');
            } else {
                // For division view, check if user can view divisions
                $this->authorize('view divisions');

                // Verify the division they're trying to view is in their allowed list
                $allowedTypes = $this->getAccessControlModels('view divisions');
                abort_if(empty($allowedTypes), 403, 'You do not have access to view this division.');
            }
        } elseif ($type == 'received') {
            // For division view, check if user can view divisions instead of requiring receive permission
            if ($isDivisionView) {
                $this->authorize('view divisions');

                $allowedTypes = $this->getAccessControlModels('view divisions');
                abort_if(empty($allowedTypes), 403, 'You do not have access to view this division.');
            } else {
                $this->authorize('receive case file');
            }
        } elseif ($type == 'forwarded') {
            // For division view, check if user can view divisions instead of requiring forward permission
            if ($isDivisionView) {
                $this->authorize('view divisions');

                $allowedTypes = $this->getAccessControlModels('view divisions');
                abort_if(empty($allowedTypes), 403, 'You do not have access to view this division.');
            } else {
                $this->authorize('forward case file');
            }
        } else {
            // type == 'view'
            // For division view, check if user can view divisions instead of requiring view case file permission
            if ($isDivisionView) {
                $this->authorize('view divisions');

                $allowedTypes = $this->getAccessControlModels('view divisions');
                abort_if(empty($allowedTypes), 403, 'You do not have access to view this division.');
            } else {
                $this->authorize('view case file');
            }
        }

=======
        if ($type == 'sent') {
            $this->authorize('send case file');
        } elseif ($type == 'received') {
            $this->authorize('receive case file');
        } elseif ($type == 'forwarded') {
            $this->authorize('forward case file');
        } else {
            $this->authorize('view case file');
        }
>>>>>>> main
        $this->type = $type;

        $this->categoryIds = PartyCategory::query()
            ->whereIn('name', [
                'Complainant',
                'Nominal Complainant',
                'Defendant',
            ])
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

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function updatedStartDate(): void
    {
        $this->resetPage();
    }

    public function updatedEndDate(): void
    {
        $this->resetPage();
    }

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function clearDateFilters(): void
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->resetPage();
    }

    #[Computed]
    public function caseFiles()
    {
        $profile = Auth::user()->profile;

<<<<<<< HEAD
        // If user has division parameter but doesn't have 'view case file' permission,
        // build query based on 'view divisions' permission instead
        if ($this->division && ! Auth::user()->can('view case file')) {
            $allowedTypes = $this->getAccessControlModels('view divisions');

            $query = CaseFile::query()
                ->whereIn('fileable_type', $allowedTypes)
                ->with(['parties.category']);
        } else {
            $query = Auth::user()->can('view case file')
                ? $this->getCaseFilesQuery()
                : $profile->caseFiles()->with(['parties.category']);
        }
=======
        $query = Auth::user()->can('view case file')
            ? $this->getCaseFilesQuery()
            : $profile->caseFiles()->with(['parties.category']);
>>>>>>> main

        // Category filter
        if ($this->category !== null) {
            $query->where('category', $this->category);
        }

        // Division filter
        if ($this->division) {
            // Filter based on forwardable (sender) or receivable (receiver)
            $query->where(function ($q) {
                $q->whereHasMorph('forwardable', '*', function (
                    $forwardableQuery,
                ) {
                    $forwardableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                })
                    ->orWhereHasMorph('receivable', '*', function (
                        $receivableQuery,
                    ) {
                        $receivableQuery->whereHas('user', function (
                            $userQuery,
                        ) {
                            $userQuery->where('id', $this->division);
                        });
                    })
                    ->orWhereHasMorph('fileable', '*', function (
                        $fileableQuery,
                    ) {
                        $fileableQuery->whereHas('user', function ($userQuery) {
                            $userQuery->where('id', $this->division);
                        });
                    });
            });
        }

        // Status filter (acknowledged/unacknowledged) depends on which column is relevant to type
        if ($this->status !== '') {
            $column = match ($this->type) {
                'sent' => 'forwardable_acknowledged',
                'forwarded' => 'receivable_acknowledged',
                'received' => 'receivable_acknowledged',
                default => null,
            };
            if ($column) {
                if ($this->status === 'ack') {
                    $query->where($column, true);
                } elseif ($this->status === 'unack') {
                    $query->where(function ($q) use ($column) {
                        $q->whereNull($column)->orWhere($column, false);
                    });
                }
            }
        }

        if ($this->search !== '') {
            $search = trim($this->search);
            $query->where(function ($q) use ($search) {
                $q->where('remand_application_number', 'like', "%{$search}%")
                    ->orWhere('ccr_number', 'like', "%{$search}%")
                    ->orWhere('court_number', 'like', "%{$search}%")
                    ->orWhere('court_name', 'like', "%{$search}%")
                    ->orWhereHas('parties', function ($p) use ($search) {
                        $p->where('fname', 'like', "%{$search}%")
                            ->orWhere('lname', 'like', "%{$search}%")
                            ->orWhereRaw("concat(fname, ' ', lname) like ?", [
                                "%{$search}%",
                            ]);
                    });
            });
        }

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        return $query->latest('id')->paginate(10);
    }

    #[Computed]
    public function categories(): array
    {
        return CaseFileCategory::cases();
    }

    public function render()
    {
        return view('livewire.app.case-files');
    }

    protected function buildCaseTitle(object $case): string
    {
        $complainantNames = $this->collectPartyNames(
            $case->parties,
            $this->categoryIds['complainant'] ?? 0,
        );
        $nominalComplainantNames = $this->collectPartyNames(
            $case->parties,
            $this->categoryIds['nominalComplainant'] ?? 0,
        );
        $defendantNames = $this->collectPartyNames(
            $case->parties,
            $this->categoryIds['defendant'] ?? 0,
        );

        $complainants = ! empty($complainantNames)
            ? implode(
                ', ',
                array_map(
                    fn ($name) => $this->formatPartyName($name),
                    $complainantNames,
                ),
            )
            : (! empty($nominalComplainantNames)
                ? implode(
                    ', ',
                    array_map(
                        fn ($name) => $this->formatPartyName($name),
                        $nominalComplainantNames,
                    ),
                )
                : 'Complainant');

        $defendants = ! empty($defendantNames)
            ? implode(
                ', ',
                array_map(
                    fn ($name) => $this->formatPartyName($name),
                    $defendantNames,
                ),
            )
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

    protected function formatPartyName(?string $name): string
    {
        return ucwords(strtolower($name ?? 'N/A'));
    }

    protected function getCategoryIds(): array
    {
        return $this->categoryIds;
    }
}
