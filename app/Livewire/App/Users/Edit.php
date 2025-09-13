<?php

namespace App\Livewire\App\Users;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Edit extends Component
{
    use AuthorizesRequests;

    public ?int $userId = null;

    public ?User $user = null;

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $fname = '';

    public string $lname = '';

    public string $phone = '';

    public string $id_number = '';

    public string $location = '';

    public array $selectedRoles = [];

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

    public function mount(?int $userId = null): void
    {
        $this->authorize('manage users');

        if ($userId) {
            $this->userId = $userId;
            $this->loadUser();
        }
    }

    protected function loadUser(): void
    {
        $this->user = User::with(['profile', 'roles'])->findOrFail($this->userId);

        $this->email = $this->user->email;
        $this->status = $this->user->status ?? 'active';
        $this->profileType = $this->user->profileable_type ?? '';
        $this->selectedRoles = $this->user->roles->pluck('name')->toArray();

        if ($this->user->profile) {
            $this->fname = $this->user->profile->fname ?? '';
            $this->lname = $this->user->profile->lname ?? '';
            $this->phone = $this->user->profile->phone ?? '';
            $this->id_number = $this->user->profile->id_number ?? '';
            $this->location = $this->user->profile->location ?? '';
        }
    }

    public function rules(): array
    {
        $rules = [
            'email' => 'required|email|unique:users,email,'.$this->userId,
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'id_number' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:255',
            'selectedRoles' => 'required|array|min:1',
            'selectedRoles.*' => 'exists:roles,name',
            'profileType' => 'required|in:'.implode(',', array_keys($this->profileTypes)),
            'status' => 'required|in:active,inactive',
        ];

        if (! empty($this->password)) {
            $rules['password'] = 'min:8|confirmed';
        }

        return $rules;
    }

    public function update(): void
    {
        $this->authorize('manage users');

        if (! $this->user) {
            flash()->error('User not found.');

            return;
        }

        $this->validate();

        // Update user
        $userData = [
            'email' => $this->email,
            'status' => $this->status,
        ];

        if (! empty($this->password)) {
            $userData['password'] = Hash::make($this->password);
        }

        $this->user->update($userData);

        // Update profile if profile type changed or profile data changed
        if ($this->user->profile) {
            $this->user->profile->update([
                'fname' => $this->fname,
                'lname' => $this->lname,
                'phone' => $this->phone,
                'id_number' => $this->id_number,
                'location' => $this->location,
            ]);
        }

        // Update roles
        $this->user->syncRoles($this->selectedRoles);

        flash()->success('User updated successfully.');
        $this->dispatch('user-updated');
    }

    public function render()
    {
        $roles = Role::all();

        return view('livewire.app.users.edit', [
            'roles' => $roles,
            'profileTypes' => $this->profileTypes,
        ]);
    }
}
