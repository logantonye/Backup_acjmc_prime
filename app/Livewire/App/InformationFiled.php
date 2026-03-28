<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\PartyCategory;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class InformationFiled extends Component
{
    use AccessControl, WithPagination;

    protected array $categoryIds = [];

    #[Url]
    public $search = '';

    #[Url]
    public ?string $division = null;

    public ?string $startDate = null;

    public ?string $endDate = null;

<<<<<<< HEAD
    #[Computed]
    public function divisionName()
    {
        if (! $this->division) {
            return null;
        }
        $user = \App\Models\User::find($this->division);

        return $user?->profile?->fullName();
    }

=======
>>>>>>> main
    public function mount(): void
    {
        abort_unless(Auth::user()->can('receive case file') || Auth::user()->can('view case file'), 403);

        $this->categoryIds = [
            'complainant' => PartyCategory::where('name', 'Complainant')->value('id'),
            'nominalComplainant' => PartyCategory::where('name', 'Nominal Complainant')->value('id'),
            'defendant' => PartyCategory::where('name', 'Defendant')->value('id'),
        ];
    }

    public function updatedSearch()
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

    #[Computed()]
    public function information()
    {
<<<<<<< HEAD
        // If filtering by division, get information filed from that division
        if ($this->division) {
            $divisionUser = \App\Models\User::find($this->division);
            if ($divisionUser && $divisionUser->profile) {
                $query = $divisionUser->profile->informationFiles()->with(['parties.category']);
            } else {
                $query = $this->getInformationFiledQuery()->with(['parties.category']);
            }
        } else {
            if (Auth::user()->can('receive case file')) {
                $query = Auth::user()->profile->informationFiles()->with(['parties.category']);
            } else {
                $query = $this->getInformationFiledQuery()->with(['parties.category']);
            }
=======
        if (Auth::user()->can('receive case file')) {
            $query = Auth::user()->profile->informationFiles()->with(['parties.category']);
        } else {
            $query = $this->getInformationFiledQuery()->with(['parties.category']);
        }

        // Division filter
        if ($this->division) {
            $query->whereHasMorph('fileable', '*', function ($fileableQuery) {
                $fileableQuery->whereHas('user', function ($userQuery) {
                    $userQuery->where('id', $this->division);
                });
            });
>>>>>>> main
        }

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        if ($this->search) {
            $query->where(function ($query) {
                $query->where('remand_application_number', 'like', "%{$this->search}%")
                    ->orWhere('ccr_number', 'like', "%{$this->search}%")
                    ->orWhere('court_number', 'like', "%{$this->search}%")
                    ->orWhere('court_name', 'like', "%{$this->search}%")
                    ->orWhereHas('parties', function ($query) {
                        $query->where('fname', 'like', "%{$this->search}%")
                            ->orWhere('lname', 'like', "%{$this->search}%");
                    });
            });
        }

        return $query->latest()->paginate(5);
    }

    public function render()
    {
        return view('livewire.app.information-filed');
    }

    protected function buildCaseTitle(object $case): string
    {
        $complainantNames = $this->collectPartyNames($case->parties, $this->categoryIds['complainant']);
        $nominalComplainantNames = $this->collectPartyNames($case->parties, $this->categoryIds['nominalComplainant']);
        $defendantNames = $this->collectPartyNames($case->parties, $this->categoryIds['defendant']);

        $complainants = ! empty($complainantNames)
            ? implode(', ', array_map(fn ($name) => $this->formatPartyName($name), $complainantNames))
            : (! empty($nominalComplainantNames)
                ? implode(', ', array_map(fn ($name) => $this->formatPartyName($name), $nominalComplainantNames))
                : 'N/A');

        $defendants = ! empty($defendantNames)
            ? implode(', ', array_map(fn ($name) => $this->formatPartyName($name), $defendantNames))
            : 'N/A';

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
