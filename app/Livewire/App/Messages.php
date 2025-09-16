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

    public $newMessage = '';

    public $messages = [];

    public $lastPolled = null;

    public function mount()
    {
        $this->authorize('message');
    }

    #[Computed]
    public function profiles()
    {
        $query = $this->getMessageProfilesQuery();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('profileable_type', 'like', '%'.$this->search.'%')
                    ->orWhereHas('profile', function ($subQ) {
                        $subQ->where('name', 'like', '%'.$this->search.'%');
                    });
            });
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

            // Calculate unread count for messages from this user to current user
            $user->unreadCount = $userMessages->filter(function ($message) use ($user, $currentUserProfileId, $currentUserProfileType) {
                return $message->sender_id == $user->profileable_id &&
                       $message->sender_type == $user->profileable_type &&
                       $message->receiver_id == $currentUserProfileId &&
                       $message->receiver_type == $currentUserProfileType &&
                       is_null($message->read_at);
            })->count();
        });

        // Sort users by last message timestamp (latest first)
        return $users->sortByDesc(function ($user) {
            return $user->lastMessage ? $user->lastMessage->created_at : null;
        })->values();
    }

    public function selectProfile($profileId, $profileType)
    {
        $this->selectedProfileId = $profileId;
        $this->selectedProfileType = $profileType;
        $this->loadMessages();

        // Dispatch event for JavaScript to handle scrolling
        $this->dispatch('profile-selected');
    }

    public function sendMessage()
    {
        $this->validate([
            'newMessage' => 'required|string|min:1|max:1000',
        ]);

        if (! $this->selectedProfileId || ! $this->selectedProfileType) {
            return;
        }

        $message = Message::create([
            'content' => trim($this->newMessage),
            'sender_id' => Auth::user()->profileable_id,
            'sender_type' => Auth::user()->profileable_type,
            'receiver_id' => $this->selectedProfileId,
            'receiver_type' => $this->selectedProfileType,
        ]);

        $this->newMessage = '';

        // Add the new message to the messages array with read status
        $messageArray = $message->toArray();
        $messageArray['read_at'] = $message->read_at?->toISOString();
        $messageArray['is_read'] = ! is_null($message->read_at);
        $this->messages[] = $messageArray;

        // Update lastPolled to this message's timestamp string to prevent re-fetching it
        $this->lastPolled = $message->created_at->toDateTimeString();

        // Refresh the profiles list to update last message
        $this->resetProfiles();

        // Dispatch event for JavaScript to handle scrolling
        $this->dispatch('message-sent');
    }

    public function loadMessages()
    {
        if (! $this->selectedProfileId || ! $this->selectedProfileType) {
            $this->messages = [];
            $this->lastPolled = null;

            return;
        }

        $messages = Message::where(function ($query) {
            $query->where(function ($q) {
                $q->where('sender_id', Auth::user()->profileable_id)
                    ->where('sender_type', Auth::user()->profileable_type)
                    ->where('receiver_id', $this->selectedProfileId)
                    ->where('receiver_type', $this->selectedProfileType);
            })->orWhere(function ($q) {
                $q->where('sender_id', $this->selectedProfileId)
                    ->where('sender_type', $this->selectedProfileType)
                    ->where('receiver_id', Auth::user()->profileable_id)
                    ->where('receiver_type', Auth::user()->profileable_type);
            });
        })->orderBy('created_at', 'asc')->get();

        // Convert to array while preserving read_at information
        $this->messages = $messages->map(function ($message) {
            $messageArray = $message->toArray();
            $messageArray['read_at'] = $message->read_at?->toISOString();
            $messageArray['is_read'] = ! is_null($message->read_at);

            return $messageArray;
        })->toArray();

        // Mark unread messages from the selected profile as read
        $unreadMessages = $messages->filter(function ($message) {
            return $message->sender_id == $this->selectedProfileId &&
                $message->sender_type == $this->selectedProfileType &&
                $message->receiver_id == Auth::user()->profileable_id &&
                $message->receiver_type == Auth::user()->profileable_type &&
                is_null($message->read_at);
        });

        if ($unreadMessages->count() > 0) {
            // Mark messages as read
            Message::whereIn('id', $unreadMessages->pluck('id'))
                ->update(['read_at' => now()]);

            // Update the read status in the messages array
            foreach ($this->messages as $key => $messageArray) {
                if (in_array($messageArray['id'], $unreadMessages->pluck('id')->toArray())) {
                    $this->messages[$key]['read_at'] = now()->toISOString();
                    $this->messages[$key]['is_read'] = true;
                }
            }

            // Dispatch event to update message badge
            $this->dispatch('message-read');
        }

        // Set lastPolled to the timestamp string of the most recent message
        $this->lastPolled = $messages->isNotEmpty()
            ? $messages->last()->created_at->toDateTimeString()
            : now()->toDateTimeString();
        $this->dispatch('message-sent');
    }

    public function pollMessages()
    {
        if (! $this->selectedProfileId || ! $this->selectedProfileType || ! $this->lastPolled) {
            return;
        }

        $newMessages = Message::where(function ($query) {
            $query->where(function ($q) {
                $q->where('sender_id', Auth::user()->profileable_id)
                    ->where('sender_type', Auth::user()->profileable_type)
                    ->where('receiver_id', $this->selectedProfileId)
                    ->where('receiver_type', $this->selectedProfileType);
            })->orWhere(function ($q) {
                $q->where('sender_id', $this->selectedProfileId)
                    ->where('sender_type', $this->selectedProfileType)
                    ->where('receiver_id', Auth::user()->profileable_id)
                    ->where('receiver_type', Auth::user()->profileable_type);
            });
        })->where('created_at', '>', $this->lastPolled)
            ->orderBy('created_at', 'asc')->get();

        if ($newMessages->count() > 0) {
            // Convert new messages to array format with read status
            $newMessagesArray = $newMessages->map(function ($message) {
                $messageArray = $message->toArray();
                $messageArray['read_at'] = $message->read_at?->toISOString();
                $messageArray['is_read'] = ! is_null($message->read_at);

                return $messageArray;
            })->toArray();

            $this->messages = array_merge($this->messages, $newMessagesArray);

            // Check if any of the new messages are incoming (not sent by current user)
            $incomingMessages = $newMessages->filter(function ($message) {
                return $message->sender_id == $this->selectedProfileId &&
                    $message->sender_type == $this->selectedProfileType &&
                    $message->receiver_id == Auth::user()->profileable_id &&
                    $message->receiver_type == Auth::user()->profileable_type;
            });

            // Mark incoming messages as read since the user is viewing the conversation
            if ($incomingMessages->count() > 0) {
                Message::whereIn('id', $incomingMessages->pluck('id'))
                    ->update(['read_at' => now()]);

                // Update the read status in the messages array
                foreach ($this->messages as $key => $messageArray) {
                    if (in_array($messageArray['id'], $incomingMessages->pluck('id')->toArray())) {
                        $this->messages[$key]['read_at'] = now()->toISOString();
                        $this->messages[$key]['is_read'] = true;
                    }
                }

                // Dispatch event to update message badge
                $this->dispatch('message-read');
            }

            // Update lastPolled to the timestamp string of the most recent new message
            $this->lastPolled = $newMessages->last()->created_at->toDateTimeString();

            // Refresh the profiles list to update last message
            $this->resetProfiles();
            $this->dispatch('message-sent');
        }
    }

    private function resetProfiles()
    {
        // Reset the computed property to force refresh in Livewire 3
        unset($this->profiles);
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
