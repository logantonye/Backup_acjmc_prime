<?php

namespace App\Livewire\App\Complaints\Create;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;
use App\Concerns\Concerns\Notification;
use App\Models\Witness as ModelsWitness;

class Witness extends Component
{
    use WithFileUploads, Notification;

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone_number = '';

    public string $state = '';

    public string $nationality = '';

    public string $gender = '';

    public $image;

    public function create()
    {
        $this->validate();
        $witness = ModelsWitness::query()->create([
            'user_id' => Auth::id(),
            'fname' => $this->first_name,
            'lname' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone_number,
            'state' => $this->state,
            'gender' => $this->gender,
            'nationality' => $this->nationality,
        ]);
        if ($this->image) {
            $witness->image()->create([
                'path' => $this->image->store('witnesses/' . Auth::id(), 'public'),
            ]);
        }
        $this->dispatch('new_witness_added', $witness->toArray());
        $this->reset();
        $this->success(message: 'Witness added successfully');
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
            'state' => ['required'],
            'nationality' => ['required'],
            'gender' => ['required'],
            'image' => ['nullable', 'mimes:png,jpg,jpeg', 'max:5120']
        ];
    }
}
