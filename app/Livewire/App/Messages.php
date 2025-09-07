<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Messages extends Component
{
    use AccessControl;

    public $search = '';

    public $selectedProfileId = null;

    public $selectedProfileType = null;

    public function mount()
    {
        $this->authorize('message');
    }

    #[Computed]
    public function profiles()
    {
        $query = $this->getMessageProfilesQuery();
        if ($this->search) {
            $query->whereHas('profile', function ($q) {
                $q->where('profileable_type', 'like', '%' . $this->search . '%');
            });
        }

        return $query->with('profile')->get();
    }

    public function selectProfile($profileId, $profileType)
    {
        $this->selectedProfileId = $profileId;
        $this->selectedProfileType = $profileType;
    }

    #[Computed]
    public function selectedUser()
    {
        if (! $this->selectedProfileId || ! $this->selectedProfileType) {
            return null;
        }

        return $this->profiles->where('profileable_id', $this->selectedProfileId)
            ->where('profileable_type', $this->selectedProfileType)
            ->first();
    }

    public function getLastMessage($user)
    {
        return Message::where(function ($query) use ($user) {
            $query->where('sender_id', Auth::user()->profileable_id)
                ->where('sender_type', Auth::user()->profileable_type)
                ->where('receiver_id', $user->profileable_id)
                ->where('receiver_type', $user->profileable_type);
        })->orWhere(function ($query) use ($user) {
            $query->where('sender_id', $user->profileable_id)
                ->where('sender_type', $user->profileable_type)
                ->where('receiver_id', Auth::user()->profileable_id)
                ->where('receiver_type', Auth::user()->profileable_type);
        })->latest()->first();
    }

    public function render()
    {
        return view('livewire.app.messages');
    }
}
