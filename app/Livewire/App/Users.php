<?php

namespace App\Livewire\App;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class Users extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public string $roleFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'roleFilter' => ['except' => ''],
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

    public function deleteUser(int $userId): void
    {
        $this->authorize('manage users');

        $user = User::findOrFail($userId);

        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            flash()->error('You cannot delete your own account.');

            return;
        }

        $user->delete();
        flash()->success('User deleted successfully.');
    }

    public function render()
    {
        $query = User::with(['profile', 'roles'])
            ->when($this->search, function ($query) {
                $query->where('email', 'like', '%'.$this->search.'%')
                    ->orWhereHasMorph('profile', '*', function ($query) {
                        $query->where('fname', 'like', '%'.$this->search.'%')
                            ->orWhere('lname', 'like', '%'.$this->search.'%');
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
