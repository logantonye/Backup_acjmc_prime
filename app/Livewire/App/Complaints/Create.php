<?php

namespace App\Livewire\App\Complaints;

use App\Models\Suspect;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;
use App\Models\ComplaintStatus;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\File;
use App\Concerns\WithTempUploadedFiles;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class Create extends Component
{
    use WithFileUploads, WithTempUploadedFiles;

    public array $suspects = [];

    public string $crime_registration_number = '';

    public string $title = '';

    public $offences;

    public string $date_of_complaint = '';

    public string $location = '';

    public string $date_of_incident = '';

    public string $summary = '';

    public $officers;

    public ?string $date_charged_to_court = null;

    public string $charge_number = '';

    public string $court_name = '';

    public string $court_number = '';

    public string $court_location = '';

    public string $case_status = '';

    public string $department_assigned = '';

    public $victims;

    public $witnesses;

    public $files;

    public function mount()
    {
        $this->authorize('file complaints');
    }

    #[On('suspects-selected')]
    public function handleSelectedSuspects($suspects)
    {
        Suspect::query()
            ->findMany($suspects)
            ->each(function ($suspect) {
                $this->suspects[$suspect->id] = $suspect->toArray();
            });

        $this->dispatch('suspects-updated', $this->suspects);
    }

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

    #[On(['new_suspect_added'])]
    public function addSuspect($suspect)
    {
        $this->suspects[$suspect['id']] = $suspect;
        $this->dispatch('suspects_updated', $this->suspects);
    }

    #[On('suspect-removed')]
    public function handleSuspectRemoved($key)
    {
        $this->suspects = collect($this->suspects)->forget($key)->toArray();
        $this->dispatch('suspects-updated', $this->suspects);
    }

    #[On('new_officer_added')]
    public function addOfficer($officer)
    {
        $this->officers[] = $officer['id'];
    }

    public function removeVictim(int $id)
    {
        $this->victims = collect($this->victims)->forget($id)->toArray();
    }

    public function removeWitness(int $id)
    {
        $this->witnesses = collect($this->witnesses)->forget($id)->toArray();
    }

    public function removeFile(int $key)
    {
        $this->files = collect($this->files)->forget($key)->toArray();
    }

    public function submit()
    {
        $this->validate();
        $complaint = Auth::user()->profile->complaints()->create([
            'creator_id' => Auth::user()->profile->id,
            'creator_type' => Auth::user()->profileable_type,
            'complaint_status_id' => $this->case_status,
            'crime_number' => $this->crime_registration_number,
            'title' => $this->title,
            'location' => $this->location,
            'incident_at' => $this->date_of_incident,
            'complaint_at' => $this->date_of_complaint,
            'description' => $this->summary,
            'department' => $this->department_assigned,
            'court_at' => $this->date_charged_to_court,
            'charge_number' => $this->charge_number,
            'court_name' => $this->court_name,
            'court_location' => $this->court_number,
        ]);
        $complaint->offences()->attach($this->offences);
        if (isset($this->victims) && count($this->victims) > 0) {
            $complaint->victims()->attach(collect($this->victims)->pluck('id'));
        }
        if (isset($this->witnesses) && count($this->witnesses)) {
            $complaint->witnesses()->attach(collect($this->witnesses)->pluck('id'));
        }
        if (isset($this->suspects) && count($this->suspects) > 0) {
            $complaint->suspects()->attach(collect($this->suspects)->pluck('id'));
        }
        if ($this->officers) {
            $officers = collect($this->officers)->map(function (string $officer) {
                return Auth::user()->profile->officers()->create([
                    'name' => $officer,
                ]);
            });
            $complaint->officers()->attach($officers->pluck('id')->toArray());
        }
        if ($this->files) {
            $complaint->files()->createMany(collect($this->files)->map(fn($file) => [
                'path' => $this->temporaryUploadedFile($file, true),
            ])->toArray());
        }
        $this->reset();
        $this->redirect(route('complaints.detail', ['id' => $complaint->id]), navigate: true);
        sweetalert()->success('Complaint Created Successfully');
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
            'date_of_complaint' => ['required'],
            'date_of_incident' => ['required'],
            'location' => ['required'],
            'summary' => ['required'],
            'case_status' => ['required', 'exists:' . ComplaintStatus::class . ',id'],
            'department_assigned' => ['required', 'string'],
            'offences' => ['required'],
            // 'files.*' => ['nullable', File::types([
            //     // 'application/pdf',
            //     'image/jpeg',
            //     'image/png',
            //     'image/jpg',
            // ])],
        ];
    }
}
