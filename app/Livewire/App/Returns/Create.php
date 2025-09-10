<?php

namespace App\Livewire\App\Returns;

use App\Concerns\WithTempUploadedFiles;
use App\Models\ReturnType;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads, WithTempUploadedFiles;

    public $title;

    public $type;

    public $broughtOver = [];

    public $currentQuarter = [];

    public $files;

    public $start_date = null;

    public $end_date = null;

    public $cases_brought_forward;

    public $cases_disposed;

    public $bail_applications;

    public function mount()
    {
        $this->authorize('create return');
        $this->broughtOver = [];
        $this->currentQuarter = [];
    }

    #[On('broughtover-selected')]
    public function broughtOverSelected($selectedCases)
    {
        $this->broughtOver = collect($selectedCases)->toArray();
        $this->dispatch('cases-updated', $this->broughtOver, 'broughtover');
    }

    #[On('broughtover-removed')]
    public function broughtOverRemoved($key)
    {
        $this->broughtOver = collect($this->broughtOver)->forget($key)->values()->toArray();
        $this->dispatch('cases-updated', $this->broughtOver, 'broughtover');
    }

    #[On('currentquarter-selected')]
    public function currentQuarterSelected($selectedCases)
    {
        $this->currentQuarter = collect($selectedCases)->toArray();
        $this->dispatch('cases-updated', $this->currentQuarter, 'currentquarter');
    }

    #[On('currentquarter-removed')]
    public function currentQuarterRemoved($key)
    {
        $this->currentQuarter = collect($this->currentQuarter)->forget($key)->values()->toArray();
        $this->dispatch('cases-updated', $this->currentQuarter, 'currentquarter');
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
        if (! empty($this->broughtOver)) {
            $return->cases()->attach(collect($this->broughtOver)->pluck('id'), attributes: [
                'additional' => 'broughtOver',
            ]);
        }
        if (! empty($this->currentQuarter)) {
            $return->cases()->attach(collect($this->currentQuarter)->pluck('id'), attributes: [
                'additional' => 'currentQuarter',
            ]);
        }
        if ($this->files) {
            $return->files()->createMany(
                collect($this->temporaryUploadedFile($this->files, false))
                    ->map(fn ($file) => ['path' => $file])
            );
        }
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
