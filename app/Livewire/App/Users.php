<?php

namespace App\Livewire\App;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use WireUi\Traits\WireUiActions;

class Users extends Component
{
    use AuthorizesRequests, WireUiActions, WithPagination;

    public string $search = '';

    public string $roleFilter = '';

    public bool $showEditModal = false;

    public ?int $editingUserId = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'roleFilter' => ['except' => ''],
    ];

    protected $listeners = [
        'user-created' => '$refresh',
        'user-updated' => 'userUpdated',
    ];

    public function mount(): void
    {
        $this->authorize('manage users');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    public function editUser(int $userId): void
    {
        $this->editingUserId = $userId;
        $this->showEditModal = true;
    }

    public function userUpdated(): void
    {
        $this->showEditModal = false;
        $this->editingUserId = null;
        $this->dispatch('$refresh');
    }

    public function deleteUser(int $userId): void
    {
        $this->authorize('manage users');

        $user = User::findOrFail($userId);

        // Prevent deleting yourself
        if ($user->id === Auth::id()) {
            $this->notification()->error(
                'Access Denied',
                'You cannot delete your own account.'
            );

            return;
        }

        $user->delete();

        $this->notification()->success(
            'User Deleted',
            'User account has been permanently deleted.'
        );
    }

    public function render()
    {
        $query = User::with(['profile', 'roles'])
            ->when($this->search, function ($query) {
                $query->where('email', 'like', '%' . $this->search . '%')
                    ->orWhereHasMorph('profile', '*', function ($query) {
                        $query->where('name', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->roleFilter, function ($query) {
                $query->whereHas('roles', function ($query) {
                    $query->where('name', $this->roleFilter);
                });
            });

        $users = $query->paginate(15);
        $roles = Role::all();

        return view('livewire.app.users', [
            'users' => $users,
            'roles' => $roles,
        ]);
    }
}
