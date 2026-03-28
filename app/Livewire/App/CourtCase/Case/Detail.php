<?php

namespace App\Livewire\App\Case;

use App\Concerns\AccessControl;
use App\Models\PartyCategory;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $case;

    public string $caseTitle = 'Complainant Vs. Defendants';

    protected array $categoryIds = [];

    public function mount(int $id)
    {
        $this->authorize('view cases');
        $this->case = $this->getCasesQuery()
            ->with([
                'parties.category',
                'status',
                'category',
                'quarter',
                'detentionCenter',
                'chargeNumbers',
            ])
            ->findOrFail($id);

        $this->categoryIds = PartyCategory::query()
            ->whereIn('name', ['Complainant', 'Prosecutor Agency', 'Nominal Complainant', 'Defendant/Suspect'])
            ->pluck('id', 'name')
            ->map(fn ($value) => (int) $value)
            ->toArray();

        $this->caseTitle = $this->buildCaseTitle();
    }

    public function render()
    {
        return view('livewire.app.case.detail');
    }

    protected function buildCaseTitle(): string
    {
        $complainantNames = $this->collectPartyNames($this->getCategoryIds(['Complainant']));
        $defendantNames = $this->collectPartyNames($this->getCategoryIds(['Defendant/Suspect']));

        $complainantTitle = $complainantNames->isNotEmpty() ? $complainantNames->first() : 'Complainant';
        $defendantTitle = $defendantNames->isNotEmpty() ? $defendantNames->first() : 'Defendant';

        return $complainantTitle.' Vs. '.$defendantTitle;
    }

    protected function collectPartyNames(array $categoryIds)
    {
        if (empty($categoryIds)) {
            return collect();
        }

        return $this->case->parties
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
