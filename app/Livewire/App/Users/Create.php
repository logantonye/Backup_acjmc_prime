<?php

namespace App\Livewire\App\Users;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Create extends Component
{
    use AuthorizesRequests;

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $name = '';

    // public string $lname = '';

    public string $phone = '';

    public string $id_number = '';

    public string $location = '';

    public string $profileType = '';

    public string $status = 'active';

    protected array $profileTypes = [
        'App\Models\Profiles\Acjmc' => 'ACJMC',
        'App\Models\Profiles\AttorneyGeneral' => 'Attorney General',
        'App\Models\Profiles\CentralCriminalRecordRegistry' => 'Central Criminal Record Registry',
        'App\Models\Profiles\ChiefJudge' => 'Chief Judge',
        'App\Models\Profiles\ChiefRegistrar' => 'Chief Registrar',
        'App\Models\Profiles\CivilDefence' => 'Civil Defence',
        'App\Models\Profiles\Commissioner' => 'Commissioner',
        'App\Models\Profiles\Custodial' => 'Custodial',
        'App\Models\Profiles\Dpp' => 'DPP',
        'App\Models\Profiles\Dss' => 'DSS',
        'App\Models\Profiles\Efcc' => 'EFCC',
        'App\Models\Profiles\HighCourt' => 'High Court',
        'App\Models\Profiles\HighCourtFamilyCourt' => 'High Court Family Court',
        'App\Models\Profiles\MagistrateCourt' => 'Magistrate Court',
        'App\Models\Profiles\MagistrateFamilyCourt' => 'Magistrate Family Court',
        'App\Models\Profiles\Naptip' => 'NAPTIP',
        'App\Models\Profiles\Ndlea' => 'NDLEA',
        'App\Models\Profiles\NonCustodial' => 'Non Custodial',
        'App\Models\Profiles\PlaceOfDetention' => 'Place of Detention',
        'App\Models\Profiles\Police' => 'Police',
        'App\Models\Profiles\TacticalDivision' => 'Tactical Division',
    ];

    /**
     * Profile type to role mapping based on database seeder patterns.
     * This ensures that the correct role is automatically assigned based on the selected profile type,
     * preventing role-profile mismatches that could cause permission issues.
     */
    protected array $profileToRoleMapping = [
        'App\Models\Profiles\Acjmc' => 'admin',
        'App\Models\Profiles\AttorneyGeneral' => 'attorney-general',
        'App\Models\Profiles\CentralCriminalRecordRegistry' => 'ccrr',
        'App\Models\Profiles\ChiefJudge' => 'chief-judge',
        'App\Models\Profiles\ChiefRegistrar' => 'chief-registrar',
        'App\Models\Profiles\CivilDefence' => 'civil-defence',
        'App\Models\Profiles\Commissioner' => 'commissioner',
        'App\Models\Profiles\Custodial' => 'custodial',
        'App\Models\Profiles\Dpp' => 'dpp',
        'App\Models\Profiles\Dss' => 'dss',
        'App\Models\Profiles\Efcc' => 'efcc',
        'App\Models\Profiles\HighCourt' => 'high-court',
        'App\Models\Profiles\HighCourtFamilyCourt' => 'high-court-division',
        'App\Models\Profiles\MagistrateCourt' => 'magistrate-court',
        'App\Models\Profiles\MagistrateFamilyCourt' => 'magistrate-court-division',
        'App\Models\Profiles\Naptip' => 'naptip',
        'App\Models\Profiles\Ndlea' => 'ndlea',
        'App\Models\Profiles\NonCustodial' => 'non-custodial',
        'App\Models\Profiles\PlaceOfDetention' => 'place-of-detention',
        'App\Models\Profiles\Police' => 'police',
        'App\Models\Profiles\TacticalDivision' => 'tactical-division',
    ];

    public function mount(): void
    {
        $this->authorize('manage users');
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'name' => 'required|string|max:255',
            // 'lname' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'id_number' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:255',
            'profileType' => 'required|in:' . implode(',', array_keys($this->profileTypes)),
            'status' => 'required|in:active,inactive',
        ];
    }

    public function create(): void
    {
        $this->authorize('manage users');

        $this->validate();

        // Create the profile first
        $profileClass = $this->profileType;
        $profile = $profileClass::create([
            'name' => $this->name,
            // 'lname' => $this->lname,
            'phone' => $this->phone,
            'id_number' => $this->id_number,
            'location' => $this->location,
        ]);

        // Create the user
        $user = User::create([
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'profileable_id' => $profile->id,
            'profileable_type' => $this->profileType,
            'status' => $this->status,
        ]);

        // Automatically assign the correct role based on profile type
        $roleName = $this->profileToRoleMapping[$this->profileType];
        $user->assignRole($roleName);

        flash()->success('User created successfully.');
        $this->dispatch('user-created');
        $this->reset();
    }

    public function getSelectedRoleNameProperty(): string
    {
        if (empty($this->profileType)) {
            return '';
        }

        $roleName = $this->profileToRoleMapping[$this->profileType] ?? '';

        return ucwords(str_replace('-', ' ', $roleName));
    }

    public function render()
    {
        $roles = Role::all();

        return view('livewire.app.users.create', [
            'roles' => $roles,
            'profileTypes' => $this->profileTypes,
        ]);
    }
}
