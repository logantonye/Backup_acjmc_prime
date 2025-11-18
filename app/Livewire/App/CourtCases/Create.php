<?php

namespace App\Livewire\App\CourtCases;

use App\Concerns\ValidatesDateInputs;
use App\Models\BailStatus;
use App\Models\CaseStatus;
use App\Models\CourtCaseCategory;
use App\Models\DetentionCenter;
use App\Models\Party;
use App\Models\PartyCategory;
use App\Models\Profiles\CivilDefence;
use App\Models\Profiles\Commissioner;
use App\Models\Profiles\Dss;
use App\Models\Profiles\Efcc;
use App\Models\Profiles\Naptip;
use App\Models\Profiles\Ndlea;
use App\Models\Profiles\Police;
use App\Models\Profiles\TacticalDivision;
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

    public $judge_name;

    public $court_name;

    public $court_number;

    public $judicial_division;

    public $quarter;

    public $charge_number;

    public array $parties = [];

    public ?string $selectedAgencyKey = null;

    public array $agencyParties = [];

    public array $defendantForm = [];

    public array $defendantParties = [];

    public ?string $prosecutingAgencySelection = null;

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
            $this->redirect(route('case.court.detail', ['id' => $case->id]), navigate: true);
        } catch (\Throwable $th) {
            flash()->error($th->getMessage());
        }
    }

    public function addAgencyComplainant(): void
    {
        $options = $this->lawEnforcementAgencies();

        if (empty($options)) {
            $this->addError('selectedAgencyKey', 'No law enforcement agencies are available to select.');

            return;
        }

        $this->validate([
            'selectedAgencyKey' => ['required', Rule::in(array_keys($options))],
        ]);

        $option = $options[$this->selectedAgencyKey] ?? null;

        if (! $option) {
            $this->addError('selectedAgencyKey', 'Selected agency is no longer available.');

            return;
        }

        $profile = ($option['model'])::query()->find($option['record_id']);

        if (! $profile) {
            $this->addError('selectedAgencyKey', 'Selected agency was removed.');

            return;
        }

        $party = Auth::user()->profile->parties()->firstOrCreate(
            [
                'party_category_id' => $this->prosecutorCategoryId,
                'partyable_type' => $option['model'],
                'partyable_id' => $profile->id,
                'division' => null,
            ],
            [
                'prosecutor' => $option['label'],
            ],
        );

        $this->registerParty($party);

        $this->selectedAgencyKey = null;
    }

    public function addProsecutingAgency(): void
    {
        $options = $this->prosecutingAgencies();

        if (empty($options)) {
            $this->addError('prosecutingAgencySelection', 'No prosecuting divisions are configured.');

            return;
        }

        $this->validate([
            'prosecutingAgencySelection' => ['required', Rule::in(array_keys($options))],
        ]);

        $option = $options[$this->prosecutingAgencySelection] ?? null;

        if (! $option) {
            $this->addError('prosecutingAgencySelection', 'Selected division is no longer available.');

            return;
        }

        $profile = ($option['model'])::query()->find($option['record_id']);

        if (! $profile) {
            $this->addError('prosecutingAgencySelection', 'Selected division was removed.');

            return;
        }

        $party = Auth::user()->profile->parties()->firstOrCreate(
            [
                'party_category_id' => $this->prosecutorCategoryId,
                'partyable_type' => $option['model'],
                'partyable_id' => $profile->id,
                'division' => $option['division'] ?? $option['label'],
            ],
            [
                'prosecutor' => $option['agency'] ?? $option['label'],
            ],
        );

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
        return $this->makeAgencyOptions(
            $this->complainantAgencySources(),
            function ($record, array $meta, string $model, string $key) {
                $label = $this->normalizeProfileName($record, $meta);

                return [
                    'key' => $key,
                    'label' => $label,
                    'type' => $meta['label'],
                    'location' => $record->location,
                    'model' => $model,
                    'record_id' => $record->id,
                ];
            }
        );
    }

    #[Computed]
    public function prosecutingAgencies(): array
    {
        return $this->makeAgencyOptions(
            $this->prosecutingAgencySources(),
            function ($record, array $meta, string $model, string $key) {
                $divisionLabel = $this->normalizeProfileName($record, $meta);

                return [
                    'key' => $key,
                    'label' => $divisionLabel,
                    'agency' => $meta['parent_label'] ?? $meta['label'],
                    'location' => $record->location,
                    'division' => $divisionLabel,
                    'model' => $model,
                    'record_id' => $record->id,
                ];
            }
        );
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
            return 'Nominal Complainant';
        }

        return 'Party';
    }

    protected function makeAgencyOptions(array $sources, callable $formatter): array
    {
        return collect($sources)
            ->flatMap(function (array $meta, string $model) use ($formatter) {
                return $model::query()
                    ->select(['id', 'name', 'location'])
                    ->orderBy('name')
                    ->get()
                    ->map(function ($record) use ($formatter, $meta, $model) {
                        $key = $this->formatSelectionKey($model, $record->id);

                        $option = $formatter($record, $meta, $model, $key);

                        $option['key'] = $option['key'] ?? $key;

                        return $option;
                    });
            })
            ->sortBy(fn($option) => $option['label'])
            ->mapWithKeys(fn($option) => [$option['key'] => $option])
            ->all();
    }

    protected function formatSelectionKey(string $model, int $recordId): string
    {
        return base64_encode($model . '|' . $recordId);
    }

    protected function normalizeProfileName($record, array $meta): string
    {
        $name = '';

        if (method_exists($record, 'fullName')) {
            $name = trim((string) $record->fullName());
        }

        if ($name === '') {
            $name = trim((string) ($record->name ?? ''));
        }

        if ($name === '') {
            $name = $meta['label'] ?? class_basename($record);
        }

        return $name;
    }

    protected function complainantAgencySources(): array
    {
        return [
            Police::class => ['label' => 'Nigeria Police Force'],
            Commissioner::class => ['label' => 'Commissioner of Police'],
            Efcc::class => ['label' => 'Economic and Financial Crimes Commission'],
            Ndlea::class => ['label' => 'National Drug Law Enforcement Agency'],
            Naptip::class => ['label' => 'National Agency for the Prohibition of Trafficking in Persons'],
            Dss::class => ['label' => 'Department of State Services'],
            CivilDefence::class => ['label' => 'Nigeria Security and Civil Defence Corps'],
            TacticalDivision::class => [
                'label' => 'Tactical Division',
                'parent_label' => 'Nigeria Police Force',
            ],
        ];
    }

    protected function prosecutingAgencySources(): array
    {
        return [
            TacticalDivision::class => [
                'label' => 'Tactical Division',
                'parent_label' => 'Nigeria Police Force',
            ],
            Police::class => [
                'label' => 'Police Division',
                'parent_label' => 'Nigeria Police Force',
            ],
            Efcc::class => ['label' => 'Economic and Financial Crimes Commission'],
            Ndlea::class => ['label' => 'National Drug Law Enforcement Agency'],
            Naptip::class => ['label' => 'National Agency for the Prohibition of Trafficking in Persons'],
            Dss::class => ['label' => 'Department of State Services'],
            CivilDefence::class => ['label' => 'Nigeria Security and Civil Defence Corps'],
            Commissioner::class => ['label' => 'Commissioner of Police'],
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
