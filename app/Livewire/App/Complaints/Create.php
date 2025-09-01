<?php

namespace App\Livewire\App\Complaints;

use App\Models\ComplaintStatus;
use Illuminate\Validation\Rules\File;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public string $crime_registration_number = '';

    public string $title = '';

    public $offences;

    public string $date_of_complaint = '';

    public string $location = '';

    public string $date_of_incident = '';

    public string $summary = '';

    public string $assigned_to = '';

    public string $date_charged_to_court = '';

    public string $charge_number = '';

    public string $court_name = '';

    public string $court_number = '';

    public string $court_location = '';

    public string $case_status = '';

    public string $department_assigned = '';

    public $victims;

    public $witnesses;

    public $suspects;

    public $files;

    #[On('new_victim_added')]
    public function addVictim($victim)
    {
        $this->victims[$victim['id']] = $victim;
    }

    #[On('new_witness_added')]
    public function addWitness($witness)
    {
        $this->witnesses[$witness['id']] = $witness;
    }

    #[On(['new_suspect_added', 'suspect_selected'])]
    public function addSuspect($suspect)
    {
        $this->suspects[$suspect['id']] = $suspect;
    }

    public function removeVictim(int $id)
    {
        $this->victims = collect($this->victims)->forget($id)->toArray();
    }

    public function removeWitness(int $id)
    {
        $this->witnesses = collect($this->witnesses)->forget($id)->toArray();
    }

    public function removeSuspect(int $id)
    {
        $this->suspects = collect($this->suspects)->forget($id)->toArray();
    }

    public function submit()
    {
        $this->validate();
    }

    #[Computed()]
    public function complaint_statuses()
    {
        return ComplaintStatus::all(['id', 'name', 'description']);
    }

    public function render()
    {
        return view('livewire.app.complaints.create');
    }

    protected function rules()
    {
        return [
            'crime_registration_number' => ['required'],
            'title' => ['required'],
            'offences' => ['required'],
            'date_of_complaint' => ['nullable'],
            'date_of_incident' => ['required'],
            'location' => ['required'],
            'summary' => ['required'],
            'case_status' => ['required', 'exists:' . ComplaintStatus::class . ',id'],
            'department_assigned' => ['required', 'string'],
            'offences' => ['required'],
            'files' => ['nullable', File::types([
                'application/pdf',
                'image/jpeg',
                'image/png',
                'image/jpg',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            ])]
        ];
    }
}
