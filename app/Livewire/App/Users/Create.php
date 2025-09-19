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

    public string $selectedRole = '';

    public string $profileType = '';

    public string $status = 'active';

    protected array $profileTypes = [
        // 'App\Models\Profiles\Acjmc' => 'ACJMC',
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
        'App\Models\Profiles\HighCourtDivision' => 'High Court Division',
        'App\Models\Profiles\MagistrateCourt' => 'Magistrate Court',
        'App\Models\Profiles\MagistrateCourtDivision' => 'Magistrate Court Division',
        'App\Models\Profiles\Naptip' => 'NAPTIP',
        'App\Models\Profiles\Ndlea' => 'NDLEA',
        'App\Models\Profiles\NonCustodial' => 'Non Custodial',
        'App\Models\Profiles\PlaceOfDetention' => 'Place of Detention',
        'App\Models\Profiles\Police' => 'Police',
        'App\Models\Profiles\TacticalDivision' => 'Tactical Division',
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
            'selectedRole' => 'required|exists:roles,name',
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

        // Assign the role
        $user->assignRole($this->selectedRole);

        flash()->success('User created successfully.');
        $this->dispatch('user-created');
        $this->reset();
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
