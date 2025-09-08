<?php

namespace App\Livewire\App\Case;

use App\Models\BailStatus;
use App\Models\CaseCategory;
use App\Models\CaseStatus;
use App\Models\DetentionCenter;
use App\Models\Party;
use App\Models\Quarter;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Create extends Component
{
    public $magistrate_name;

    public $court_name;

    public $court_number;

    public $magisterial_district;

    public $quarter;

    public $charge_number;

    public array $parties = [];

    public $alleged_offence;

    public $section_of_law;

    public $date_of_filling;

    public $date_assigned;

    public $date_of_arraignment;

    public $bail_status;

    public $case_category;

    public $place_of_detention;

    public $status;

    public $date_disposed;

    public $next_adjourn_date;

    public function mount()
    {
        $this->authorize('create case');
    }

    #[On('parties-selected')]
    public function handleSelectedParties($parties)
    {
        Party::query()
            ->findMany($parties)
            ->each(function ($party) {
                $this->parties[$party->id] = $party->toArray();
            });

        $this->dispatch('parties-updated', $this->parties);
    }

    #[On('new_party_added')]
    public function addParty($party)
    {
        $this->parties[$party['id']] = $party;
        $this->dispatch('parties-updated', $this->parties);
    }

    #[On('party-removed')]
    public function handlePartyRemoved($key)
    {
        $this->parties = collect($this->parties)->forget($key)->toArray();
        $this->dispatch('parties-updated', $this->parties);
    }

    public function create()
    {
        $this->validate();
        $case = Auth::user()->profile->cases()->create([
            'detention_center_id' => $this->place_of_detention,
            'quarter_id' => $this->quarter,
            'bail_status_id' => $this->bail_status,
            'case_category_id' => $this->case_category,
            'case_status_id' => $this->status,
            'magistrate_name' => $this->magistrate_name,
            'magisterial_district' => $this->magisterial_district,
            'court_name' => $this->court_name,
            'court_number' => $this->court_number,
            'quarter' => $this->quarter,
            'charge_number' => $this->charge_number,
            'offences' => $this->alleged_offence,
            'sections_of_law' => $this->section_of_law,
            'filled_at' => $this->date_of_filling,
            'assigned_at' => $this->date_assigned,
            'arraigned_at' => $this->date_of_arraignment,
            'next_adjourned_at' => $this->next_adjourn_date,
            'disposed_at' => $this->date_disposed,
        ]);

        if (isset($this->parties) && count($this->parties) > 0) {
            $case->parties()->attach(collect($this->parties)->pluck('id'));
        }

        sweetalert()->success('Case created successfully');
        $this->redirect(route('case.detail', ['id' => $case->id]), navigate: true);
    }

    #[Computed]
    public function bailStatuses()
    {
        return BailStatus::all(['id', 'name']);
    }

    #[Computed]
    public function categories()
    {
        return CaseCategory::all(['id', 'name']);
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

    public function render()
    {
        return view('livewire.app.case.create');
    }

    protected function rules()
    {
        return [
            'magistrate_name' => ['required'],
            'court_name' => ['required'],
            'court_number' => ['required'],
            'magisterial_district' => ['required'],
            'quarter' => ['required'],
            'charge_number' => ['required'],
            'alleged_offence' => ['required'],
            'section_of_law' => ['required'],
            'date_of_filling' => ['required', 'date'],
            'date_assigned' => ['required', 'date'],
            'date_of_arraignment' => ['required', 'date'],
            'bail_status' => ['required'],
            'case_category' => ['required'],
            'place_of_detention' => ['required'],
            'status' => ['required'],
            'date_disposed' => ['required', 'date'],
            'next_adjourn_date' => ['required', 'date'],
        ];
    }
}
