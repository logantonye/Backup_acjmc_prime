<?php

namespace App\Livewire\App\Cases;

use App\Concerns\AccessControl;
use App\Models\BailStatus;
use App\Models\Cases;
use App\Models\CaseStatus;
use App\Models\DetentionCenter;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use WireUi\Traits\WireUiActions;

class Edit extends Component
{
    use AccessControl, WireUiActions;

    public ?Cases $case = null;

    // Editable case fields
    public ?string $court_name = null;

    public ?string $court_number = null;

    public ?string $arraigned_at = null;

    public ?string $next_adjourned_at = null;

    public ?string $disposed_at = null;

    public ?string $case_status_id = null;

    public ?array $evidence = [];

    public ?string $judgement_outcome = null;

    public $bail_status = null;

    public $place_of_detention = null;

    public $charge_number = null;

    public $parties = [];

    #[On('parties-updated')]
    public function handlePartiesUpdated($parties)
    {
        // Update parties array with the data from party Linker
        $this->parties = [];
        foreach ($parties as $party) {
            $this->parties[$party['id']] = $party;
        }
    }

    #[On('party-created-broadcast')]
    public function addParty($party)
    {
        // Avoid duplicates
        if (! isset($this->parties[$party['id']])) {
            $this->parties[$party['id']] = $party;
            $this->dispatch('parties-updated', $this->parties);
        }
    }

    protected function rules(): array
    {
        return [
            'court_name' => 'nullable|string|max:255',
            'court_number' => 'nullable|string|max:100',
            'arraigned_at' => 'nullable|date|before_or_equal:today',
            'next_adjourned_at' => 'nullable|date|after_or_equal:arraigned_at',
            'disposed_at' => 'nullable|date|after_or_equal:arraigned_at|before_or_equal:today',
            'case_status_id' => 'nullable|exists:case_statuses,id',
            'evidence' => 'array',
            'evidence.*' => 'string|max:1000',
            'judgement_outcome' => 'nullable|string|max:255',
        ];
    }

    public function mount()
    {
        $this->authorize('create case');
    }

    #[Computed()]
    public function bailStatuses()
    {
        return BailStatus::all(['id', 'name']);
    }

    #[Computed()]
    public function detentionCenters()
    {
        return DetentionCenter::all(['id', 'name']);
    }

    #[On('show-edit-case')]
    public function editCase(int $caseId): void
    {
        try {
            $this->case = Cases::with([
                'status',
                'parties',
                'detentionCenter',
                'bailStatus',
            ])->findOrFail($caseId);

            // Load case data
            $this->court_name = $this->case->court_name;
            $this->court_number = $this->case->court_number;
            $this->arraigned_at = $this->case->arraigned_at?->format('Y-m-d');
            $this->next_adjourned_at = $this->case->next_adjourned_at?->format('Y-m-d');
            $this->disposed_at = $this->case->disposed_at?->format('Y-m-d');
            $this->case_status_id = $this->case->case_status_id ? (string) $this->case->case_status_id : null;
            $this->bail_status = $this->case->bail_status_id;
            $this->place_of_detention = $this->case->detention_center_id;

            // Handle evidence - ensure it's always an array
            $evidenceData = $this->case->evidence;
            if (is_string($evidenceData)) {
                $this->evidence = json_decode($evidenceData, true) ?: [];
            } elseif (is_array($evidenceData)) {
                $this->evidence = $evidenceData;
            } else {
                $this->evidence = [];
            }

            $this->parties = $this->case->parties->mapWithKeys(fn($party) => [$party->id => $party->toArray()]);
            $this->dispatch('parties-list', $this->parties);

            $this->judgement_outcome = $this->case->judgement_outcome;
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to load case: ' . $e->getMessage());
        }
    }

    public function closeModal(): void
    {
        $this->reset();
        $this->resetValidation();
    }

    public function addEvidence(): void
    {
        $this->evidence[] = '';
    }

    public function removeEvidence(int $index): void
    {
        unset($this->evidence[$index]);
        $this->evidence = array_values($this->evidence); // Re-index array
    }

    public function updateCase(): void
    {
        $this->validate();

        if (! $this->case) {
            $this->notification()->error('Error', 'Case not found');

            return;
        }

        try {
            // Update case fields
            $caseData = [];

            if ($this->court_name !== null && $this->court_name !== $this->case->court_name) {
                $caseData['court_name'] = $this->court_name;
            }

            if ($this->court_number !== null && $this->court_number !== $this->case->court_number) {
                $caseData['court_number'] = $this->court_number;
            }

            if ($this->arraigned_at !== null && $this->arraigned_at !== $this->case->arraigned_at?->format('Y-m-d')) {
                $caseData['arraigned_at'] = $this->arraigned_at;
            }

            if ($this->next_adjourned_at !== null && $this->next_adjourned_at !== $this->case->next_adjourned_at?->format('Y-m-d')) {
                $caseData['next_adjourned_at'] = $this->next_adjourned_at;
            }

            if ($this->disposed_at !== null && $this->disposed_at !== $this->case->disposed_at?->format('Y-m-d')) {
                $caseData['disposed_at'] = $this->disposed_at;
            }

            if ($this->case_status_id !== null && $this->case_status_id !== (string) $this->case->case_status_id) {
                $caseData['case_status_id'] = $this->case_status_id;
            }

            if ($this->judgement_outcome !== null && $this->judgement_outcome !== $this->case->judgement_outcome) {
                $caseData['judgement_outcome'] = $this->judgement_outcome;
            }

            if ($this->bail_status !== null && $this->bail_status !== $this->case->bail_status_id) {
                $caseData['bail_status_id'] = $this->bail_status;
            }

            if ($this->place_of_detention !== null && $this->place_of_detention !== $this->case->detention_center_id) {
                $caseData['detention_center_id'] = $this->place_of_detention;
            }

            if (!is_null($this->charge_number)) {
                $this->case->chargeNumbers()->create([
                    'name' => $this->charge_number,
                ]);
            }


            // Handle evidence array comparison
            $currentEvidence = is_array($this->case->evidence) ? $this->case->evidence : [];
            $filteredEvidence = array_filter($this->evidence, fn($item) => ! empty(trim($item)));

            if ($filteredEvidence !== $currentEvidence) {
                $caseData['evidence'] = $filteredEvidence;
            }

            $this->case->parties()->sync(collect($this->parties)->pluck('id'));

            // if (! empty($caseData)) {
            $this->case->update($caseData);
            $this->notification()->success('Success', 'Case updated successfully');
            $this->dispatch('case-updated');
            $this->dispatch('parties->updated', []);
            // } else {
            //     $this->notification()->info('Info', 'No changes detected');
            // }

            $this->closeModal();
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to update case: ' . $e->getMessage());
        }
    }

    #[Computed()]
    public function statuses()
    {
        try {
            return CaseStatus::orderBy('name')->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    #[Computed()]
    public function judgementOptions()
    {
        return [
            'Discharged & Acquitted',
            'Cautioned & Discharged',
            'Non-Custodial Orders',
            'Convicted',
            'Struck Out',
            'Dismissed',
        ];
    }

    #[Computed]
    public function selectedStatusName()
    {
        if (! $this->case_status_id) {
            return null;
        }
        $status = $this->statuses->firstWhere('id', $this->case_status_id);

        return $status ? $status->name : null;
    }

    #[Computed]
    public function needsEvidence()
    {
        $statusName = $this->selectedStatusName;

        return in_array($statusName, ['Hearing', 'Defence']);
    }

    #[Computed]
    public function needsJudgement()
    {
        $statusName = $this->selectedStatusName;

        return $statusName === 'Judgement/Sentence';
    }

    #[Computed]
    public function evidencePrefix()
    {
        $statusName = $this->selectedStatusName;
        if ($statusName === 'Hearing') {
            return 'PW'; // Prosecution Witness
        } elseif ($statusName === 'Defence') {
            return 'DW'; // Defence Witness
        }

        return 'Evidence';
    }

    public function render()
    {
        return view('livewire.app.cases.edit');
    }
}
