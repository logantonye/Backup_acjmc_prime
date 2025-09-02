<?php

namespace App\Livewire\App\Complaints\Create;

use Illuminate\Validation\Rules\File;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;

class Suspect extends Component
{
    use WithFileUploads;

    #[Validate(['required'])]
    public string $first_name = '';

    #[Validate(['nullable', 'string'])]
    public string $middle_name = '';

    #[Validate(['required'])]
    public string $last_name = '';

    #[Validate(['required', 'bool'])]
    public $arrest_warrant;

    #[Validate(['required', 'bool'])]
    public $search_warrant;

    public $phone_number = '';

    #[Validate(['required'])]
    public $state = '';

    #[Validate(['required'])]
    public $lga = '';

    #[Validate(['required'])]
    public $nationality = '';

    #[Validate(['required'])]
    public $gender = '';

    #[Validate(['required'])]
    public $date_of_birth = null;

    #[Validate(['required'])]
    public $date_of_creation = null;

    #[Validate(['required'])]
    public $date_of_arrest = null;

    public $location_of_arrest = '';

    #[Validate(['nullable', 'mines:image/jpg,image/png,image/jpeg'])]
    public $passport;

    public $date_of_detention = null;

    public $date_of_release = null;

    public $duration_of_detention = '';

    public $religion = '';

    public $tribe = '';

    public $offence_category = '';

    public $items;

    public $exhibits;

    public $status;

    public $arresting_officer = '';

    public array $local_governments = [];

    public $surety_name = '';

    public $surety_gender = '';

    public $surety_state = '';

    public $surety_lga = '';

    public $surety_date_of_birth = null;

    public $date_of_bail = null;

    public $surety_occupation = '';

    public $surety_address = '';

    #[Validate(['nullable', 'mines:image/jpg,image/png,image/jpeg'])]
    public $surety_passport;

    public array $s_local_gs = [];

    public function submit()
    {
        $this->validate();
    }

    public function updatedState($value)
    {
        $this->reset(['lga']);
        if ($value) {
            $this->local_governments = collect(json_decode(file_get_contents(database_path('seeders/json/states.json')), associative: true))
                ->firstWhere('state', $value)['lgas'] ?? [];
        }
    }

    #[Computed(persist: true)]
    public function states()
    {
        return collect(json_decode(file_get_contents(database_path('seeders/json/states.json')), associative: true))->pluck('state')->toArray();
    }

    public function render()
    {
        return view('livewire.app.complaints.create.suspect');
    }
}
