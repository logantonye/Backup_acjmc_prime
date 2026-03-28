<?php

namespace App\Livewire\App\NonCustodialConvicts;

use App\Concerns\ValidatesDateInputs;
use App\Concerns\WithTempUploadedFiles;
use App\Models\NonCustodialConvictCategory;
use App\Models\NonCustodialConvictStatus;
use App\Models\NonCustodialConvictType;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Create extends Component
{
    use ValidatesDateInputs;
    use WithTempUploadedFiles;

    // public $custody_number;

    public $name;

    public $date_of_admission;

    public $gender;

    public $marital_status;

    public $contact_address;

    public $permanent_address;

    public $residential_lga;

    public $phone_email;

    public $image;

    public $next_of_kin_name;

    public $next_of_kin_address;

    public $next_of_kin_phone_email;

    public $next_of_kin_relationship;

    public $court_name;

    public $charge_number;

    public $judge_magistrate_name;

    public $judicial_division;

    public $section_of_law;

    public $category;

    public $status;

    public $type;

    public $sentence;

    public $remark;

    public $date_of_release;

    public $prosecuting_agency;

    public $offences;

    public $surety_name;

    public $surety_gender;

    public $surety_state;

    public $surety_lga;

    public $surety_nationality;

    public $surety_dob;

    public $surety_occupation;

    public $surety_date_of_bail;

    public $surety_address;

    public $surety_image;

    public $date_of_arraignment;

    protected array $dateInputFields = [
        'date_of_admission',
        'date_of_release',
        'surety_dob',
        'surety_date_of_bail',
    ];

    public function mount()
    {
        $this->authorize('create non custodial convict');
    }

    public function create()
    {
        $this->validate();

        $convict = Auth::user()->profile->convicts()->create([
            'convict_status_id' => $this->status,
            'convict_category_id' => $this->category,
            'convict_type_id' => $this->type,
            // 'custody_number' => $this->custody_number,
            'name' => $this->name,
            'admitted_at' => $this->date_of_admission,
            'gender' => $this->gender,
            'marital_status' => $this->marital_status,
            'contact_address' => $this->contact_address,
            'residential_address' => $this->permanent_address,
            'residential_lga' => $this->residential_lga,
            'phone_email' => $this->phone_email,
            'kin_name' => $this->next_of_kin_name,
            'kin_address' => $this->next_of_kin_address,
            'kin_phone_email' => $this->next_of_kin_phone_email,
            'kin_relationship' => $this->next_of_kin_relationship,
            'charge_number' => $this->charge_number,
            'judge_magistrate' => $this->judge_magistrate_name,
            'section_of_law' => $this->section_of_law,
            'sentence' => $this->sentence,
            'released_at' => $this->date_of_release,
            'prosecuting_agency' => $this->prosecuting_agency,
            'remark' => $this->remark,
            'judicial_division' => $this->judicial_division,
            'arraigned_at' => $this->date_of_arraignment,
        ]);
        if ($this->offences) {
            $convict->offences()->attach($this->offences);
        }
        if ($this->image) {
            $convict->image()->create([
                'path' => $this->temporaryUploadedFile($this->image, true),
            ]);
        }
        if ($this->surety_name) {
            $surety = $convict->surety()->create([
                'name' => $this->surety_name,
                'gender' => $this->surety_gender,
                'nationality' => $this->surety_nationality,
                'state' => $this->surety_state,
                'lga' => $this->surety_lga,
                'dob' => $this->surety_dob,
                'occupation' => $this->surety_occupation,
                'bailed_at' => $this->surety_date_of_bail,
                'address' => $this->surety_address,
            ]);
            if ($this->surety_image) {
                $surety->image()->create([
                    'path' => $this->temporaryUploadedFile($this->surety_image, true),
                ]);
            }
        }
        $this->reset();
        $this->dispatch('non-custodial-convict-created');
        sweetalert()->success('Convict created successfully');
        $this->redirect(route('non-custodial-convicts.detail', ['id' => $convict->id]));
    }

    public function updatedSuretyNationality(): void
    {
        // Reset surety state and lga when nationality changes to non-Nigerian
        if ($this->surety_nationality !== 'Nigerian') {
            $this->surety_state = '';
            $this->surety_lga = '';
        }
    }

    #[On('offence_created')]
    public function addOffence($offence)
    {
        $this->offences[] = $offence['id'];
    }

    public function updatedCourtName(): void
    {
        $this->judicial_division = null;
    }

    public function updatedCourtUserId($value): void
    {
        if (blank($value)) {
            $this->judicial_division = null;

            return;
        }

        $selectedCourt = collect($this->courtDivisions())->firstWhere('id', (int) $value);

        $this->judicial_division = $selectedCourt['name'] ?? null;
    }

    #[Computed()]
    public function states()
    {
        return json_decode(file_get_contents(database_path('seeders/json/states.json')), associative: true);
    }

    #[Computed()]
    public function statuses()
    {
        return NonCustodialConvictStatus::all(['id', 'name']);
    }

    #[Computed()]
    public function types()
    {
        return NonCustodialConvictType::all(['id', 'name']);
    }

    #[Computed()]
    public function categories()
    {
        return NonCustodialConvictCategory::all(['id', 'name']);
    }

    #[Computed()]
    public function courts()
    {
        return User::query()->where('profileable_type', 'like', '%court%')
            ->get()
<<<<<<< HEAD
            ->map(fn ($user) => [
=======
            ->map(fn($user) => [
>>>>>>> main
                'value' => $user->profileable_type,
                'name' => split_by_capitals(class_basename($user->profileable_type)) ?? class_basename($user->profileable_type),
            ])
            ->unique('value')
            ->sortBy('name')
            ->values()
            ->toArray();
    }

    #[Computed()]
    public function courtDivisions()
    {
        if (blank($this->court_name)) {
            return [];
        }

        return User::query()
            ->where('profileable_type', $this->court_name)
            ->with('profile')
            ->get()
<<<<<<< HEAD
            ->map(fn ($user) => [
=======
            ->map(fn($user) => [
>>>>>>> main
                'id' => $user->id,
                'name' => $user->profile->fullName(),
            ])
            ->sortBy('name')
            ->values()
            ->toArray();
    }

    public function render()
    {
        return view('livewire.app.non-custodial-convicts.create');
    }

    protected function rules()
    {
        return [
            // 'custody_number' => 'required',
            'name' => 'required',
            'date_of_admission' => 'required|date',
            'gender' => 'required',
            'marital_status' => 'required',
            'contact_address' => 'required',
            'permanent_address' => 'required',
            'residential_lga' => 'required',
            'phone_email' => 'nullable',
            'image' => 'nullable',
            'next_of_kin_name' => 'nullable',
            'next_of_kin_address' => 'nullable',
            'next_of_kin_phone_email' => 'nullable',
            'next_of_kin_relationship' => 'nullable',
            'court_name' => 'required',
            'charge_number' => 'required',
            'judge_magistrate_name' => 'required',
            'judicial_division' => 'required',
            'section_of_law' => 'required',
            'category' => 'required',
            'status' => 'required',
            'type' => 'required',
            'sentence' => 'required',
            'remark' => 'nullable',
            'date_of_release' => 'nullable|date',
            'prosecuting_agency' => 'nullable',
            'surety_name' => 'nullable|string',
            'surety_gender' => 'nullable|string|required_with:surety_name',
<<<<<<< HEAD
            'surety_state' => [Rule::requiredIf(fn () => $this->surety_name && $this->surety_nationality === 'Nigerian')],
            'surety_lga' => [Rule::requiredIf(fn () => $this->surety_name && $this->surety_nationality === 'Nigerian')],
=======
            'surety_state' => [Rule::requiredIf(fn() => $this->surety_name && $this->surety_nationality === 'Nigerian')],
            'surety_lga' => [Rule::requiredIf(fn() => $this->surety_name && $this->surety_nationality === 'Nigerian')],
>>>>>>> main
            'surety_nationality' => 'nullable|string|required_with:surety_name',
            'surety_dob' => 'nullable|date|required_with:surety_name',
            'surety_occupation' => 'nullable|string|required_with:surety_name',
            'surety_date_of_bail' => 'nullable|date|required_with:surety_name',
            'surety_address' => 'nullable|string|required_with:surety_name',
        ];
    }
}
