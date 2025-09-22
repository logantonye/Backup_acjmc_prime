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
    public array $victims = [];

    // Witnesses management
    public array $witnesses = [];

    // Editing properties for modals
    public $editingVictim = null;
    public $editingWitness = null;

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
        // try {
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
        $this->victims = $this->complaint->victims->mapWithKeys(function ($victim) {
            return [$victim->id => [
                'id' => $victim->id,
                'fname' => $victim->fname,
                'lname' => $victim->lname,
                'email' => $victim->email,
                'phone' => $victim->phone,
            ]];
        })->toArray();

        $this->witnesses = $this->complaint->witnesses->mapWithKeys(function ($witness) {
            return [$witness->id => [
                'id' => $witness->id,
                'fname' => $witness->fname,
                'lname' => $witness->lname,
                'email' => $witness->email,
                'phone' => $witness->phone,
            ]];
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
        // } catch (\Exception $e) {
        //     $this->notification()->error('Error', 'Failed to load complaint: ' . $e->getMessage());
        // }
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->reset();

        // Trigger reset event for Alpine components
        $this->dispatch('reset');
    }

    private function loadAvailableEntities(): void
    {
        $selectedSuspectIds = collect($this->selectedSuspects)->pluck('id')->toArray();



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

    #[On('new_victim_added')]
    public function addVictim($victim)
    {
        $this->victims[$victim['id']] = $victim;
    }

    public function removeVictim(int $id)
    {
        $this->victims = collect($this->victims)->forget($id)->toArray();
    }

    #[On('victim_updated')]
    public function victimUpdated($victim)
    {
        $this->victims[$victim['id']] = $victim;
        $this->editingVictim = null;
    }

    #[On('new_witness_added')]
    public function addWitness($witness)
    {
        $this->witnesses[$witness['id']] = $witness;
    }

    public function removeWitness(int $id)
    {
        $this->witnesses = collect($this->witnesses)->forget($id)->toArray();
    }

    public function editWitness(int $id)
    {
        $witness = collect($this->witnesses)->firstWhere('id', $id);
        if ($witness) {
            $this->editingWitness = (object) $witness;
            $this->dispatch('show-edit-witness');
        }
    }

    #[On('witness_updated')]
    public function witnessUpdated($witness)
    {
        $this->witnesses[$witness['id']] = $witness;
        $this->editingWitness = null;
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

        // try {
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
        $this->complaint->victims()->sync(collect($this->victims)->pluck('id')->toArray());

        // Update witnesses relationships
        $this->complaint->witnesses()->sync(collect($this->witnesses)->pluck('id')->toArray());

        // Update suspects relationships
        $selectedSuspectIds = collect($this->selectedSuspects)->pluck('id')->toArray();
        $this->complaint->suspects()->sync($selectedSuspectIds);

        $this->notification()->success('Success', 'Complaint updated successfully!');
        $this->closeModal();

        // Refresh the parent component
        $this->dispatch('complaint-updated');
        // } catch (\Exception $e) {
        //     $this->notification()->error('Error', 'Failed to update complaint: ' . $e->getMessage());
        // }
    }

    #[Computed()]
    public function statuses()
    {
        // try {
        return ComplaintStatus::all(['id', 'name', 'description']);
        // } catch (\Exception $e) {
        //     return collect([]);
        // }
    }

    public function render()
    {
        return view('livewire.app.complaints.edit');
    }
}
