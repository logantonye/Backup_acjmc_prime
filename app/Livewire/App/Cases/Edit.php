<?php

namespace App\Livewire\App\Cases;

use App\Concerns\AccessControl;
use App\Models\Cases;
use App\Models\CaseStatus;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use WireUi\Traits\WireUiActions;

class Edit extends Component
{
    use AccessControl, WireUiActions;

    public ?Cases $case = null;

    public bool $showModal = false;

    // Editable case fields
    public ?string $court_name = null;

    public ?string $court_number = null;

    public ?string $arraigned_at = null;

    public ?string $next_adjourned_at = null;

    public ?string $disposed_at = null;

    public ?string $case_status_id = null;

    protected function rules(): array
    {
        return [
            'court_name' => 'nullable|string|max:255',
            'court_number' => 'nullable|string|max:100',
            'arraigned_at' => 'nullable|date|before_or_equal:today',
            'next_adjourned_at' => 'nullable|date|after_or_equal:arraigned_at',
            'disposed_at' => 'nullable|date|after_or_equal:arraigned_at|before_or_equal:today',
            'case_status_id' => 'nullable|exists:case_statuses,id',
        ];
    }

    public function mount()
    {
        $this->authorize('create case');
    }

    #[On('show-edit-case')]
    public function editCase(int $caseId): void
    {
        try {
            $this->case = Cases::with('status')->findOrFail($caseId);

            // Load case data
            $this->court_name = $this->case->court_name;
            $this->court_number = $this->case->court_number;
            $this->arraigned_at = $this->case->arraigned_at?->format('Y-m-d');
            $this->next_adjourned_at = $this->case->next_adjourned_at?->format('Y-m-d');
            $this->disposed_at = $this->case->disposed_at?->format('Y-m-d');
            $this->case_status_id = $this->case->case_status_id ? (string) $this->case->case_status_id : null;

            $this->showModal = true;
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to load case: ' . $e->getMessage());
        }
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->reset([
            'case',
            'court_name',
            'court_number',
            'arraigned_at',
            'next_adjourned_at',
            'disposed_at',
            'case_status_id',
        ]);
        $this->resetValidation();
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

            if (! empty($caseData)) {
                $this->case->update($caseData);
                $this->notification()->success('Success', 'Case updated successfully');
                $this->dispatch('case-updated');
            } else {
                $this->notification()->info('Info', 'No changes detected');
            }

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

    public function render()
    {
        return view('livewire.app.cases.edit');
    }
}
