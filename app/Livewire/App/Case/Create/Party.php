<?php

namespace App\Livewire\App\Case\Create;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Party extends Component
{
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
        ]);

        $this->reset();
        $this->dispatch('new_party_added', $party->toArray());
        // $this->js('Livewire.dispatch("new_party_added", ' . json_encode($party->toArray()) . ')');
        flash()->success('Party added successfully');
    }

    #[Computed()]
    public function states()
    {
        return json_decode(file_get_contents(database_path('seeders/json/states.json')), associative: true);
    }

    public function render()
    {
        return view('livewire.app.case.create.party');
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
        ];
    }
}
