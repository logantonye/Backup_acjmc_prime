<?php

namespace App\Livewire\App\Suspects;

use App\Concerns\AccessControl;
use App\Models\Suspect;
use App\Models\SuspectStatus;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use WireUi\Traits\WireUiActions;

class Edit extends Component
{
    use AccessControl, WireUiActions;

    public ?Suspect $suspect = null;

    public bool $showModal = false;

    // Suspect fields
    public ?string $suspect_status_id = null;

    public ?string $location_of_arrest = null;

    public ?string $detained_at = null;

    public ?string $released_at = null;

    // Personal information fields
    public ?string $mname = null;

    public ?string $phone = null;

    public ?string $state = null;

    public ?string $lga = null;

    public ?string $dob = null;

    public ?string $occupation = null;

    public ?string $religion = null;

    public ?string $tribe = null;

    // Evidence fields
    public ?string $items = null;

    public ?string $exhibits = null;

    // Surety fields
    public ?string $surety_name = null;

    public ?string $surety_gender = null;

    public ?string $surety_nationality = null;

    public ?string $surety_state = null;

    public ?string $surety_lga = null;

    public ?string $surety_dob = null;

    public ?string $surety_occupation = null;

    public ?string $surety_address = null;

    public ?string $bailed_at = null;

    protected function rules(): array
    {
        return [
            'suspect_status_id' => 'nullable|exists:suspect_statuses,id',
            'location_of_arrest' => 'nullable|string|max:255',
            'detained_at' => 'nullable|date|before_or_equal:today',
            'released_at' => 'nullable|date|after_or_equal:detained_at|before_or_equal:today',

            // Personal information validation
            'mname' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'state' => 'nullable|string|max:255',
            'lga' => 'nullable|string|max:255',
            'dob' => 'nullable|date|before:today',
            'occupation' => 'nullable|string|max:255',
            'religion' => 'nullable|string|max:255',
            'tribe' => 'nullable|string|max:255',

            // Evidence validation
            'items' => 'nullable|string|max:1000',
            'exhibits' => 'nullable|string|max:1000',

            // Surety validation rules
            'surety_name' => 'nullable|string|max:255',
            'surety_gender' => 'nullable|in:Male,Female,Other',
            'surety_nationality' => 'nullable|string|max:255',
            'surety_state' => 'nullable|string|max:255',
            'surety_lga' => 'nullable|string|max:255',
            'surety_dob' => 'nullable|date|before:today',
            'surety_occupation' => 'nullable|string|max:255',
            'surety_address' => 'nullable|string|max:500',
            'bailed_at' => 'nullable|date|before_or_equal:today',
        ];
    }

    public function mount()
    {
        $this->authorize('create suspect');
    }

    #[On('edit-suspect')]
    public function handleEditSuspect($suspectId): void
    {
        $this->editSuspect((int) $suspectId);
    }

    public function editSuspect(int $suspectId): void
    {
        try {
            $this->suspect = Suspect::with('surety', 'status')->findOrFail($suspectId);

            // Load suspect data
            $this->suspect_status_id = $this->suspect->suspect_status_id ? (string) $this->suspect->suspect_status_id : null;
            $this->location_of_arrest = $this->suspect->location_of_arrest;
            $this->detained_at = $this->suspect->detained_at?->format('Y-m-d');
            $this->released_at = $this->suspect->released_at?->format('Y-m-d');

            // Load personal information
            $this->mname = $this->suspect->mname;
            $this->phone = $this->suspect->phone;
            $this->state = $this->suspect->state;
            $this->lga = $this->suspect->lga;
            $this->dob = $this->suspect->dob?->format('Y-m-d');
            $this->occupation = $this->suspect->occupation;
            $this->religion = $this->suspect->religion;
            $this->tribe = $this->suspect->tribe;

            // Load evidence fields
            $this->items = $this->suspect->items;
            $this->exhibits = $this->suspect->exhibits;

            // Load surety data if exists
            if ($this->suspect->surety) {
                $this->surety_name = $this->suspect->surety->name;
                $this->surety_gender = $this->suspect->surety->gender;
                $this->surety_nationality = $this->suspect->surety->nationality;
                $this->surety_state = $this->suspect->surety->state;
                $this->surety_lga = $this->suspect->surety->lga;
                $this->surety_dob = $this->suspect->surety->dob?->format('Y-m-d');
                $this->surety_occupation = $this->suspect->surety->occupation;
                $this->surety_address = $this->suspect->surety->address;
                $this->bailed_at = $this->suspect->surety->bailed_at?->format('Y-m-d');
            }

            $this->showModal = true;
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to load suspect: ' . $e->getMessage());
        }
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->reset([
            'suspect',
            'suspect_status_id',
            'location_of_arrest',
            'detained_at',
            'released_at',
            'mname',
            'phone',
            'state',
            'lga',
            'dob',
            'occupation',
            'religion',
            'tribe',
            'items',
            'exhibits',
            'surety_name',
            'surety_gender',
            'surety_nationality',
            'surety_state',
            'surety_lga',
            'surety_dob',
            'surety_occupation',
            'surety_address',
            'bailed_at',
        ]);
        $this->resetValidation();
    }

    public function updateSuspect(): void
    {
        $this->validate();

        if (! $this->suspect) {
            $this->notification()->error('Error', 'Suspect not found');

            return;
        }

        try {
            // Update suspect fields (only if not null and different from current values)
            $suspectData = [];

            if ($this->suspect_status_id && $this->suspect_status_id != $this->suspect->suspect_status_id) {
                $suspectData['suspect_status_id'] = $this->suspect_status_id;
            }

            if ($this->location_of_arrest && ! $this->suspect->location_of_arrest) {
                $suspectData['location_of_arrest'] = $this->location_of_arrest;
            }

            if ($this->detained_at && ! $this->suspect->detained_at) {
                $suspectData['detained_at'] = $this->detained_at;
            }

            if ($this->released_at && ! $this->suspect->released_at) {
                $suspectData['released_at'] = $this->released_at;
            }

            // Personal information fields (allow updates)
            if ($this->mname !== null && $this->mname !== $this->suspect->mname) {
                $suspectData['mname'] = $this->mname;
            }

            if ($this->phone !== null && $this->phone !== $this->suspect->phone) {
                $suspectData['phone'] = $this->phone;
            }

            if ($this->state !== null && $this->state !== $this->suspect->state) {
                $suspectData['state'] = $this->state;
            }

            if ($this->lga !== null && $this->lga !== $this->suspect->lga) {
                $suspectData['lga'] = $this->lga;
            }

            if ($this->dob !== null && $this->dob !== $this->suspect->dob?->format('Y-m-d')) {
                $suspectData['dob'] = $this->dob;
            }

            if ($this->occupation !== null && $this->occupation !== $this->suspect->occupation) {
                $suspectData['occupation'] = $this->occupation;
            }

            if ($this->religion !== null && $this->religion !== $this->suspect->religion) {
                $suspectData['religion'] = $this->religion;
            }

            if ($this->tribe !== null && $this->tribe !== $this->suspect->tribe) {
                $suspectData['tribe'] = $this->tribe;
            }

            // Evidence fields (allow updates)
            if ($this->items !== null && $this->items !== $this->suspect->items) {
                $suspectData['items'] = $this->items;
            }

            if ($this->exhibits !== null && $this->exhibits !== $this->suspect->exhibits) {
                $suspectData['exhibits'] = $this->exhibits;
            }

            if (! empty($suspectData)) {
                $this->suspect->update($suspectData);
            }

            // Handle surety information
            if (
                $this->surety_name || $this->surety_gender || $this->surety_nationality ||
                $this->surety_state || $this->surety_lga || $this->surety_dob ||
                $this->surety_occupation || $this->surety_address || $this->bailed_at
            ) {

                $suretyData = [
                    'name' => $this->surety_name,
                    'gender' => $this->surety_gender,
                    'nationality' => $this->surety_nationality,
                    'state' => $this->surety_state,
                    'lga' => $this->surety_lga,
                    'dob' => $this->surety_dob,
                    'occupation' => $this->surety_occupation,
                    'address' => $this->surety_address,
                    'bailed_at' => $this->bailed_at,
                ];

                // Remove null values
                $suretyData = array_filter($suretyData, fn($value) => $value !== null);

                if ($this->suspect->surety) {
                    $this->suspect->surety->update($suretyData);
                } else {
                    $this->suspect->surety()->create($suretyData);
                }
            }

            $this->notification()->success('Success', 'Suspect updated successfully');
            $this->dispatch('suspect-updated');
            $this->closeModal();
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to update suspect: ' . $e->getMessage());
        }
    }

    #[Computed()]
    public function statuses()
    {
        try {
            return SuspectStatus::orderBy('name')->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    public function render()
    {
        return view('livewire.app.suspects.edit');
    }
}
