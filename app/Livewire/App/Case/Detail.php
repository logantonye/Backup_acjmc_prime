<?php

namespace App\Livewire\App\Case;

use App\Concerns\AccessControl;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $case;

    public string $caseTitle = 'Complainant Vs. Defendants';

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

        $this->caseTitle = $this->buildCaseTitle();
    }

    public function render()
    {
        return view('livewire.app.case.detail');
    }

    protected function buildCaseTitle(): string
    {
        $complainantNames = $this->case->parties
            ->filter(function ($party) {
                $categoryName = $party->category->name ?? null;

                return in_array($categoryName, ['Prosecutor', 'Complainant'], true);
            })
            ->map(function ($party) {
                $name = trim($party->fullName());

                if ($name !== '') {
                    return $name;
                }

                return $party->prosecutor ?? $party->division ?? null;
            })
            ->filter()
            ->unique()
            ->values();

        $defendantNames = $this->case->parties
            ->filter(fn($party) => ($party->category->name ?? null) === 'Defendant')
            ->map(function ($party) {
                $name = trim($party->fullName());

                if ($name !== '') {
                    return $name;
                }

                return $party->prosecutor ?? $party->division ?? null;
            })
            ->filter()
            ->unique()
            ->values();

        $complainantTitle = $complainantNames->isNotEmpty() ? $complainantNames->implode(' & ') : 'Complainant';
        $defendantTitle = $defendantNames->isNotEmpty() ? $defendantNames->implode(' & ') : 'Defendants';

        return $complainantTitle . ' Vs. ' . $defendantTitle;
    }
}
