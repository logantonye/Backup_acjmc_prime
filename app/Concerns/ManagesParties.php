<?php

namespace App\Concerns;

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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use RuntimeException;

trait ManagesParties
{
    public array $parties = [];

    public ?string $selectedAgencyKey = null;

    public array $agencyParties = [];

    public array $complainantForm = [];

    public array $complainantParties = [];

    public array $defendantForm = [];

    public array $defendantParties = [];

    public ?string $prosecutingAgencySelection = null;

    public string $prosecutingAgencyDivision = '';

    public array $prosecutingAgencyParties = [];

    public array $victimForm = [];

    public array $victimParties = [];

    protected ?int $prosecutorCategoryId = null;

    protected ?int $complainantCategoryId = null;

    protected ?int $defendantCategoryId = null;

    protected ?int $nominalComplainantCategoryId = null;

    protected function initializePartyManagement(): void
    {
        $this->ensurePartyCategoriesLoaded();

        $this->complainantForm = $this->defaultComplainantForm();
        $this->defendantForm = $this->defaultDefendantForm();
        $this->victimForm = $this->defaultVictimForm();

        $this->rebuildPartyAssignments();
    }

    protected function ensurePartyCategoriesLoaded(): void
    {
        if (
            $this->prosecutorCategoryId !== null
            && $this->complainantCategoryId !== null
            && $this->defendantCategoryId !== null
            && $this->nominalComplainantCategoryId !== null
        ) {
            return;
        }

        $this->loadPartyCategoryIds();
    }

    protected function loadPartyCategoryIds(): void
    {
        $this->prosecutorCategoryId = PartyCategory::query()->where('name', 'Prosecutor')->value('id');
        $this->complainantCategoryId = PartyCategory::query()->where('name', 'Complainant')->value('id');
        $this->defendantCategoryId = PartyCategory::query()->where('name', 'Defendant')->value('id');
        $this->nominalComplainantCategoryId = PartyCategory::query()
            ->where('name', 'Nominal Complainant')
            ->value('id');

        if (! $this->prosecutorCategoryId || ! $this->complainantCategoryId || ! $this->defendantCategoryId || ! $this->nominalComplainantCategoryId) {
            throw new RuntimeException('Required party categories are not configured.');
        }
    }

    protected function syncPartiesFromLinker($parties): void
    {
        $ids = collect($parties)
            ->pluck('id')
            ->filter()
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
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

    protected function appendPartyFromBroadcast($party): void
    {
        $partyModel = Party::query()->find($party['id'] ?? null);

        if (! $partyModel) {
            return;
        }

        $this->registerParty($partyModel);
    }

    public function addAgencyComplainant(): void
    {
        $this->ensurePartyCategoriesLoaded();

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

    public function addComplainant(): void
    {
        $this->ensurePartyCategoriesLoaded();

        $validated = validator($this->complainantForm, [
            'name' => ['required', 'string', 'max:255'],
        ])->validate();

        // Enforce only one complainant: remove existing complainant-category parties
        $existing = collect($this->parties)
            ->filter(fn($p) => isset($p['party_category_id']) && (int) $p['party_category_id'] === $this->complainantCategoryId)
            ->pluck('id')
            ->filter()
            ->all();

        foreach ($existing as $id) {
            $this->removePartyById((int) $id);
        }

        $division = Str::title($validated['name']);

        $party = Auth::user()->profile->parties()->create([
            'party_category_id' => $this->complainantCategoryId,
            'partyable_type' => null,
            'partyable_id' => null,
            'division' => $division,
            'prosecutor' => null,
        ]);

        $this->registerParty($party);

        $this->complainantForm = $this->defaultComplainantForm();
    }

    public function addProsecutingAgency(): void
    {
        $this->ensurePartyCategoriesLoaded();
        // Support selecting an existing division or specifying an "Other" division name.
        if ($this->prosecutingAgencySelection === '__other__') {
            $validated = validator(['prosecutingAgencyDivision' => $this->prosecutingAgencyDivision], [
                'prosecutingAgencyDivision' => ['required', 'string', 'max:255'],
            ])->validate();

            $party = Auth::user()->profile->parties()->firstOrCreate(
                [
                    'party_category_id' => $this->prosecutorCategoryId,
                    'partyable_type' => null,
                    'partyable_id' => null,
                    'division' => Str::title($validated['prosecutingAgencyDivision']),
                ],
                [
                    'prosecutor' => null,
                ]
            );

            $this->registerParty($party);

            $this->prosecutingAgencySelection = null;
            $this->prosecutingAgencyDivision = '';

            return;
        }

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
        $this->ensurePartyCategoriesLoaded();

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
        $this->ensurePartyCategoriesLoaded();

        $validated = validator($this->victimForm, [
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
        ])->validate();

        $party = Auth::user()->profile->parties()->create([
            'party_category_id' => $this->nominalComplainantCategoryId,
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

    protected function registerParty(Party $party): void
    {
        $this->ensurePartyCategoriesLoaded();

        $exists = collect($this->parties)->contains(fn($item) => (int) ($item['id'] ?? 0) === $party->id);

        if (! $exists) {
            $this->parties[] = $this->formatPartyForState($party);
        }

        $this->rebuildPartyAssignments();

        $this->dispatch('parties-updated', $this->parties);
    }

    protected function rebuildPartyAssignments(): void
    {
        $this->ensurePartyCategoriesLoaded();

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
        $this->complainantParties = [];
        $this->defendantParties = [];
        $this->prosecutingAgencyParties = [];
        $this->victimParties = [];

        foreach ($this->parties as $party) {
            $categoryId = isset($party['party_category_id']) ? (int) $party['party_category_id'] : null;

            if ($categoryId === $this->complainantCategoryId) {
                if (empty($this->complainantParties)) {
                    $this->complainantParties[$party['id']] = $party;
                }

                continue;
            }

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

            if ($categoryId === $this->nominalComplainantCategoryId) {
                $this->victimParties[$party['id']] = $party;
            }
        }

        // Ensure backwards compatibility for legacy prosecutor-only complainants
        if (empty($this->complainantParties)) {
            $combined = array_merge($this->agencyParties ?? [], $this->prosecutingAgencyParties ?? []);

            if (! empty($combined)) {
                $first = reset($combined);
                $this->complainantParties = [$first['id'] => $first];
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
        $this->ensurePartyCategoriesLoaded();

        $categoryId = isset($party['party_category_id']) ? (int) $party['party_category_id'] : null;

        if ($categoryId === $this->complainantCategoryId) {
            return 'Complainant';
        }

        if ($categoryId === $this->prosecutorCategoryId) {
            return empty($party['division']) ? 'Complainant' : 'Prosecuting Agency';
        }

        if ($categoryId === $this->defendantCategoryId) {
            return 'Defendant';
        }

        if ($categoryId === $this->nominalComplainantCategoryId) {
            return 'Nominal Complainant';
        }

        return 'Party';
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

    protected function defaultComplainantForm(): array
    {
        return [
            'name' => '',
        ];
    }
}
