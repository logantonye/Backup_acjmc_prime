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

    // Editable court case fields
    public ?string $judicial_division = null;

    public ?string $judge_name = null;

    public ?string $court_name = null;

    public ?string $court_number = null;

    public ?string $charge_number = null;

    public ?string $sections_of_law = null;

    public ?string $filled_at = null;

    public ?string $assigned_at = null;

    public ?string $arraigned_at = null;

    public ?string $next_adjourned_at = null;

    public ?string $disposed_at = null;

    public ?string $judgement_outcome = null;

    public ?string $bail_status_id = null;

    public ?string $case_status_id = null;

    public ?string $court_case_category_id = null;

    public ?string $detention_center_id = null;

    public ?string $quarter_id = null;

    public ?array $evidence = [];

    protected function rules(): array
    {
        return [
            'judicial_division' => 'nullable|string|max:255',
            'judge_name' => 'nullable|string|max:255',
            'court_name' => 'nullable|string|max:255',
            'court_number' => 'nullable|string|max:100',
            'charge_number' => 'nullable|string|max:100',
            'sections_of_law' => 'nullable|string',
            'filled_at' => 'nullable|date|before_or_equal:today',
            'assigned_at' => 'nullable|date|before_or_equal:today',
            'arraigned_at' => 'nullable|date|before_or_equal:today',
            'next_adjourned_at' => 'nullable|date|after_or_equal:arraigned_at',
            'disposed_at' => 'nullable|date|after_or_equal:arraigned_at|before_or_equal:today',
            'judgement_outcome' => 'nullable|string|max:255',
            'bail_status_id' => 'nullable|exists:bail_statuses,id',
            'case_status_id' => 'nullable|exists:case_statuses,id',
            'court_case_category_id' => 'nullable|exists:court_case_categories,id',
            'detention_center_id' => 'nullable|exists:detention_centers,id',
            'quarter_id' => 'nullable|exists:quarters,id',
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
        // try {
        $this->case = Auth::user()->profile->courtCases()->with([
            'status',
            'bailStatus',
            'category',
            'quarter',
            'detentionCenter'
        ])
            ->findOrFail($id);

        // Load case data
        // $this->judicial_division = $this->case->judicial_division;
        // $this->judge_name = $this->case->judge_name;
        // $this->court_name = $this->case->court_name;
        // $this->court_number = $this->case->court_number;
        // $this->charge_number = $this->case->charge_number;
        // $this->sections_of_law = $this->case->sections_of_law;
        // $this->filled_at = $this->case->filled_at?->format('Y-m-d');
        // $this->assigned_at = $this->case->assigned_at?->format('Y-m-d');
        // $this->arraigned_at = $this->case->arraigned_at?->format('Y-m-d');
        // $this->next_adjourned_at = $this->case->next_adjourned_at?->format('Y-m-d');
        $this->disposed_at = $this->case->disposed_at?->format('Y-m-d');
        $this->judgement_outcome = $this->case->judgement_outcome;
        $this->bail_status_id = $this->case->bail_status_id ? (string) $this->case->bail_status_id : null;
        $this->case_status_id = $this->case->case_status_id ? (string) $this->case->case_status_id : null;
        // $this->court_case_category_id = $this->case->court_case_category_id ? (string) $this->case->court_case_category_id : null;
        $this->detention_center_id = $this->case->detention_center_id ? (string) $this->case->detention_center_id : null;
        // $this->quarter_id = $this->case->quarter_id ? (string) $this->case->quarter_id : null;
        $this->evidence = is_array($this->case->evidence) ? $this->case->evidence : json_decode($this->case->evidence);
        // } catch (\Exception $e) {
        //     $this->notification()->error('Error', 'Failed to load case: ' . $e->getMessage());
        // }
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

            if ($this->judicial_division !== null && $this->judicial_division !== $this->case->judicial_division) {
                $caseData['judicial_division'] = $this->judicial_division;
            }

            if ($this->judge_name !== null && $this->judge_name !== $this->case->judge_name) {
                $caseData['judge_name'] = $this->judge_name;
            }

            if ($this->court_name !== null && $this->court_name !== $this->case->court_name) {
                $caseData['court_name'] = $this->court_name;
            }

            if ($this->court_number !== null && $this->court_number !== $this->case->court_number) {
                $caseData['court_number'] = $this->court_number;
            }

            if ($this->charge_number !== null && $this->charge_number !== $this->case->charge_number) {
                $caseData['charge_number'] = $this->charge_number;
            }

            if ($this->sections_of_law !== null && $this->sections_of_law !== $this->case->sections_of_law) {
                $caseData['sections_of_law'] = $this->sections_of_law;
            }

            if ($this->filled_at !== null && $this->filled_at !== $this->case->filled_at?->format('Y-m-d')) {
                $caseData['filled_at'] = $this->filled_at;
            }

            if ($this->assigned_at !== null && $this->assigned_at !== $this->case->assigned_at?->format('Y-m-d')) {
                $caseData['assigned_at'] = $this->assigned_at;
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

            if ($this->judgement_outcome !== null && $this->judgement_outcome !== $this->case->judgement_outcome) {
                $caseData['judgement_outcome'] = $this->judgement_outcome;
            }

            if ($this->bail_status_id !== null && $this->bail_status_id !== (string) $this->case->bail_status_id) {
                $caseData['bail_status_id'] = $this->bail_status_id;
            }

            if ($this->case_status_id !== null && $this->case_status_id !== (string) $this->case->case_status_id) {
                $caseData['case_status_id'] = $this->case_status_id;
            }

            if ($this->court_case_category_id !== null && $this->court_case_category_id !== (string) $this->case->court_case_category_id) {
                $caseData['court_case_category_id'] = $this->court_case_category_id;
            }

            if ($this->detention_center_id !== null && $this->detention_center_id !== (string) $this->case->detention_center_id) {
                $caseData['detention_center_id'] = $this->detention_center_id;
            }

            if ($this->quarter_id !== null && $this->quarter_id !== (string) $this->case->quarter_id) {
                $caseData['quarter_id'] = $this->quarter_id;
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

    public function render()
    {
        return view('livewire.app.court-cases.edit');
    }
}
