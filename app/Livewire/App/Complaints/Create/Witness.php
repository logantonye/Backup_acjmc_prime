<?php

namespace App\Livewire\App\Complaints\Create;

use App\Concerns\WithTempUploadedFiles;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class Witness extends Component
{
    use WithFileUploads, WithTempUploadedFiles;

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone_number = '';

    public string $state = '';

    public string $lga = '';

    public string $nationality = '';

    public string $gender = '';

    public $image;

    public function create()
    {
        $this->validate();
        $witness = Auth::user()->profile->witnesses()->create([
            'fname' => $this->first_name,
            'lname' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone_number,
            'state' => $this->state,
            'lga' => $this->lga,
            'gender' => $this->gender,
            'nationality' => $this->nationality,
        ]);
        if ($this->image) {
            $witness->image()->create([
                'path' => $this->temporaryUploadedFile($this->image, true),
            ]);
        }
        $this->dispatch('new_witness_added', $witness->toArray());
        $this->reset();
        flash()->success('Witness added successfully');

        // Refresh the component after successful creation
        $this->dispatch('$refresh');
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
        return collect(json_decode(file_get_contents(database_path('seeders/json/states.json')), associative: true))->pluck('state')->toArray();
    }

    public function render()
    {
        return view('livewire.app.complaints.create.witness');
    }

    protected function rules()
    {
        return [
            'first_name' => ['required', 'string'],
            'last_name' => ['required', 'string'],
            'email' => ['nullable', 'email:rfc'],
            'phone_number' => ['nullable'],
            'state' => [Rule::requiredIf(fn () => $this->nationality === 'Nigerian')],
            'lga' => [Rule::requiredIf(fn () => $this->nationality === 'Nigerian')],
            'nationality' => ['required'],
            'gender' => ['required'],
            // 'image' => ['nullable', 'mimes:png,jpg,jpeg', 'max:5120'],
        ];
    }
}
