<?php

namespace App\Livewire\App\CourtCases;

use App\Concerns\ValidatesDateInputs;
use App\Models\BailStatus;
use App\Models\CaseStatus;
use App\Models\CourtCaseCategory;
use App\Models\DetentionCenter;
use App\Models\Quarter;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Create extends Component
{
    use ValidatesDateInputs;

    public $judge_name;

    public $court_name;

    public $court_number;

    public $judicial_division;

    public $quarter;

    public $charge_number;

    public array $parties = [];

    // public $alleged_offence;

    public $offences;

    public $section_of_law;

    public $date_of_filling = null;

    public $date_assigned = null;

    public $date_of_arraignment = null;

    public $bail_status;

    public $place_of_detention;

    public $status;

    public $date_disposed = null;

    public $next_adjourn_date = null;

    public $category;

    public array $evidence = [];

    public $judgement_outcome;

    protected array $dateInputFields = [
        'date_of_filling',
        'date_assigned',
        'date_of_arraignment',
        'date_disposed',
        'next_adjourn_date',
    ];

    public function mount()
    {
        $this->authorize('create court case');
    }

    #[On('parties-updated')]
    public function handlePartiesUpdated($parties)
    {
        // Update parties array with the data from party Linker
        $this->parties = [];
        foreach ($parties as $party) {
            $this->parties[$party['id']] = $party;
        }
    }

    #[On('party-created-broadcast')]
    public function addParty($party)
    {
        // Avoid duplicates
        if (! isset($this->parties[$party['id']])) {
            $this->parties[$party['id']] = $party;
            $this->dispatch('parties-updated', $this->parties);
        }
    }

    public function create()
    {
        $this->validate();
        try {
            $case = Auth::user()->profile->courtCases()->create([
                'detention_center_id' => $this->place_of_detention,
                'quarter_id' => $this->quarter,
                'bail_status_id' => $this->bail_status,
                'case_status_id' => $this->status,
                'court_case_category_id' => $this->category,
                'judge_name' => $this->judge_name,
                'judicial_division' => $this->judicial_division,
                'court_name' => $this->court_name,
                'court_number' => $this->court_number,
                'charge_number' => $this->charge_number,
                // 'offences' => $this->alleged_offence,
                'sections_of_law' => $this->section_of_law,
                'filled_at' => $this->date_of_filling,
                'assigned_at' => $this->date_assigned,
                'arraigned_at' => $this->date_of_arraignment,
                'next_adjourned_at' => $this->next_adjourn_date,
                'disposed_at' => $this->date_disposed,
                'evidence' => ! empty($this->evidence) ? json_encode(array_filter($this->evidence)) : null,
                'judgement_outcome' => $this->judgement_outcome,
            ]);
            $case->offences()->attach($this->offences);
            if (isset($this->parties) && count($this->parties) > 0) {
                $case->parties()->attach(collect($this->parties)->pluck('id'));
            }
            sweetalert()->success('Case created successfully');
            $this->redirect(route('case.court.detail', ['id' => $case->id]), navigate: true);
        } catch (\Throwable $th) {
            flash()->error($th->getMessage());
        }
    }

    #[Computed]
    public function bailStatuses()
    {
        return BailStatus::all(['id', 'name']);
    }

    #[Computed]
    public function detentionCenters()
    {
        return DetentionCenter::all(['id', 'name']);
    }

    #[Computed]
    public function statuses()
    {
        return CaseStatus::all(['id', 'name']);
    }

    #[Computed]
    public function quarters()
    {
        return Quarter::all(['id', 'name']);
    }

    #[Computed()]
    public function categories()
    {
        return CourtCaseCategory::all(['id', 'name']);
    }

    public function addEvidence()
    {
        $this->evidence[] = '';
    }

    public function removeEvidence($index)
    {
        unset($this->evidence[$index]);
        $this->evidence = array_values($this->evidence); // Re-index array
    }

    #[Computed]
    public function judgementOptions()
    {
        return [
            'Discharged & Acquitted',
            'Cautioned & Discharged',
            'Non-Custodial Orders',
            'Convicted',
            'Struck Out',
            'Dismissed',
        ];
    }

    #[Computed]
    public function selectedStatusName()
    {
        if (! $this->status) {
            return null;
        }
        $status = $this->statuses->firstWhere('id', $this->status);

        return $status ? $status->name : null;
    }

    #[Computed]
    public function needsEvidence()
    {
        $statusName = $this->selectedStatusName;

        return in_array($statusName, ['Hearing', 'Defence']);
    }

    #[Computed]
    public function needsJudgement()
    {
        $statusName = $this->selectedStatusName;

        return $statusName === 'Judgement/Sentence';
    }

    #[Computed]
    public function evidencePrefix()
    {
        $statusName = $this->selectedStatusName;
        if ($statusName === 'Hearing') {
            return 'PW'; // Prosecution Witness
        } elseif ($statusName === 'Defence') {
            return 'DW'; // Defence Witness
        }

        return 'Evidence';
    }

    public function render()
    {
        return view('livewire.app.court-cases.create');
    }

    protected function rules()
    {
        return [
            'judge_name' => ['required'],
            'court_name' => ['required'],
            'court_number' => ['required'],
            'judicial_division' => ['required'],
            'quarter' => ['required'],
            'charge_number' => ['required'],
            'category' => ['required'],
            // 'alleged_offence' => ['required'],
            'offences' => ['required'],
            'section_of_law' => ['required'],
            'date_of_filling' => ['required', 'date'],
            'date_assigned' => ['required', 'date'],
            'date_of_arraignment' => ['required', 'date'],
            'bail_status' => ['nullable'],
            'place_of_detention' => ['nullable'],
            'status' => ['required'],
            'date_disposed' => ['nullable', 'date'],
            'next_adjourn_date' => ['nullable', 'date'],

        ];
    }
}
