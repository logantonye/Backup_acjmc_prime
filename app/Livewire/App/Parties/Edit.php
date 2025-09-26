<?php

namespace App\Livewire\App\Parties;

use App\Concerns\AccessControl;
use App\Models\Party;
use App\Models\PartyStatus;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use WireUi\Traits\WireUiActions;

class Edit extends Component
{
    use AccessControl, WireUiActions;

    public ?Party $party = null;

    // Editable party fields (excluding fname and lname)
    public ?string $mname = null;

    public ?string $phone = null;

    public ?string $email = null;

    public ?string $nationality = null;

    public ?string $state = null;

    public ?string $lga = null;

    public ?string $dob = null;

    public ?string $occupation = null;

    public ?string $gender = null;

    public ?string $religion = null;

    public ?string $tribe = null;

    public ?string $status_id = null;

    protected function rules(): array
    {
        return [
            'mname' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'nationality' => 'nullable|string|max:255',
            'state' => [Rule::requiredIf(fn () => $this->nationality === 'Nigerian')],
            'lga' => [Rule::requiredIf(fn () => $this->nationality === 'Nigerian')],
            'dob' => 'nullable|date|before:today',
            'occupation' => 'nullable|string|max:255',
            'gender' => 'nullable|in:Male,Female,Other',
            'religion' => 'nullable|string|max:255',
            'tribe' => 'nullable|string|max:255',
            'status_id' => 'nullable|exists:party_statuses,id',
        ];
    }

    public function mount()
    {
        $this->authorize('create party');
    }

    #[On('show-edit-party')]
    public function editParty(int $partyId): void
    {
        try {
            $this->party = Party::with('status')->findOrFail($partyId);

            // Load party data (excluding fname and lname)
            $this->mname = $this->party->mname;
            $this->phone = $this->party->phone;
            $this->email = $this->party->email;
            $this->nationality = $this->party->nationality;
            $this->state = $this->party->state;
            $this->lga = $this->party->lga;
            $this->dob = $this->party->dob?->format('Y-m-d');
            $this->occupation = $this->party->occupation;
            $this->gender = $this->party->gender;
            $this->religion = $this->party->religion;
            $this->tribe = $this->party->tribe;
            $this->status_id = $this->party->status_id ? (string) $this->party->status_id : null;
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to load party: '.$e->getMessage());
        }
    }

    public function closeModal(): void
    {
        $this->reset();
        $this->resetValidation();
    }

    public function updateParty(): void
    {
        $this->validate();

        if (! $this->party) {
            $this->notification()->error('Error', 'Party not found');

            return;
        }

        try {
            // Update party fields (excluding fname and lname)
            $partyData = [];

            if ($this->mname !== null && $this->mname !== $this->party->mname) {
                $partyData['mname'] = $this->mname;
            }

            if ($this->phone !== null && $this->phone !== $this->party->phone) {
                $partyData['phone'] = $this->phone;
            }

            if ($this->email !== null && $this->email !== $this->party->email) {
                $partyData['email'] = $this->email;
            }

            if ($this->nationality !== null && $this->nationality !== $this->party->nationality) {
                $partyData['nationality'] = $this->nationality;
            }

            if ($this->state !== null && $this->state !== $this->party->state) {
                $partyData['state'] = $this->state;
            }

            if ($this->lga !== null && $this->lga !== $this->party->lga) {
                $partyData['lga'] = $this->lga;
            }

            if ($this->dob !== null && $this->dob !== $this->party->dob?->format('Y-m-d')) {
                $partyData['dob'] = $this->dob;
            }

            if ($this->occupation !== null && $this->occupation !== $this->party->occupation) {
                $partyData['occupation'] = $this->occupation;
            }

            if ($this->gender !== null && $this->gender !== $this->party->gender) {
                $partyData['gender'] = $this->gender;
            }

            if ($this->religion !== null && $this->religion !== $this->party->religion) {
                $partyData['religion'] = $this->religion;
            }

            if ($this->tribe !== null && $this->tribe !== $this->party->tribe) {
                $partyData['tribe'] = $this->tribe;
            }

            if ($this->status_id !== null && $this->status_id !== (string) $this->party->status_id) {
                $partyData['status_id'] = $this->status_id;
            }

            if (! empty($partyData)) {
                $this->party->update($partyData);
                $this->notification()->success('Success', 'Party updated successfully');
                $this->dispatch('party-updated');
            } else {
                $this->notification()->info('Info', 'No changes detected');
            }

            $this->closeModal();
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to update party: '.$e->getMessage());
        }
    }

    public function updatedNationality(): void
    {
        // Reset state and lga when nationality changes to non-Nigerian
        if ($this->nationality !== 'Nigerian') {
            $this->state = '';
            $this->lga = '';
        }
    }

    #[Computed()]
    public function statuses()
    {
        try {
            return PartyStatus::orderBy('name')->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    public function render()
    {
        return view('livewire.app.parties.edit');
    }
}
