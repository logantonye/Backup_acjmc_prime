<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Enums\CaseFileCategory;
use App\Models\PartyCategory;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class LegalAdvices extends Component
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

        // Check if viewing a specific division
        $isDivisionView = request()->has('division');

        if ($type == 'sent') {
            // For division view, check if user can view divisions instead of requiring send permission
            if ($isDivisionView) {
                $this->authorize('view divisions');
                $allowedTypes = $this->getAccessControlModels('view divisions');
                abort_if(empty($allowedTypes), 403, 'You do not have access to view this division.');
            } else {
                $this->authorize('send legal advice');
            }
        } elseif ($type == 'received') {
            // For division view, check if user can view divisions instead of requiring receive permission
            if ($isDivisionView) {
                $this->authorize('view divisions');
                $allowedTypes = $this->getAccessControlModels('view divisions');
                abort_if(empty($allowedTypes), 403, 'You do not have access to view this division.');
            } else {
                $this->authorize('receive legal advice');
            }
        } elseif ($type == 'forwarded') {
            // For division view, check if user can view divisions instead of requiring forward permission
            if ($isDivisionView) {
                $this->authorize('view divisions');
                $allowedTypes = $this->getAccessControlModels('view divisions');
                abort_if(empty($allowedTypes), 403, 'You do not have access to view this division.');
            } else {
                $this->authorize('forward legal advice');
            }
        } else {
            // type == 'view'
            // For division view, check if user can view divisions instead of requiring view legal advice permission
            if ($isDivisionView) {
                $this->authorize('view divisions');
                $allowedTypes = $this->getAccessControlModels('view divisions');
                abort_if(empty($allowedTypes), 403, 'You do not have access to view this division.');
            } else {
                $this->authorize('view legal advice');
            }
=======
        if ($type == 'sent') {
            $this->authorize('send legal advice');
        } elseif ($type == 'received') {
            $this->authorize('receive legal advice');
        } elseif ($type == 'forwarded') {
            $this->authorize('forward legal advice');
        } else {
            $this->authorize('view legal advice');
>>>>>>> main
        }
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

    public function clearDateFilters(): void
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->resetPage();
    }

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function legalAdvices()
    {
        $profile = Auth::user()->profile;

<<<<<<< HEAD
        // If viewing a specific division and user doesn't have legal advice permissions
        if ($this->division && !Auth::user()->can('view legal advice') && !Auth::user()->can('forward legal advice') && !Auth::user()->can('receive legal advice') && !Auth::user()->can('send legal advice')) {
            // Use view divisions permission to get legal advices for that division
            $allowedTypes = $this->getAccessControlModels('view divisions');
            
            $query = \App\Models\LegalAdvice::query()
                ->whereIn('sendable_type', $allowedTypes)
                ->with(['parties.category', 'status'])
                ->notOld();
        } elseif (Auth::user()->can('forward legal advice') || Auth::user()->can('receive legal advice') || Auth::user()->can('send legal advice')) {
            $query = \App\Models\LegalAdvice::where(function ($q) use ($profile) {
                $q->where(function ($sq) use ($profile) {
                    $sq->where('forwardable_id', $profile->id)
                        ->where('forwardable_type', get_class($profile));
                })->orWhere(function ($sq) use ($profile) {
                    $sq->where('receivable_id', $profile->id)
                        ->where('receivable_type', get_class($profile));
                })->orWhere(function ($sq) use ($profile) {
                    $sq->where('sendable_id', $profile->id)
                        ->where('sendable_type', get_class($profile));
                });
            })->with(['parties.category', 'status']);

            if (Auth::user()->can('forward legal advice')) {
                $query->where('sent_at', '!=', null);
            } elseif (Auth::user()->can('receive legal advice')) {
                $query->where('forwarded_at', '!=', null);
            } elseif (Auth::user()->can('send legal advice')) {
                $query->notOld();
            }
=======
        if (Auth::user()->can('forward legal advice')) {
            $query = $profile
                ->legalAdvices()
                ->with(['parties.category', 'status'])
                ->where('sent_at', '!=', null);
        } elseif (Auth::user()->can('receive legal advice')) {
            $query = $profile
                ->legalAdvices()
                ->with(['parties.category', 'status'])
                ->where('forwarded_at', '!=', null);
        } elseif (Auth::user()->can('send legal advice')) {
            $query = $profile
                ->legalAdvices()
                ->with(['parties.category', 'status'])
                ->notOld();
>>>>>>> main
        } else {
            $query = $this->getLegalAdvicesQuery()
                ->with(['parties.category', 'status'])
                ->notOld();
        }

        // Category filter
        if ($this->category !== null) {
            $query->where('category', $this->category);
        }

        // Division filter
        if ($this->division) {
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
                    ->orWhereHasMorph('sendable', '*', function (
                        $sendableQuery,
                    ) {
                        $sendableQuery->whereHas('user', function ($userQuery) {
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
        return view('livewire.app.legal-advices');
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

    protected function formatPartyName(string $name): string
    {
        return ucwords(strtolower($name));
    }

    protected function getCategoryIds(): array
    {
        return $this->categoryIds;
    }
}
