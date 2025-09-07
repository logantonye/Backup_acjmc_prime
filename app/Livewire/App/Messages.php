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
            $query->where('profileable_type', 'like', '%' . $this->search . '%');
        }

        $users = $query->with('profile')->get();

        // Eager load last messages for all users at once to avoid N+1 queries
        $profileIds = $users->pluck('profileable_id')->toArray();
        $profileTypes = $users->pluck('profileable_type')->unique()->toArray();

        $currentUserProfileId = Auth::user()->profileable_id;
        $currentUserProfileType = Auth::user()->profileable_type;

        // Get all relevant messages in one query
        $messages = Message::where(function ($query) use ($profileIds, $profileTypes, $currentUserProfileId, $currentUserProfileType) {
            $query->where(function ($q) use ($currentUserProfileId, $currentUserProfileType, $profileIds, $profileTypes) {
                // Messages sent by current user to these profiles
                $q->where('sender_id', $currentUserProfileId)
                    ->where('sender_type', $currentUserProfileType)
                    ->whereIn('receiver_id', $profileIds)
                    ->whereIn('receiver_type', $profileTypes);
            })->orWhere(function ($q) use ($currentUserProfileId, $currentUserProfileType, $profileIds, $profileTypes) {
                // Messages received by current user from these profiles
                $q->whereIn('sender_id', $profileIds)
                    ->whereIn('sender_type', $profileTypes)
                    ->where('receiver_id', $currentUserProfileId)
                    ->where('receiver_type', $currentUserProfileType);
            });
        })->orderBy('created_at', 'desc')->get();

        // Group messages by conversation and attach the latest to each user
        $users->each(function ($user) use ($messages, $currentUserProfileId, $currentUserProfileType) {
            $userMessages = $messages->filter(function ($message) use ($user, $currentUserProfileId, $currentUserProfileType) {
                return ($message->sender_id == $currentUserProfileId &&
                    $message->sender_type == $currentUserProfileType &&
                    $message->receiver_id == $user->profileable_id &&
                    $message->receiver_type == $user->profileable_type) ||
                    ($message->sender_id == $user->profileable_id &&
                        $message->sender_type == $user->profileable_type &&
                        $message->receiver_id == $currentUserProfileId &&
                        $message->receiver_type == $currentUserProfileType);
            });

            $user->lastMessage = $userMessages->first(); // Already ordered by created_at desc
        });

        return $users;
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
        // Use the preloaded lastMessage if available, otherwise fall back to query
        return $user->lastMessage ?? Message::where(function ($query) use ($user) {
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
