<?php

namespace App\Livewire\App\Complaints\Create;

use App\Concerns\Concerns\Notification;
use App\Models\Officer as ModelsOfficer;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Officer extends Component
{
    use Notification;

    public string $name = '';

    public function submit()
    {
        $this->validate();
        $officer = ModelsOfficer::query()->create([
            'name' => $this->name,
            'user_id' => Auth::id(),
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
