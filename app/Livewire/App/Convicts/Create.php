<?php

namespace App\Livewire\App\Convicts;

use App\Concerns\ValidatesDateInputs;
use App\Concerns\WithTempUploadedFiles;
use App\ConvictCategory as AppConvictCategory;
use App\Models\ConvictCategory;
use App\Models\ConvictStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use ValidatesDateInputs;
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

    public $offences;

    public $passport;

    public $status;

    public $category;

    public $magistrate_judge;

    public $date_of_conviction = null;

    public $court_name;

    public $court_number;

    public $charge_number;

    public $role;

    public $sentence;

    protected array $dateInputFields = [
        'date_of_birth',
        'date_of_conviction',
    ];

    public function mount()
    {
        $this->authorize('create convict');
        $this->role = Auth::user()->roles->first()->name;
    }

    public function submit()
    {
        $this->validate(attributes: [
            'magistrate_judge' => str_contains($this->role, 'high-court') ? 'Judge Name' : 'Magistrate Name',
        ]);
        $convict = Auth::user()->profile->convicts()->create([
            'fname' => $this->first_name,
            'mname' => $this->middle_name,
            'lname' => $this->last_name,
            'phone_number' => $this->phone_number,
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
            'category_id' => $this->category,
            'magistrate_judge' => $this->magistrate_judge,
            'convicted_at' => $this->date_of_conviction,
            'court_name' => $this->court_name,
            'court_number' => $this->court_number,
            'charge_number' => $this->charge_number,
            'sentence' => $this->sentence,
        ]);
        if ($this->passport) {
            $convict->image()->create([
                'path' => $this->temporaryUploadedFile($this->passport, true),
            ]);
        }
        $convict->offences()->attach($this->offences);
        $this->reset();
        $this->dispatch('new_convict_added', $convict->toArray());
        $this->redirect(route('convicts.detail', ['id' => $convict->id]), navigate: true);
        sweetalert()->success('Convict added successfully');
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
        return ConvictStatus::all(['id', 'name']);
    }

    #[Computed()]
    public function categories()
    {
        return ConvictCategory::all(['id', 'name']);
    }

    public function render()
    {
        return view('livewire.app.convicts.create');
    }

    protected function rules()
    {
        return [
            'first_name' => ['required'],
            'last_name' => ['required'],
            'state' => [Rule::requiredIf(fn () => $this->nationality === 'Nigerian')],
            'nationality' => ['required'],
            'date_of_birth' => ['nullable'],
            'gender' => ['required'],
            'email' => ['nullable', 'email'],
            'offences' => ['required'],
            'lga' => [Rule::requiredIf(fn () => $this->nationality === 'Nigerian')],
            'status' => ['nullable'],
            'category' => ['required'],
            'magistrate_judge' => Rule::requiredIf(fn () => $this->category != AppConvictCategory::SEX_OFFENDER->value),
            'date_of_conviction' => Rule::requiredIf(fn () => $this->category != AppConvictCategory::SEX_OFFENDER->value),
            'court_name' => Rule::requiredIf(fn () => $this->category != AppConvictCategory::SEX_OFFENDER->value),
            'court_number' => Rule::requiredIf(fn () => $this->category != AppConvictCategory::SEX_OFFENDER->value),
            'charge_number' => Rule::requiredIf(fn () => $this->category != AppConvictCategory::SEX_OFFENDER->value),
        ];
    }
}
