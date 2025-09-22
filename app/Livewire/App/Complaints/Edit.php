<?php

namespace App\Livewire\App\Complaints;

use App\Concerns\AccessControl;
use App\Models\Complaint;
use App\Models\ComplaintStatus;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use WireUi\Traits\WireUiActions;

class Edit extends Component
{
    use AccessControl, WireUiActions;

    public bool $showModal = false;

    public ?Complaint $complaint = null;

    // Status properties
    public ?string $complaint_status_id = null;

    // Editable complaint fields
    public ?string $charge_number = null;
    public ?string $description = null;
    public ?string $department = null;
    public ?string $court_name = null;
    public $offences = [];
    public $officers = [];

    // Victims management
    public array $availableVictims = [];

    public array $selectedVictims = [];

    // Witnesses management
    public array $availableWitnesses = [];

    public array $selectedWitnesses = [];

    // Suspects management
    public array $availableSuspects = [];

    public array $selectedSuspects = [];

    public function mount()
    {
        $this->authorize('file complaints');
    }

    #[On('offence_created')]
    public function addOffence($offence)
    {
        $this->offences[] = $offence['id'];
    }

    #[On('edit-complaint')]
    public function handleEditComplaint($complaintId): void
    {
        $this->editComplaint((int) $complaintId);
    }

    public function editComplaint(int $complaintId): void
    {
        try {
            $this->complaint = Complaint::with([
                'status',
                'victims',
                'witnesses',
                'suspects',
                'offences',
            ])->findOrFail($complaintId);

            // Load current status
            $this->complaint_status_id = $this->complaint->complaint_status_id
                ? (string) $this->complaint->complaint_status_id
                : null;

            // Load current editable fields
            $this->charge_number = $this->complaint->charge_number;
            $this->description = $this->complaint->description;
            $this->department = $this->complaint->department;
            $this->court_name = $this->complaint->court_name;
            // $this->officers = json_encode($this->complaint->officers ?? []);  // Encode for multi-text-area
            $this->offences = $this->complaint->offences->pluck('id')->toArray();

            // Load current relationships
            $this->selectedVictims = $this->complaint->victims->map(function ($victim) {
                return [
                    'id' => $victim->id,
                    'name' => $victim->fullName(),
                    'email' => $victim->email,
                    'phone' => $victim->phone,
                ];
            })->toArray();

            $this->selectedWitnesses = $this->complaint->witnesses->map(function ($witness) {
                return [
                    'id' => $witness->id,
                    'name' => $witness->fullName(),
                    'email' => $witness->email,
                    'phone' => $witness->phone,
                ];
            })->toArray();

            $this->selectedSuspects = $this->complaint->suspects->map(function ($suspect) {
                return [
                    'id' => $suspect->id,
                    'name' => $suspect->fullName(),
                    'status' => $suspect->status?->name,
                    'nationality' => $suspect->nationality,
                ];
            })->toArray();

            // Load available entities (excluding already selected ones)
            $this->loadAvailableEntities();

            $this->showModal = true;
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to load complaint: ' . $e->getMessage());
        }
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->reset([
            'complaint',
            'complaint_status_id',
            'charge_number',
            'description',
            'department',
            'court_name',
            'offences',
            'officers',
            'selectedVictims',
            'selectedWitnesses',
            'selectedSuspects',
            'availableVictims',
            'availableWitnesses',
            'availableSuspects',
        ]);

        // Trigger reset event for Alpine components
        $this->dispatch('reset');
    }

    private function loadAvailableEntities(): void
    {
        $selectedVictimIds = collect($this->selectedVictims)->pluck('id')->toArray();
        $selectedWitnessIds = collect($this->selectedWitnesses)->pluck('id')->toArray();
        $selectedSuspectIds = collect($this->selectedSuspects)->pluck('id')->toArray();

        // Load available victims (not already linked) using access control
        $this->availableVictims = $this->getVictimsQuery()
            ->whereNotIn('id', $selectedVictimIds)
            ->get()
            ->map(function ($victim) {
                return [
                    'id' => $victim->id,
                    'name' => $victim->fullName(),
                    'email' => $victim->email,
                    'phone' => $victim->phone,
                ];
            })
            ->toArray();

        // Load available witnesses (not already linked) using access control
        $this->availableWitnesses = $this->getWitnessesQuery()
            ->whereNotIn('id', $selectedWitnessIds)
            ->get()
            ->map(function ($witness) {
                return [
                    'id' => $witness->id,
                    'name' => $witness->fullName(),
                    'email' => $witness->email,
                    'phone' => $witness->phone,
                ];
            })
            ->toArray();

        // Load available suspects (not already linked) using access control
        $this->availableSuspects = $this->getSuspectsQuery()
            ->with('status')
            ->whereNotIn('id', $selectedSuspectIds)
            ->get()
            ->map(function ($suspect) {
                return [
                    'id' => $suspect->id,
                    'name' => $suspect->fullName(),
                    'status' => $suspect->status?->name,
                    'nationality' => $suspect->nationality,
                ];
            })
            ->toArray();
    }

    public function addVictim(int $victimId): void
    {
        $victim = collect($this->availableVictims)->firstWhere('id', $victimId);
        if ($victim) {
            $this->selectedVictims[] = $victim;
            $this->availableVictims = collect($this->availableVictims)
                ->reject(fn($v) => $v['id'] === $victimId)
                ->values()
                ->toArray();
        }
    }

    public function removeVictim(int $victimId): void
    {
        $victim = collect($this->selectedVictims)->firstWhere('id', $victimId);
        if ($victim) {
            $this->availableVictims[] = $victim;
            $this->selectedVictims = collect($this->selectedVictims)
                ->reject(fn($v) => $v['id'] === $victimId)
                ->values()
                ->toArray();
        }
    }

    public function addWitness(int $witnessId): void
    {
        $witness = collect($this->availableWitnesses)->firstWhere('id', $witnessId);
        if ($witness) {
            $this->selectedWitnesses[] = $witness;
            $this->availableWitnesses = collect($this->availableWitnesses)
                ->reject(fn($w) => $w['id'] === $witnessId)
                ->values()
                ->toArray();
        }
    }

    public function removeWitness(int $witnessId): void
    {
        $witness = collect($this->selectedWitnesses)->firstWhere('id', $witnessId);
        if ($witness) {
            $this->availableWitnesses[] = $witness;
            $this->selectedWitnesses = collect($this->selectedWitnesses)
                ->reject(fn($w) => $w['id'] === $witnessId)
                ->values()
                ->toArray();
        }
    }

    public function addSuspect(int $suspectId): void
    {
        $suspect = collect($this->availableSuspects)->firstWhere('id', $suspectId);
        if ($suspect) {
            $this->selectedSuspects[] = $suspect;
            $this->availableSuspects = collect($this->availableSuspects)
                ->reject(fn($s) => $s['id'] === $suspectId)
                ->values()
                ->toArray();
        }
    }

    public function removeSuspect(int $suspectId): void
    {
        $suspect = collect($this->selectedSuspects)->firstWhere('id', $suspectId);
        if ($suspect) {
            $this->availableSuspects[] = $suspect;
            $this->selectedSuspects = collect($this->selectedSuspects)
                ->reject(fn($s) => $s['id'] === $suspectId)
                ->values()
                ->toArray();
        }
    }

    public function updateComplaint(): void
    {
        $this->authorize('file complaints');

        if (! $this->complaint) {
            $this->notification()->error('Error', 'No complaint selected for update.');

            return;
        }

        try {
            // Prepare update data
            $updateData = [];

            // Update complaint status if changed
            if ($this->complaint_status_id && $this->complaint_status_id !== (string) $this->complaint->complaint_status_id) {
                $updateData['complaint_status_id'] = $this->complaint_status_id;
            }

            // Update editable fields if changed
            if ($this->charge_number !== $this->complaint->charge_number) {
                $updateData['charge_number'] = $this->charge_number;
            }

            if ($this->description !== $this->complaint->description) {
                $updateData['description'] = $this->description;
            }

            if ($this->department !== $this->complaint->department) {
                $updateData['department'] = $this->department;
            }

            if ($this->court_name !== $this->complaint->court_name) {
                $updateData['court_name'] = $this->court_name;
            }

            if (is_null($this->complaint->officers)) {
                $updateData['officers'] = $this->officers;
            } else {
                if (is_string($this->officers)) {
                    $this->officers = json_decode($this->officers, true);
                }
                $updateData['officers'] = array_merge(json_decode($this->complaint->officers, true), $this->officers);
            }

            // Update complaint if there are changes
            if (!empty($updateData)) {
                $this->complaint->update($updateData);
            }

            // Update offences relationship
            if ($this->offences !== $this->complaint->offences->pluck('id')->toArray()) {
                $this->complaint->offences()->sync($this->offences);
            }

            // Update victims relationships
            $selectedVictimIds = collect($this->selectedVictims)->pluck('id')->toArray();
            $this->complaint->victims()->sync($selectedVictimIds);

            // Update witnesses relationships
            $selectedWitnessIds = collect($this->selectedWitnesses)->pluck('id')->toArray();
            $this->complaint->witnesses()->sync($selectedWitnessIds);

            // Update suspects relationships
            $selectedSuspectIds = collect($this->selectedSuspects)->pluck('id')->toArray();
            $this->complaint->suspects()->sync($selectedSuspectIds);

            $this->notification()->success('Success', 'Complaint updated successfully!');
            $this->closeModal();

            // Refresh the parent component
            $this->dispatch('complaint-updated');
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to update complaint: ' . $e->getMessage());
        }
    }

    #[Computed()]
    public function statuses()
    {
        try {
            return ComplaintStatus::all(['id', 'name', 'description']);
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    public function render()
    {
        return view('livewire.app.complaints.edit');
    }
}
