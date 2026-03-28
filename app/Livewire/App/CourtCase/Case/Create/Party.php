<?php

namespace App\Livewire\App\Case\Create;

use App\Concerns\WithTempUploadedFiles;
use App\Models\PartyCategory;
use App\Models\PartyStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class Party extends Component
{
    use WithFileUploads, WithTempUploadedFiles;

    public string $first_name = '';

    public string $middle_name = '';

    public string $last_name = '';

    public string $phone_number = '';

    public string $email = '';

    public string $state = '';

    public string $lga = '';

    public string $occupation = '';

    public string $nationality = '';

    public string $gender = '';

    public $date_of_birth = null;

    public string $religion = '';

    public string $tribe = '';

    public $offences = [];

    public $passport;

    public $status;

    public $category;

    public $prosecutor = null;

    public $division = null;

    public function mount()
    {
        $this->authorize('create party');
    }

    public function submit()
    {
        $this->validate();
        $party = Auth::user()->profile->parties()->create([
            'fname' => $this->first_name,
            'mname' => $this->middle_name,
            'lname' => $this->last_name,
            'phone' => $this->phone_number,
            'email' => $this->email,
            'state' => $this->state,
            'lga' => $this->lga,
            'gender' => $this->gender,
            'nationality' => $this->nationality,
            'dob' => $this->date_of_birth,
            'occupation' => $this->occupation,
            'religion' => $this->religion,
            'tribe' => $this->tribe,
            'status_id' => $this->status,
            'prosecutor' => $this->prosecutor,
            'division' => $this->division,
        ]);
        if ($this->passport) {
            $party->image()->create([
                'path' => $this->temporaryUploadedFile($this->passport, true),
            ]);
        }
        $party->offences()->attach($this->offences);
        $this->reset();

        // Dispatch the actual party data globally for all components to receive
        $this->dispatch('party-created-broadcast', $party->toArray());

        flash()->success('Party added successfully');
    }

    public function updatedNationality(): void
    {
        // Reset state and lga when nationality changes to non-Nigerian
        if ($this->nationality !== 'Nigerian') {
            $this->state = '';
            $this->lga = '';
        }
    }

    #[On('offence_created')]
    public function addOffence($offence)
    {
        $this->offences[] = $offence['id'];
    }

    #[Computed()]
    public function states()
    {
        return json_decode(file_get_contents(database_path('seeders/json/states.json')), associative: true);
    }

    #[Computed()]
    public function statuses()
    {
        return PartyStatus::all(['id', 'name']);
    }

    #[Computed()]
    public function categories()
    {
        return PartyCategory::all(['id', 'name']);
    }

    public function render()
    {
        return view('livewire.app.case.create.party');
    }

    protected function rules()
    {
        return [
            'first_name' => ['nullable'],
            'last_name' => ['nullable'],
            'state' => [Rule::requiredIf(fn () => $this->nationality === 'Nigerian')],
            'nationality' => ['nullable'],
            'date_of_birth' => ['nullable'],
            'gender' => ['nullable'],
            'email' => ['nullable', 'email'],
            // 'offences' => ['nullable'],
            'lga' => [Rule::requiredIf(fn () => $this->nationality === 'Nigerian')],
            'status' => ['nullable'],
            'category' => ['required'],
            'prosecutor' => [Rule::requiredIf(fn () => $this->category == 1)],
            'division' => [Rule::requiredIf(fn () => $this->category == 1)],
        ];
    }
}
