<?php

namespace App\Livewire\App\Returns;

use App\Concerns\AccessControl;
use App\Concerns\ValidatesDateInputs;
use App\Concerns\WithTempUploadedFiles;
use App\Models\Quarter;
use App\Models\ReturnType;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use AccessControl;
    use ValidatesDateInputs;
    use WithFileUploads;
    use WithTempUploadedFiles;

    public $title;

    public $type;

    public $broughtOver = [];

    public $currentQuarter = [];

    public $caseDisposed = [];

    public $files;

    public $start_date = null;

    public $end_date = null;

    public $cases_brought_forward;

    public $cases_disposed;

    public $bail_applications;

    public $recipient;

    public $role = null;

    public $dpp_cases;

    public $remand_applications;

    public $private_complaints;

    public $criminal_cases;

    public $disposed_old_dpp_cases;

    public $disposed_remand_applications;

    public $disposed_private_complaints;

    public $disposed_criminal_cases;

    public $quarter;

    protected array $dateInputFields = [
        'start_date',
        'end_date',
    ];

    public function mount()
    {
        $this->authorize('create return');
        $this->broughtOver = [];
        $this->currentQuarter = [];
        $this->caseDisposed = [];
        $this->role = Auth::user()->roles->first()->name;
    }

    #[On('disposed-selected')]
    public function disposedSelected($selectedCases)
    {
        $this->caseDisposed = collect($selectedCases)->toArray();
        $this->dispatch('cases-updated', $this->caseDisposed, 'disposed');
    }

    #[On('disposed-removed')]
    public function disposedRemoved($key)
    {
        $this->caseDisposed = collect($this->caseDisposed)->forget($key)->values()->toArray();
        $this->dispatch('cases-updated', $this->caseDisposed, 'disposed');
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

    #[Computed()]
    public function recipients()
    {
        $query = User::query();
        foreach ($this->getAccessControlModels('create return') as $item) {
            $query->orWhere('profileable_type', $item);
        }

        return $query->get()->map(fn ($user) => [
            'id' => $user->id,
            'name' => $user->profile->fullName(),
        ])->toArray();
    }

    public function submit()
    {
        $this->validate();
        $return = Auth::user()->profile->returns()->create([
            'title' => $this->title,
            'return_type_id' => $this->type,
            'recipient_id' => $this->recipient,
            'started_at' => $this->start_date,
            'ended_at' => $this->end_date,
            'cases_forwarded' => $this->cases_brought_forward,
            'cases_disposed' => $this->cases_disposed,
            'bail_applications' => $this->bail_applications,
            'dpp_cases' => $this->dpp_cases,
            'remand_applications' => $this->remand_applications,
            'private_complaints' => $this->private_complaints,
            'criminal_cases' => $this->criminal_cases,
            'd_old_dpp_cases' => $this->disposed_old_dpp_cases,
            'd_remand_applications' => $this->disposed_remand_applications,
            'd_private_complaints' => $this->disposed_private_complaints,
            'd_criminal_cases' => $this->disposed_criminal_cases,
            'quarter_id' => $this->quarter,
        ]);
        if (str_contains($this->role, 'high-court')) {
            $query = $return->courtCases();
        } else {
            $query = $return->cases();
        }
        if (! empty($this->broughtOver)) {
            $query->attach(collect($this->broughtOver)->pluck('id'), attributes: [
                'additional' => 'broughtOver',
            ]);
        }
        if (! empty($this->currentQuarter)) {
            $query->attach(collect($this->currentQuarter)->pluck('id'), attributes: [
                'additional' => 'currentQuarter',
            ]);
        }

        if (! empty($this->caseDisposed)) {
            $query->attach(collect($this->caseDisposed)->pluck('id'), attributes: [
                'additional' => 'disposed',
            ]);
        }

        if ($this->files) {
            $return->files()->createMany(
                collect($this->files)
                    ->map(fn ($file) => ['path' => $this->temporaryUploadedFile($file)])->toArray()
            );
        }
        $recipient = User::find($this->recipient);
        if ($recipient) {
            $recipient->profile->notifications()->create([
                'title' => 'New Report Received',
                'message' => 'You have received a new report from '.Auth::user()->profile->fullName(),
                'link' => route('returns.detail', ['id' => $return->id]),
            ]);
        }
        $this->reset();
        $this->dispatch('new_return_added', $return->toArray());
        sweetalert()->success('Return created successfully');
        $this->redirect(route('returns.detail', ['id' => $return->id]), navigate: true);
    }

    #[Computed()]
    public function types()
    {
        return ReturnType::all(['id', 'name']);
    }

    #[Computed()]
    public function quarters()
    {
        return Quarter::all(['id', 'name']);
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
            'recipient' => ['required'],
            'dpp_cases' => ['required'],
            'remand_applications' => ['required'],
            'private_complaints' => ['required'],
            'criminal_cases' => ['required'],
            'disposed_old_dpp_cases' => ['required'],
            'disposed_remand_applications' => ['required'],
            'disposed_private_complaints' => ['required'],
            'disposed_criminal_cases' => ['required'],
            'quarter' => ['required'],
        ];
    }
}
