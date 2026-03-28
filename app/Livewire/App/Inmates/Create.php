<?php

namespace App\Livewire\App\Inmates;

use App\Concerns\ValidatesDateInputs;
use App\Concerns\WithTempUploadedFiles;
use App\InmateCategory as InmateCategoryEnum;
use App\Models\InmateCategory;
use App\Models\InmateStatus;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Create extends Component
{
    use ValidatesDateInputs;
    use WithTempUploadedFiles;

    public $custody_number;

    public $name;

    public $date_of_admission;

    public $date_of_arraignment;

    public $date_of_sentence;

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

    public $sentence;

    public $remark;

    public $date_of_release;

    public $prosecuting_agency;

    public $offences;

    public $term;

    public array $convictionTerms = [
        'Long Term',
        'Short Term',
        'IDR (Death Row)',
        'Lifers',
    ];

    public $custom_status;

    public ?int $othersStatusId = null;

    protected array $dateInputFields = [
        'date_of_admission',
        'date_of_release',
        'date_of_arraignment',
        'date_of_sentence',
    ];

    public function mount()
    {
        $this->authorize('create inmate');
        $this->othersStatusId = InmateStatus::where('name', 'Others')->value('id');
    }

    public function create()
    {
        $rules = $this->rules();

        if ((int) $this->category === InmateCategoryEnum::CONVICTED->value) {
            $rules['term'] = ['required', Rule::in($this->convictionTerms)];
        } else {
            $rules['term'] = ['nullable'];
            $this->term = null;
        }

        if ($this->isOtherStatusSelected()) {
            $rules['custom_status'] = ['required', 'string', 'max:255'];
        } else {
            $rules['custom_status'] = ['nullable', 'string', 'max:255'];
            $this->custom_status = null;
        }

        $this->validate($rules);

        $statusId = $this->status;

        if ($this->isOtherStatusSelected()) {
            $customStatus = Str::of($this->custom_status)->trim()->value();
            $status = InmateStatus::firstOrCreate(['name' => $customStatus]);
            $statusId = (string) $status->id;
            $this->status = $statusId;
        }

        $inmate = Auth::user()->profile->inmates()->create([
            'inmate_status_id' => $statusId,
            'inmate_category_id' => $this->category,
            'custody_number' => $this->custody_number,
            'name' => $this->name,
            'admitted_at' => $this->date_of_admission,
            'arraigned_at' => $this->date_of_arraignment,
            'sentenced_at' => $this->date_of_sentence,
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
            'term' => $this->term,
            'released_at' => $this->date_of_release,
            'prosecuting_agency' => $this->prosecuting_agency,
            'remark' => $this->remark,
            'judicial_division' => $this->judicial_division,
        ]);
        if ($this->offences) {
            $inmate->offences()->attach($this->offences);
        }
        if ($this->image) {
            $inmate->image()->create([
                'path' => $this->temporaryUploadedFile($this->image, true),
            ]);
        }
        $this->resetExcept(['convictionTerms', 'othersStatusId']);
        $this->dispatch('inmate-created');
        sweetalert()->success('Inmate created successfully');
        $this->redirect(route('inmates.detail', ['id' => $inmate->id]));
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
    public function statuses()
    {
        return InmateStatus::all(['id', 'name']);
    }

    #[Computed()]
    public function categories()
    {
        return InmateCategory::all(['id', 'name']);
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
        return view('livewire.app.inmates.create');
    }

    protected function rules(): array
    {
        return [
            'custody_number' => 'required',
            'name' => 'required',
            'date_of_admission' => 'required|date',
            'date_of_arraignment' => 'required|date',
            'date_of_sentence' => 'required|date',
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
            'sentence' => 'required',
            'remark' => 'nullable',
            'date_of_release' => 'nullable|date',
            'prosecuting_agency' => 'nullable',
            'term' => 'nullable|string',
            'custom_status' => 'nullable|string|max:255',
        ];
    }

    protected function isOtherStatusSelected(): bool
    {
        return $this->othersStatusId !== null && (int) $this->status === $this->othersStatusId;
    }
}
