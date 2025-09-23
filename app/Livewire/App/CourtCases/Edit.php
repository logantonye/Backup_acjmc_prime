<?php

namespace App\Livewire\App\CourtCases;

use App\Concerns\AccessControl;
use App\Models\BailStatus;
use App\Models\CaseStatus;
use App\Models\CourtCase;
use App\Models\CourtCaseCategory;
use App\Models\DetentionCenter;
use App\Models\Quarter;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use WireUi\Traits\WireUiActions;

class Edit extends Component
{
    use AccessControl, WireUiActions;

    public ?CourtCase $case = null;

    // Editable court case fields (only specific fields based on business rules)
    public ?string $disposed_at = null;

    public ?string $judgement_outcome = null;

    public ?string $bail_status_id = null;

    public ?string $case_status_id = null;

    public ?string $detention_center_id = null;

    public ?array $evidence = [];

    protected function rules(): array
    {
        return [
            'disposed_at' => 'nullable|date|before_or_equal:today',
            'judgement_outcome' => 'nullable|string|max:255',
            'bail_status_id' => 'nullable|exists:bail_statuses,id',
            'case_status_id' => 'nullable|exists:case_statuses,id',
            'detention_center_id' => 'nullable|exists:detention_centers,id',
            'evidence' => 'array',
            'evidence.*' => 'string|max:1000',
        ];
    }

    public function mount()
    {
        $this->authorize('view court cases');
    }

    #[On('show-edit-court-case')]
    public function editCase(int $id): void
    {
        try {
            $this->case = Auth::user()->profile->courtCases()->with([
                'status',
                'bailStatus',
                'detentionCenter',
            ])
                ->findOrFail($id);

            // Load only editable case data
            $this->disposed_at = $this->case->disposed_at?->format('Y-m-d');
            $this->judgement_outcome = $this->case->judgement_outcome;
            $this->bail_status_id = $this->case->bail_status_id ? (string) $this->case->bail_status_id : null;
            $this->case_status_id = $this->case->case_status_id ? (string) $this->case->case_status_id : null;
            $this->detention_center_id = $this->case->detention_center_id ? (string) $this->case->detention_center_id : null;

            // Handle evidence - ensure it's always an array
            $evidenceData = $this->case->evidence;
            if (is_string($evidenceData)) {
                $this->evidence = json_decode($evidenceData, true) ?: [];
            } elseif (is_array($evidenceData)) {
                $this->evidence = $evidenceData;
            } else {
                $this->evidence = [];
            }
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
            // Update only editable case fields
            $caseData = [];

            if ($this->disposed_at !== null && $this->disposed_at !== $this->case->disposed_at?->format('Y-m-d')) {
                $caseData['disposed_at'] = $this->disposed_at;
            }

            if ($this->judgement_outcome !== null && $this->judgement_outcome !== $this->case->judgement_outcome) {
                $caseData['judgement_outcome'] = $this->judgement_outcome;
            }

            if ($this->bail_status_id !== null && $this->bail_status_id !== (string) $this->case->bail_status_id) {
                $caseData['bail_status_id'] = $this->bail_status_id;
            }

            if ($this->case_status_id !== null && $this->case_status_id !== (string) $this->case->case_status_id) {
                $caseData['case_status_id'] = $this->case_status_id;
            }

            if ($this->detention_center_id !== null && $this->detention_center_id !== (string) $this->case->detention_center_id) {
                $caseData['detention_center_id'] = $this->detention_center_id;
            }

            // Handle evidence array comparison
            $currentEvidence = is_array($this->case->evidence) ? $this->case->evidence : [];
            $filteredEvidence = array_filter($this->evidence, fn($item) => ! empty(trim($item)));

            if ($filteredEvidence !== $currentEvidence) {
                $caseData['evidence'] = $filteredEvidence;
            }

            if (! empty($caseData)) {
                $this->case->update($caseData);
                $this->notification()->success('Success', 'Court case updated successfully');
                $this->dispatch('court-case-updated');
            } else {
                $this->notification()->info('Info', 'No changes detected');
            }

            $this->closeModal();
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to update court case: ' . $e->getMessage());
        }
    }

    #[Computed()]
    public function bailStatuses()
    {
        try {
            return BailStatus::orderBy('name')->get();
        } catch (\Exception $e) {
            return collect([]);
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
    public function categories()
    {
        try {
            return CourtCaseCategory::orderBy('name')->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    #[Computed()]
    public function detentionCenters()
    {
        try {
            return DetentionCenter::orderBy('name')->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    #[Computed()]
    public function quarters()
    {
        try {
            return Quarter::orderBy('name')->get();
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
        return view('livewire.app.court-cases.edit');
    }
}
