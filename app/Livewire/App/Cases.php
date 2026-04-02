<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\BailStatus;
use App\Models\CaseCategory;
use App\Models\Cases as CasesModel;
use App\Models\CaseStatus;
use App\Models\PartyCategory;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Cases extends Component
{
    use AccessControl, WithPagination;

    protected array $categoryIds = [];

    public string $search = '';

    #[Url]
    public string $selectedCategory = 'all';

    public string $selectedStatus = 'all';

    public string $selectedBailStatus = 'all';

    public string $selectedOwner = 'all';

    #[Url]
    public ?string $division = null;

    #[Url]
    public ?string $role = null;

    public string $sortBy = 'created_at';

    public string $sortDirection = 'desc';

    public function mount()
    {
        // Allow access if user has 'view cases' permission OR
        // if they have 'view divisions' permission and are viewing a specific division
        if ($this->division) {
            // User is viewing cases for a specific division
            // Check if they have access to view divisions
            $this->authorize('view divisions');

            // Verify the division they're trying to view is in their allowed list
            $allowedTypes = $this->getAccessControlModels('view divisions');
            abort_if(empty($allowedTypes), 403, 'You do not have access to view this division.');
        } else {
            // User is viewing all cases, require 'view cases' permission
            $this->authorize('view cases');
        }

        $this->categoryIds = PartyCategory::query()
            ->whereIn('name', ['Prosecutor', 'Complainant', 'Nominal Complainant', 'Defendant'])
            ->pluck('id', 'name')
            ->map(fn ($value) => (int) $value)
            ->toArray();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedCategory()
    {
        $this->resetPage();
    }

    public function updatedSelectedStatus()
    {
        $this->resetPage();
    }

    public function updatedSelectedBailStatus()
    {
        $this->resetPage();
    }

    public function updatedSelectedOwner()
    {
        $this->resetPage();
    }

    public function setCategory($category)
    {
        $this->selectedCategory = $category;
        $this->resetPage();
    }

    public function setStatus($status)
    {
        $this->selectedStatus = $status;
        $this->resetPage();
    }

    public function setBailStatus($bailStatus)
    {
        $this->selectedBailStatus = $bailStatus;
        $this->resetPage();
    }

    public function setOwner($owner)
    {
        $this->selectedOwner = $owner;
        $this->resetPage();
    }

    public function sortBy($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->selectedCategory = 'all';
        $this->selectedStatus = 'all';
        $this->selectedBailStatus = 'all';
        $this->selectedOwner = 'all';
        $this->sortBy = 'created_at';
        $this->sortDirection = 'desc';
        $this->resetPage();
    }

    #[Computed]
    public function divisionName()
    {
        if (! $this->division) {
            return null;
        }
        $user = User::find($this->division);

        return $user?->profile?->fullName();
    }

    #[On('case-updated')]
    public function refreshCases(): void
    {
        // Simply refresh the component to show updated data
        $this->dispatch('$refresh');
    }

    #[Computed()]
    public function cases()
    {
        // If user has division parameter but doesn't have 'view cases' permission,
        // build query based on 'view divisions' permission instead
        if ($this->division && ! auth()->user()->can('view cases')) {
            $allowedTypes = $this->getAccessControlModels('view divisions');

            return CasesModel::query()
                ->whereIn('caseable_type', $allowedTypes)
                ->with([
                    'category',
                    'status',
                    'bailStatus',
                    'parties.category',
                    'quarter',
                ])
                ->when($this->search, function ($query) {
                    $query->where(function ($q) {
                        $q->where('magistrate_name', 'like', '%'.$this->search.'%')
                            ->orWhere('court_name', 'like', '%'.$this->search.'%')
                            ->orWhere('court_number', 'like', '%'.$this->search.'%')
                            ->orWhere('charge_number', 'like', '%'.$this->search.'%');
                    });
                })
                ->when($this->selectedCategory !== 'all', function ($query) {
                    $query->whereHas('category', function ($q) {
                        $q->where('name', $this->selectedCategory);
                    });
                })
                ->when($this->selectedStatus !== 'all', function ($query) {
                    $query->whereHas('status', function ($q) {
                        $q->where('name', $this->selectedStatus);
                    });
                })
                ->when($this->selectedBailStatus !== 'all', function ($query) {
                    $query->whereHas('bailStatus', function ($q) {
                        $q->where('name', $this->selectedBailStatus);
                    });
                })
                ->when($this->selectedOwner !== 'all', function ($query) {
                    // Parse the selectedOwner which is in format "type:id"
                    $parts = explode(':', $this->selectedOwner);
                    if (count($parts) === 2) {
                        $query->where('caseable_type', $parts[0])
                            ->where('caseable_id', $parts[1]);
                    }
                })
                ->when($this->division, function ($query) {
                    $query->whereHasMorph('caseable', '*', function ($caseableQuery) {
                        $caseableQuery->whereHas('user', function ($userQuery) {
                            $userQuery->where('id', $this->division);
                        });
                    });
                })
                ->when($this->role, function ($query) {
                    $models = static::modelsForAdminRoleFilter($this->role);
                    if (! empty($models)) {
                        $query->whereIn('caseable_type', $models);
                    }
                })
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate(15);
        }

        return $this->getCasesQuery()
            ->with([
                'category',
                'status',
                'bailStatus',
                'parties.category',
                'quarter',
            ])->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('magistrate_name', 'like', '%'.$this->search.'%')
                        ->orWhere('court_name', 'like', '%'.$this->search.'%')
                        ->orWhere('court_number', 'like', '%'.$this->search.'%')
                        ->orWhere('charge_number', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->selectedCategory !== 'all', function ($query) {
                $query->whereHas('category', function ($q) {
                    $q->where('name', $this->selectedCategory);
                });
            })
            ->when($this->selectedStatus !== 'all', function ($query) {
                $query->whereHas('status', function ($q) {
                    $q->where('name', $this->selectedStatus);
                });
            })
            ->when($this->selectedBailStatus !== 'all', function ($query) {
                $query->whereHas('bailStatus', function ($q) {
                    $q->where('name', $this->selectedBailStatus);
                });
            })
            ->when($this->selectedOwner !== 'all', function ($query) {
                // Parse the selectedOwner which is in format "type:id"
                $parts = explode(':', $this->selectedOwner);
                if (count($parts) === 2) {
                    $query->where('caseable_type', $parts[0])
                        ->where('caseable_id', $parts[1]);
                }
            })
            ->when($this->division, function ($query) {
                $query->whereHasMorph('caseable', '*', function ($caseableQuery) {
                    $caseableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            })
            ->when($this->role, function ($query) {
                $models = static::modelsForAdminRoleFilter($this->role);
                if (! empty($models)) {
                    $query->whereIn('caseable_type', $models);
                }
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(15);
    }

    #[Computed()]
    public function owners()
    {
        // If user doesn't have 'view cases' permission but has division parameter,
        // use the view divisions permission instead
        if ($this->division && ! auth()->user()->can('view cases')) {
            $allowedTypes = $this->getAccessControlModels('view divisions');

            return CasesModel::query()
                ->whereIn('caseable_type', $allowedTypes)
                ->with('caseable')
                ->get()
                ->map(function ($case) {
                    if ($case->caseable) {
                        return [
                            'value' => $case->caseable_type.':'.$case->caseable_id,
                            'label' => method_exists($case->caseable, 'fullName')
                                ? $case->caseable->fullName()
                                : ($case->caseable->name ?? 'Unknown'),
                        ];
                    }

                    return null;
                })
                ->filter()
                ->unique('value')
                ->values()
                ->toArray();
        }

        return $this->getCasesQuery()
            ->with('caseable')
            ->get()
            ->map(function ($case) {
                if ($case->caseable) {
                    return [
                        'value' => $case->caseable_type.':'.$case->caseable_id,
                        'label' => method_exists($case->caseable, 'fullName')
                            ? $case->caseable->fullName()
                            : ($case->caseable->name ?? 'Unknown'),
                    ];
                }

                return null;
            })
            ->filter()
            ->unique('value')
            ->values()
            ->toArray();
    }

    #[Computed()]
    public function categories()
    {
        return CaseCategory::all(['id', 'name']);
    }

    #[Computed()]
    public function statuses()
    {
        return CaseStatus::all(['id', 'name']);
    }

    #[Computed()]
    public function bailStatuses()
    {
        return BailStatus::all(['id', 'name']);
    }

    public function render()
    {
        return view('livewire.app.cases');
    }

    public function buildCaseTitle($case): string
    {
        $complainantNames = $this->collectPartyNames($case, $this->getCategoryIds(['Complainant']));
        $defendantNames = $this->collectPartyNames($case, $this->getCategoryIds(['Defendant']));

        $complainantTitle = $complainantNames->isNotEmpty() ? $complainantNames->first() : 'Complainant';
        $defendantTitle = $defendantNames->isNotEmpty() ? $defendantNames->first() : 'Defendant';

        return $complainantTitle.' Vs. '.$defendantTitle;
    }

    protected function collectPartyNames($case, array $categoryIds)
    {
        if (empty($categoryIds)) {
            return collect();
        }

        return $case->parties
            ->filter(function ($party) use ($categoryIds) {
                if (! isset($party->party_category_id)) {
                    return false;
                }

                return in_array((int) $party->party_category_id, $categoryIds, true);
            })
            ->map(fn ($party) => $this->formatPartyName($party))
            ->filter()
            ->unique()
            ->values();
    }

    protected function formatPartyName($party): ?string
    {
        $name = trim($party->fullName());

        if ($name !== '') {
            return $name;
        }

        if (! empty($party->prosecutor)) {
            return $party->prosecutor;
        }

        if (! empty($party->division)) {
            return $party->division;
        }

        return null;
    }

    protected function getCategoryIds(array $names): array
    {
        return collect($names)
            ->map(fn ($name) => $this->categoryIds[$name] ?? null)
            ->filter()
            ->values()
            ->all();
    }
}
