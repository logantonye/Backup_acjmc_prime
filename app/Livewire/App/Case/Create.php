<?php

namespace App\Livewire\App\Case;

use App\Concerns\ValidatesDateInputs;
use App\Models\BailStatus;
use App\Models\CaseCategory;
use App\Models\CaseStatus;
use App\Models\DetentionCenter;
use App\Models\Party;
use App\Models\PartyCategory;
use App\Models\Quarter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Create extends Component
{
    use ValidatesDateInputs;

    public $magistrate_name;

    public $court_name;

    public $court_number;

    public $magisterial_district;

    public $quarter;

    public $charge_number;

    public array $parties = [];

    public ?string $selectedAgencyKey = null;

    public array $agencyParties = [];

    public array $defendantForm = [];

    public array $defendantParties = [];

    public ?int $prosecutingAgencySelection = null;

    public array $prosecutingAgencyParties = [];

    public array $victimForm = [];

    public array $victimParties = [];

    protected ?int $prosecutorCategoryId = null;

    protected ?int $defendantCategoryId = null;

    protected ?int $complainantCategoryId = null;

    // public $alleged_offence;

    public $offences;

    public $section_of_law;

    public $date_of_filling = null;

    public $date_assigned = null;

    public $date_of_arraignment = null;

    public $bail_status;

    public $case_category;

    public $place_of_detention;

    public $status;

    public $date_disposed = null;

    public $next_adjourn_date = null;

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
        $this->authorize('create case');

        $this->prosecutorCategoryId = PartyCategory::query()->where('name', 'Prosecutor')->value('id');
        $this->defendantCategoryId = PartyCategory::query()->where('name', 'Defendant')->value('id');
        $this->complainantCategoryId = PartyCategory::query()->where('name', 'Complainant')->value('id');

        if (! $this->prosecutorCategoryId || ! $this->defendantCategoryId || ! $this->complainantCategoryId) {
            throw new \RuntimeException('Required party categories are not configured.');
        }

        $this->defendantForm = $this->defaultDefendantForm();
        $this->victimForm = $this->defaultVictimForm();

        $this->rebuildPartyAssignments();
    }

    #[On('parties-updated')]
    public function handlePartiesUpdated($parties)
    {
        $ids = collect($parties)
            ->pluck('id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($ids)) {
            $this->parties = [];
            $this->rebuildPartyAssignments();

            return;
        }

        $this->parties = Party::query()
            ->whereIn('id', $ids)
            ->get()
            ->map(fn(Party $party) => $this->formatPartyForState($party))
            ->values()
            ->all();

        $this->rebuildPartyAssignments();
    }

    #[On('party-created-broadcast')]
    public function addParty($party)
    {
        $partyModel = Party::query()->find($party['id'] ?? null);

        if (! $partyModel) {
            return;
        }

        $this->registerParty($partyModel);
    }

    public function create()
    {
        $this->validate();
        try {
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

            $partyIds = collect($this->parties)
                ->pluck('id')
                ->filter()
                ->unique()
                ->values()
                ->all();

            if (! empty($partyIds)) {
                $case->parties()->syncWithoutDetaching($partyIds);
            }
            sweetalert()->success('Case created successfully');
            $this->redirect(route('case.detail', ['id' => $case->id]), navigate: true);
        } catch (\Throwable $th) {
            flash()->error($th->getMessage());
        }
    }

    public function addAgencyComplainant(): void
    {
        $this->validate([
            'selectedAgencyKey' => ['required', Rule::in(array_keys($this->lawEnforcementOptions()))],
        ]);

        $option = $this->lawEnforcementOptions()[$this->selectedAgencyKey];

        $party = Auth::user()->profile->parties()->firstOrCreate(
            [
                'party_category_id' => $this->prosecutorCategoryId,
                'prosecutor' => $option['label'],
                'division' => null,
            ],
            [
                'fname' => $option['alias'],
                'mname' => null,
                'lname' => null,
            ],
        );

        $this->registerParty($party);

        $this->selectedAgencyKey = null;
    }

    public function addProsecutingAgency(): void
    {
        $this->validate([
            'prosecutingAgencySelection' => ['required', Rule::exists('parties', 'id')->whereNotNull('division')],
        ]);

        $party = Party::query()
            ->where('party_category_id', $this->prosecutorCategoryId)
            ->whereNotNull('division')
            ->find($this->prosecutingAgencySelection);

        if (! $party) {
            return;
        }

        $this->registerParty($party);

        $this->prosecutingAgencySelection = null;
    }

    public function addDefendant(): void
    {
        $validated = validator($this->defendantForm, [
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', Rule::in(['Male', 'Female'])],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
        ])->validate();

        $party = Auth::user()->profile->parties()->create([
            'party_category_id' => $this->defendantCategoryId,
            'fname' => Str::title($validated['first_name']),
            'mname' => $validated['middle_name'] ? Str::title($validated['middle_name']) : null,
            'lname' => Str::title($validated['last_name']),
            'gender' => $validated['gender'],
            'phone' => $validated['phone_number'] ?? null,
            'email' => $validated['email'] ?? null,
            'dob' => $validated['date_of_birth'] ?? null,
        ]);

        $this->registerParty($party);

        $this->defendantForm = $this->defaultDefendantForm();
    }

    public function addVictim(): void
    {
        $validated = validator($this->victimForm, [
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
        ])->validate();

        $party = Auth::user()->profile->parties()->create([
            'party_category_id' => $this->complainantCategoryId,
            'fname' => Str::title($validated['first_name']),
            'mname' => $validated['middle_name'] ? Str::title($validated['middle_name']) : null,
            'lname' => Str::title($validated['last_name']),
            'phone' => $validated['phone_number'] ?? null,
            'email' => $validated['email'] ?? null,
        ]);

        $this->registerParty($party);

        $this->victimForm = $this->defaultVictimForm();
    }

    public function removePartyById(int $partyId): void
    {
        $this->parties = collect($this->parties)
            ->reject(fn($party) => (int) ($party['id'] ?? 0) === $partyId)
            ->values()
            ->all();

        $this->rebuildPartyAssignments();

        $this->dispatch('parties-updated', $this->parties);
    }

    #[Computed]
    public function lawEnforcementAgencies(): array
    {
        return $this->lawEnforcementOptions();
    }

    #[Computed]
    public function prosecutingAgencies()
    {
        return Party::query()
            ->select(['id', 'prosecutor', 'division'])
            ->where('party_category_id', $this->prosecutorCategoryId)
            ->whereNotNull('division')
            ->orderBy('prosecutor')
            ->get();
    }

    protected function registerParty(Party $party): void
    {
        $exists = collect($this->parties)->contains(fn($item) => (int) ($item['id'] ?? 0) === $party->id);

        if (! $exists) {
            $this->parties[] = $this->formatPartyForState($party);
        }

        $this->rebuildPartyAssignments();

        $this->dispatch('parties-updated', $this->parties);
    }

    protected function rebuildPartyAssignments(): void
    {
        $uniqueParties = collect($this->parties)
            ->filter(fn($party) => isset($party['id']))
            ->unique('id')
            ->map(function ($party) {
                if ($party instanceof Party) {
                    return $this->formatPartyForState($party);
                }

                if (! is_array($party)) {
                    $party = (array) $party;
                }

                $party['display_name'] = $party['display_name'] ?? $this->computePartyLabel($party);
                $party['role'] = $party['role'] ?? $this->determineRole($party);

                return $party;
            })
            ->values();

        $this->parties = $uniqueParties->all();

        $this->agencyParties = [];
        $this->defendantParties = [];
        $this->prosecutingAgencyParties = [];
        $this->victimParties = [];

        foreach ($this->parties as $party) {
            $categoryId = isset($party['party_category_id']) ? (int) $party['party_category_id'] : null;

            if ($categoryId === $this->prosecutorCategoryId) {
                if (! empty($party['division'])) {
                    $this->prosecutingAgencyParties[$party['id']] = $party;
                } else {
                    $this->agencyParties[$party['id']] = $party;
                }

                continue;
            }

            if ($categoryId === $this->defendantCategoryId) {
                $this->defendantParties[$party['id']] = $party;

                continue;
            }

            if ($categoryId === $this->complainantCategoryId) {
                $this->victimParties[$party['id']] = $party;
            }
        }
    }

    protected function formatPartyForState(Party $party): array
    {
        $data = $party->toArray();
        $data['display_name'] = $this->computePartyLabel($data);
        $data['role'] = $this->determineRole($data);

        return $data;
    }

    protected function computePartyLabel(array $party): string
    {
        $nameParts = array_filter([
            $party['fname'] ?? null,
            $party['mname'] ?? null,
            $party['lname'] ?? null,
        ]);

        if (! empty($nameParts)) {
            return trim(implode(' ', $nameParts));
        }

        if (! empty($party['prosecutor'])) {
            return (string) $party['prosecutor'];
        }

        if (! empty($party['division'])) {
            return (string) $party['division'];
        }

        return 'Unnamed Party';
    }

    protected function determineRole(array $party): string
    {
        $categoryId = isset($party['party_category_id']) ? (int) $party['party_category_id'] : null;

        if ($categoryId === $this->prosecutorCategoryId) {
            return empty($party['division']) ? 'Complainant' : 'Prosecuting Agency';
        }

        if ($categoryId === $this->defendantCategoryId) {
            return 'Defendant';
        }

        if ($categoryId === $this->complainantCategoryId) {
            return 'Victim';
        }

        return 'Party';
    }

    protected function lawEnforcementOptions(): array
    {
        return [
            'police' => [
                'label' => 'Nigeria Police Force',
                'alias' => 'Nigeria Police Force',
            ],
            'commissioner' => [
                'label' => 'Commissioner of Police',
                'alias' => 'Commissioner of Police',
            ],
            'efcc' => [
                'label' => 'Economic and Financial Crimes Commission',
                'alias' => 'EFCC',
            ],
            'ndlea' => [
                'label' => 'National Drug Law Enforcement Agency',
                'alias' => 'NDLEA',
            ],
            'naptip' => [
                'label' => 'National Agency for the Prohibition of Trafficking in Persons',
                'alias' => 'NAPTIP',
            ],
            'dss' => [
                'label' => 'Department of State Services',
                'alias' => 'DSS',
            ],
            'civil' => [
                'label' => 'Nigeria Security and Civil Defence Corps',
                'alias' => 'Civil Defence',
            ],
        ];
    }

    protected function defaultDefendantForm(): array
    {
        return [
            'first_name' => '',
            'middle_name' => '',
            'last_name' => '',
            'gender' => '',
            'phone_number' => '',
            'email' => '',
            'date_of_birth' => null,
        ];
    }

    protected function defaultVictimForm(): array
    {
        return [
            'first_name' => '',
            'middle_name' => '',
            'last_name' => '',
            'phone_number' => '',
            'email' => '',
        ];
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
            // 'alleged_offence' => ['required'],
            'offences' => ['required'],
            'section_of_law' => ['required'],
            'date_of_filling' => ['nullable', 'date'],
            'date_assigned' => ['required', 'date'],
            'date_of_arraignment' => ['required', 'date'],
            'bail_status' => ['nullable'],
            'case_category' => ['required'],
            'place_of_detention' => ['nullable'],
            'status' => ['required'],
            'date_disposed' => ['nullable', 'date'],
            'next_adjourn_date' => ['nullable', 'date'],
        ];
    }
}
