<?php

namespace App\Livewire\App\Convicts;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\ConvictStatus;
use Livewire\WithFileUploads;
use App\Models\ConvictCategory;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;
use App\Concerns\WithTempUploadedFiles;

class Create extends Component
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

    public $offences;

    public $passport;

    public $status;

    public $category;

    public function mount()
    {
        $this->authorize('create convict');
    }

    public function submit()
    {
        $this->validate();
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
            'state' => ['required'],
            'nationality' => ['required'],
            'date_of_birth' => ['nullable'],
            'gender' => ['required'],
            'email' => ['nullable', 'email'],
            'offences' => ['required'],
            'lga' => ['required'],
            'status' => ['required'],
            'category' => ['required'],
        ];
    }
}
