<?php

namespace App\Livewire\App\Returns;

use App\Models\ReturnType;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public $title;

    public $type;

    public $broughtOver;

    public $currentQuarter;

    public $files;

    public $start_date = null;

    public $end_date = null;

    public $cases_brought_forward;

    public $cases_disposed;

    public $bail_applications;

    public function mount()
    {
        $this->authorize('create return');
    }

    public function submit()
    {
        $this->validate();
        $return = Auth::user()->profile->returns()->create([
            'title' => $this->title,
            'return_type_id' => $this->type,
            'started_at' => $this->start_date,
            'ended_at' => $this->end_date,
            'cases_forwarded' => $this->cases_brought_forward,
            'cases_disposed' => $this->cases_disposed,
            'bail_applications' => $this->bail_applications,
        ]);

        $this->reset();
        $this->dispatch('new_return_added', $return->toArray());
        sweetalert()->success('Return created successfully');
    }

    #[Computed()]
    public function types()
    {
        return ReturnType::all(['id', 'name']);
    }

    public function render()
    {
        return view('livewire.app.returns.create');
    }

    protected function rules()
    {
        return [
            'title' => ['required'],
            'type' => ['required'],
            'start_date' => ['required'],
            'end_date' => ['required'],
            'cases_brought_forward' => ['required'],
            'cases_disposed' => ['required'],
            'bail_applications' => ['required'],
        ];
    }
}
