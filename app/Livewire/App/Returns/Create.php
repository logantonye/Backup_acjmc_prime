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

    // For linking cases - Part B (Assigned) and Part C (Disposed)
    public $assignedCases = [];

    public $disposedCases = [];

    public $files;

    public $start_date = null;

    public $end_date = null;

    public $recipient;

    public $role = null;

    public $quarter;

    // Magistrate Court - Part A (Brought Forward)
    public $bf_criminal_charges = 0;

    public $bf_remand_applications = 0;

    public $bf_continued_detention = 0;

    public $bf_private_complaints = 0;

    public $bf_old_dpp_cases = 0;

    // Magistrate Court - Part D (Pending)
    public $pending_criminal_charges = 0;

    public $pending_remand_applications = 0;

    public $pending_continued_detention = 0;

    public $pending_private_complaints = 0;

    public $pending_old_dpp_cases = 0;

    // High Court - Part A (Brought Forward)
    public $bf_criminal_cases_hc = 0;

    public $bf_bail_applications = 0;

    public $bf_criminal_appeals = 0;

    // High Court - Part D (Pending)
    public $pending_criminal_cases_hc = 0;

    public $pending_bail_applications = 0;

    public $pending_criminal_appeals = 0;

    // Common fields
    public $court_name;

    public $magistrate_name;

    public $judge_name;

    public $judicial_division;

    protected array $dateInputFields = [
        'start_date',
        'end_date',
    ];

    public function mount()
    {
        $this->authorize('create return');
        $this->assignedCases = [];
        $this->disposedCases = [];
        $this->role = Auth::user()->roles->first()->name;
    }

    #[On('assigned-selected')]
    public function assignedSelected($selectedCases)
    {
        $this->assignedCases = collect($selectedCases)->toArray();
        $this->dispatch('cases-updated', $this->assignedCases, 'assigned');
    }

    #[On('assigned-removed')]
    public function assignedRemoved($key)
    {
        $this->assignedCases = collect($this->assignedCases)->forget($key)->values()->toArray();
        $this->dispatch('cases-updated', $this->assignedCases, 'assigned');
    }

    #[On('disposed-selected')]
    public function disposedSelected($selectedCases)
    {
        $this->disposedCases = collect($selectedCases)->toArray();
        $this->dispatch('cases-updated', $this->disposedCases, 'disposed');
    }

    #[On('disposed-removed')]
    public function disposedRemoved($key)
    {
        $this->disposedCases = collect($this->disposedCases)->forget($key)->values()->toArray();
        $this->dispatch('cases-updated', $this->disposedCases, 'disposed');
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

    public function isMagistrateCourt()
    {
        return str_contains($this->role, 'magistrate-court');
    }

    public function isHighCourt()
    {
        return str_contains($this->role, 'high-court');
    }

    public function submit()
    {
        $this->validate();
        
        $returnData = [
            'title' => $this->title,
            'return_type_id' => $this->type,
            'recipient_id' => $this->recipient,
            'started_at' => $this->start_date,
            'ended_at' => $this->end_date,
            'quarter_id' => $this->quarter,
            'court_name' => $this->court_name,
        ];

        // Add Magistrate Court specific fields
        if ($this->isMagistrateCourt()) {
            $returnData = array_merge($returnData, [
                'magistrate_name' => $this->magistrate_name,
                'bf_criminal_charges' => $this->bf_criminal_charges,
                'bf_remand_applications' => $this->bf_remand_applications,
                'bf_continued_detention' => $this->bf_continued_detention,
                'bf_private_complaints' => $this->bf_private_complaints,
                'bf_old_dpp_cases' => $this->bf_old_dpp_cases,
                'pending_criminal_charges' => $this->pending_criminal_charges,
                'pending_remand_applications' => $this->pending_remand_applications,
                'pending_continued_detention' => $this->pending_continued_detention,
                'pending_private_complaints' => $this->pending_private_complaints,
                'pending_old_dpp_cases' => $this->pending_old_dpp_cases,
            ]);
        }

        // Add High Court specific fields
        if ($this->isHighCourt()) {
            $returnData = array_merge($returnData, [
                'judge_name' => $this->judge_name,
                'judicial_division' => $this->judicial_division,
                'bf_criminal_cases_hc' => $this->bf_criminal_cases_hc,
                'bf_bail_applications' => $this->bf_bail_applications,
                'bf_criminal_appeals' => $this->bf_criminal_appeals,
                'pending_criminal_cases_hc' => $this->pending_criminal_cases_hc,
                'pending_bail_applications' => $this->pending_bail_applications,
                'pending_criminal_appeals' => $this->pending_criminal_appeals,
            ]);
        }

        $return = Auth::user()->profile->returns()->create($returnData);

        // Determine which case relationship to use
        if ($this->isHighCourt()) {
            $query = $return->courtCases();
        } else {
            $query = $return->cases();
        }

        // Attach assigned cases (Part B)
        if (! empty($this->assignedCases)) {
            $query->attach(collect($this->assignedCases)->pluck('id'), [
                'section_type' => 'assigned',
            ]);
        }

        // Attach disposed cases (Part C)
        if (! empty($this->disposedCases)) {
            $query->attach(collect($this->disposedCases)->pluck('id'), [
                'section_type' => 'disposed',
            ]);
        }

        // Attach files
        if ($this->files) {
            $return->files()->createMany(
                collect($this->files)
                    ->map(fn ($file) => ['path' => $this->temporaryUploadedFile($file)])->toArray()
            );
        }

        // Notify recipient
        $recipient = User::find($this->recipient);
        if ($recipient) {
            $recipient->profile->notifications()->create([
                'title' => 'New Return Received',
                'message' => 'You have received a new return from '.Auth::user()->profile->fullName(),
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
        $baseRules = [
            'title' => ['required'],
            'type' => ['required'],
            'start_date' => ['required'],
            'end_date' => ['required'],
            'recipient' => ['required'],
            'quarter' => ['required'],
            'court_name' => ['required'],
        ];

        // Magistrate Court specific rules
        if ($this->isMagistrateCourt()) {
            $baseRules = array_merge($baseRules, [
                'magistrate_name' => ['required'],
                'bf_criminal_charges' => ['required', 'integer', 'min:0'],
                'bf_remand_applications' => ['required', 'integer', 'min:0'],
                'bf_continued_detention' => ['required', 'integer', 'min:0'],
                'bf_private_complaints' => ['required', 'integer', 'min:0'],
                'bf_old_dpp_cases' => ['required', 'integer', 'min:0'],
                'pending_criminal_charges' => ['required', 'integer', 'min:0'],
                'pending_remand_applications' => ['required', 'integer', 'min:0'],
                'pending_continued_detention' => ['required', 'integer', 'min:0'],
                'pending_private_complaints' => ['required', 'integer', 'min:0'],
                'pending_old_dpp_cases' => ['required', 'integer', 'min:0'],
            ]);
        }

        // High Court specific rules
        if ($this->isHighCourt()) {
            $baseRules = array_merge($baseRules, [
                'judge_name' => ['required'],
                'judicial_division' => ['required'],
                'bf_criminal_cases_hc' => ['required', 'integer', 'min:0'],
                'bf_bail_applications' => ['required', 'integer', 'min:0'],
                'bf_criminal_appeals' => ['required', 'integer', 'min:0'],
                'pending_criminal_cases_hc' => ['required', 'integer', 'min:0'],
                'pending_bail_applications' => ['required', 'integer', 'min:0'],
                'pending_criminal_appeals' => ['required', 'integer', 'min:0'],
            ]);
        }

        return $baseRules;
    }
}
