<?php

namespace App\Livewire\App\Complaints\Create;

use App\Concerns\ValidatesDateInputs;
use App\Concerns\WithTempUploadedFiles;
use App\Models\OffenceCategory;
use App\Models\SuspectStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class Suspect extends Component
{
    use ValidatesDateInputs;
    use WithFileUploads, WithTempUploadedFiles;

    public string $first_name = '';

    public string $middle_name = '';

    public string $last_name = '';

    public $arrest_warrant = null;

    public $search_warrant = null;

    public $phone_number = '';

    public $state = '';

    public $lga = '';

    public $occupation = '';

    public $nationality = '';

    public $gender = '';

    public $date_of_birth = null;

    public $date_of_creation = null;

    public $date_of_arrest = null;

    public $location_of_arrest = '';

    public $passports;

    public $date_of_detention = null;

    public $date_of_release = null;

    public $duration_of_detention = '';

    public $religion = '';

    public $tribe = '';

    public $offence_category;

    public $items = null;

    public $exhibits = null;

    public $status;

    public $arresting_officer = '';

    public $surety_name = null;

    public $surety_gender = null;

    public $surety_nationality = null;

    public $surety_state = null;

    public $surety_lga = null;

    public $surety_date_of_birth = null;

    public $date_of_bail = null;

    public $surety_occupation = null;

    public $surety_address = null;

    public $surety_passport;

    protected array $dateInputFields = [
        'date_of_birth',
        'date_of_creation',
        'date_of_arrest',
        'date_of_detention',
        'date_of_release',
        'surety_date_of_birth',
        'date_of_bail',
    ];

    public function mount()
    {
        $this->authorize('create suspect');
    }

    public function submit()
    {
        $this->validate();

        $suspect = Auth::user()->profile->suspects()->create([
            'creator_id' => Auth::user()->profile->id,
            'creator_type' => Auth::user()->profileable_type,
            'suspect_status_id' => $this->status,
            'fname' => $this->first_name,
            'mname' => $this->middle_name,
            'lname' => $this->last_name,
            'location_of_arrest' => $this->location_of_arrest,
            'phone' => $this->phone_number,
            'state' => $this->state,
            'lga' => $this->lga,
            'gender' => $this->gender,
            'nationality' => $this->nationality,
            'dob' => $this->date_of_birth,
            'search_warrant' => $this->search_warrant,
            'arrest_warrant' => $this->arrest_warrant,
            'occupation' => $this->occupation,
            'arrested_at' => $this->date_of_arrest,
            'detained_at' => $this->date_of_detention,
            'released_at' => $this->date_of_release,
            'detention_duration' => $this->duration_of_detention,
            'religion' => $this->religion,
            'tribe' => $this->tribe,
            'items' => $this->items,
            'exhibits' => $this->exhibits,
            'arrest_officer' => $this->arresting_officer,
        ]);

        if ($this->passports) {
            $suspect->images()->createMany(collect($this->passports)->map(fn ($passport) => [
                'path' => $this->temporaryUploadedFile($passport, true),
            ])->toArray());
        }

        $suspect->offenceCategory()->attach($this->offence_category);

        if ($this->surety_name) {
            $surety = $suspect->surety()->create([
                'name' => $this->surety_name,
                'gender' => $this->surety_gender,
                'nationality' => $this->surety_nationality,
                'state' => $this->surety_state,
                'lga' => $this->surety_state,
                'dob' => $this->surety_date_of_birth,
                'occupation' => $this->surety_occupation,
                'bailed_at' => $this->date_of_bail,
                'address' => $this->surety_address,
            ]);

            if ($this->surety_passport) {
                $surety->image()->create([
                    'path' => $this->temporaryUploadedFile($this->surety_passport, true),
                ]);
            }
        }

        $this->reset();

        // Dispatch the actual suspect data globally for all components to receive
        $this->dispatch('suspect-created-broadcast', $suspect->toArray());

        flash()->success('Suspect added successfully');
    }

    public function removePassport(int $key)
    {
        $this->passports = collect($this->passports)->forget($key)->toArray();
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
    public function states()
    {
        return json_decode(file_get_contents(database_path('seeders/json/states.json')), associative: true);
    }

    #[Computed()]
    public function statuses()
    {
        return SuspectStatus::all(['id', 'name']);
    }

    #[Computed()]
    public function offence_categories()
    {
        return OffenceCategory::all(['id', 'name']);
    }

    public function render()
    {
        return view('livewire.app.complaints.create.suspect');
    }

    protected function rules()
    {
        return [
            'first_name' => ['required'],
            'last_name' => ['required'],
            'state' => [Rule::requiredIf(fn () => $this->nationality === 'Nigerian')],
            'lga' => [Rule::requiredIf(fn () => $this->nationality === 'Nigerian')],
            'nationality' => ['required'],
            'date_of_birth' => ['nullable'],
            'gender' => ['required'],
            'date_of_arrest' => ['nullable'],
            'offence_category' => ['required'],
            'status' => ['required'],
            'passports' => ['nullable'],
            'arrest_warrant' => ['required'],
            'search_warrant' => ['required'],
            // 'surety_gender' => [Rule::requiredIf(fn () => $this->surety_name)],
            // 'surety_state' => [Rule::requiredIf(fn () => $this->surety_name)],
            // 'surety_nationality' => [Rule::requiredIf(fn () => $this->surety_name)],
        ];
    }
}
