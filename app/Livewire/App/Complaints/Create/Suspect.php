<?php

namespace App\Livewire\App\Complaints\Create;

use App\Concerns\Concerns\Notification;
use App\Models\OffenceCategory;
use App\Models\Suspect as ModelsSuspect;
use App\Models\SuspectStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;

class Suspect extends Component
{
    use WithFileUploads, Notification;

    public string $first_name = '';

    public string $middle_name = '';

    public string $last_name = '';

    public $arrest_warrant = false;

    public $search_warrant = false;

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

    public $offence_category = '';

    public $items = [];

    public $exhibits = [];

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

    #[Validate(['nullable', 'mines:image/jpg,image/png,image/jpeg'])]
    public $surety_passport;

    public function submit()
    {
        $this->validate();
        $suspect = ModelsSuspect::query()->create([
            'offence_category_id' => $this->offence_category,
            'suspect_status_id' => $this->status,
            'user_id' => Auth::id(),
            'fname' => $this->first_name,
            'mname' => $this->middle_name,
            'lname' => $this->last_name,
            // 'email' => $this->email,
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
            'items' => (count($this->items) > 0) ? json_encode($this->items) : null,
            'exhibits' => (count($this->exhibits) > 0) ? json_encode($this->exhibits) : null,
            'arrest_officer' => $this->arresting_officer,
        ]);
        if ($this->passports) {
            $suspect->images()->createMany(collect($this->passports)->map(fn($passport) => [
                'path' => $passport->store('passports/' . Auth::id(), 'public'),
            ])->toArray());
        }
        if ($this->surety_name) {
            $suspect->surety()->create([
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
        }
        $this->reset();
        $this->dispatch('new_suspect_added', $suspect->toArray());
        $this->success('Suspect added successfully');
    }

    public function removePassport(int $key)
    {
        $this->passports = collect($this->passports)->forget($key)->toArray();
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
            'state' => ['required'],
            'nationality' => ['required'],
            'date_of_birth' => ['required'],
            'date_of_creation' => ['required'],
            'gender' => ['required'],
            'date_of_arrest' => ['required'],
            'offence_category' => ['required'],
            'status' => ['required'],
            'passports' => ['nullable'],
            'passports.*' => ['nullable', File::types(['image/jpg', 'image/png', 'image/jpeg'])],
            'surety_passport' => ['nullable', File::types(['image/jpg', 'image/png', 'image/jpeg'])],
            'surety_gender' => [Rule::requiredIf(fn() => $this->surety_name)],
            'surety_state' => [Rule::requiredIf(fn() => $this->surety_name)],
            'surety_nationality' => [Rule::requiredIf(fn() => $this->surety_name)],
        ];
    }
}
