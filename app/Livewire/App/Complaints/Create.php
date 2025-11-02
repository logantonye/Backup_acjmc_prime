<?php

namespace App\Livewire\App\Complaints;

use App\Concerns\ValidatesDateInputs;
use App\Concerns\WithTempUploadedFiles;
use App\Models\ComplaintStatus;
use App\Models\Suspect;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use ValidatesDateInputs;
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

    protected array $dateInputFields = [
        'date_of_complaint',
        'date_of_incident',
        'date_charged_to_court',
    ];

    public function mount()
    {
        $this->authorize('file complaints');
    }

    #[On('offence_created')]
    public function addOffence($offence)
    {
        $this->offences[] = $offence['id'];
    }

    #[On('suspects-updated')]
    public function handleSuspectsUpdated($suspects)
    {
        // Update suspects array with the data from SuspectLinker
        $this->suspects = [];
        foreach ($suspects as $suspect) {
            $this->suspects[$suspect['id']] = $suspect;
        }
    }

    #[On('suspect-created-broadcast')]
    public function handleNewSuspectCreated($suspectData)
    {
        // Add newly created suspect automatically
        $this->suspects[$suspectData['id']] = $suspectData;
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

    #[On('new_officer_added')]
    public function addOfficer($officer)
    {
        $this->officers[] = $officer['id'];
    }

    #[On('victim_updated')]
    public function victimUpdated($victim)
    {
        $this->victims[$victim['id']] = $victim;
    }

    #[On('witness_updated')]
    public function witnessUpdated($witness)
    {
        $this->witnesses[$witness['id']] = $witness;
    }

    public function removeVictim(int $id)
    {
        $this->victims = collect($this->victims)->forget($id)->toArray();
    }

    public function removeWitness(int $id)
    {
        $this->witnesses = collect($this->witnesses)->forget($id)->toArray();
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
            'court_location' => $this->court_location,
            'court_number' => $this->court_number,
            'officers' => $this->officers,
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
            'date_of_complaint' => ['nullable'],
            'date_of_incident' => ['nullable'],
            'location' => ['nullable'],
            'summary' => ['nullable'],
            'case_status' => ['required', 'exists:' . ComplaintStatus::class . ',id'],
            'department_assigned' => ['nullable', 'string'],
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
