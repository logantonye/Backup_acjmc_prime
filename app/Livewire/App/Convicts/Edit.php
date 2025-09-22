<?php

namespace App\Livewire\App\Convicts;

use App\Concerns\AccessControl;
use App\ConvictCategory;
use App\Models\Convict;
use Livewire\Attributes\On;
use Livewire\Component;
use WireUi\Traits\WireUiActions;

class Edit extends Component
{
    use AccessControl, WireUiActions;

    public ?Convict $convict = null;

    // Editable convict fields
    public ?string $mname = null;

    public ?string $phone_number = null;

    public ?string $occupation = null;

    public ?string $dob = null;

    // Sex Offender specific fields
    public ?string $court_number = null;

    public ?string $court_name = null;

    public ?string $magistrate_judge = null;

    public ?string $convicted_at = null;

    protected function rules(): array
    {
        $rules = [
            'mname' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'occupation' => 'nullable|string|max:255',
            'dob' => 'nullable|date|before:today',
        ];

        // Add sex offender specific validation if category is Sex Offender
        if ($this->convict && $this->convict->category_id === ConvictCategory::SEX_OFFENDER->value) {
            $rules['court_number'] = 'nullable|string|max:255';
            $rules['court_name'] = 'nullable|string|max:255';
            $rules['magistrate_judge'] = 'nullable|string|max:255';
            $rules['convicted_at'] = 'nullable|date';
        }

        return $rules;
    }

    public function mount()
    {
        $this->authorize('create convict');
    }

    #[On('show-edit-convict')]
    public function editConvict(int $convictId): void
    {
        try {
            $this->convict = Convict::with('category')->findOrFail($convictId);

            // Load convict data (excluding fname and lname)
            $this->mname = $this->convict->mname;
            $this->phone_number = $this->convict->phone_number;
            $this->occupation = $this->convict->occupation;
            $this->dob = $this->convict->dob?->format('Y-m-d');

            // Load sex offender specific fields if applicable
            if ($this->convict->category_id === ConvictCategory::SEX_OFFENDER->value) {
                $this->court_number = $this->convict->court_number;
                $this->court_name = $this->convict->court_name;
                $this->magistrate_judge = $this->convict->magistrate_judge;
                $this->convicted_at = $this->convict->convicted_at?->format('Y-m-d');
            }
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to load convict: ' . $e->getMessage());
        }
    }

    public function closeModal(): void
    {
        $this->reset();
        $this->resetValidation();
    }

    public function updateConvict(): void
    {
        $this->validate();

        if (! $this->convict) {
            $this->notification()->error('Error', 'Convict not found');

            return;
        }

        try {
            // Update convict fields (excluding fname and lname)
            $convictData = [];

            if ($this->mname !== null && $this->mname !== $this->convict->mname) {
                $convictData['mname'] = $this->mname;
            }

            if ($this->phone_number !== null && $this->phone_number !== $this->convict->phone_number) {
                $convictData['phone_number'] = $this->phone_number;
            }

            if ($this->occupation !== null && $this->occupation !== $this->convict->occupation) {
                $convictData['occupation'] = $this->occupation;
            }

            if ($this->dob !== null && $this->dob !== $this->convict->dob?->format('Y-m-d')) {
                $convictData['dob'] = $this->dob;
            }

            // Update sex offender specific fields if applicable
            if ($this->convict->category_id === ConvictCategory::SEX_OFFENDER->value) {
                if ($this->court_number !== null && $this->court_number !== $this->convict->court_number) {
                    $convictData['court_number'] = $this->court_number;
                }

                if ($this->court_name !== null && $this->court_name !== $this->convict->court_name) {
                    $convictData['court_name'] = $this->court_name;
                }

                if ($this->magistrate_judge !== null && $this->magistrate_judge !== $this->convict->magistrate_judge) {
                    $convictData['magistrate_judge'] = $this->magistrate_judge;
                }

                if ($this->convicted_at !== null && $this->convicted_at !== $this->convict->convicted_at?->format('Y-m-d')) {
                    $convictData['convicted_at'] = $this->convicted_at;
                }
            }

            if (! empty($convictData)) {
                $this->convict->update($convictData);
                $this->notification()->success('Success', 'Convict updated successfully');
                $this->dispatch('convict-updated');
            } else {
                $this->notification()->info('Info', 'No changes detected');
            }

            $this->closeModal();
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to update convict: ' . $e->getMessage());
        }
    }

    public function isSexOffender(): bool
    {
        return $this->convict && $this->convict->category_id === ConvictCategory::SEX_OFFENDER->value;
    }

    public function render()
    {
        return view('livewire.app.convicts.edit');
    }
}
