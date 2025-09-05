<?php

namespace App\Livewire\App\Complaints\Create;

use App\Concerns\Concerns\Notification;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Officer extends Component
{
    use Notification;

    public string $name = '';

    public function submit()
    {
        $this->validate();
        $officer = Auth::user()->profile->officers()->create([
            'name' => $this->name,
        ]);
        $this->dispatch('new_officer_added', $officer->toArray());
        $this->reset();
        $this->success(message: 'Officer added successfully');
    }

    public function render()
    {
        return view('livewire.app.complaints.create.officer');
    }

    protected function rules()
    {
        return [
            'name' => ['required', 'string'],
        ];
    }
}
