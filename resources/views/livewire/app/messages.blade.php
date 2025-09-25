    <div>
        <div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">

            <!-- Chat Layout -->
            <div class="flex-1 overflow-hidden rounded-lg bg-white shadow">
                <div class="flex h-full">
                    <!-- Users List - Full width on mobile, sidebar on desktop -->
                    <div class="{{ $selectedProfileId ? 'hidden md:flex' : 'flex' }} flex w-full flex-col border-r border-gray-200 md:w-1/3 lg:w-1/4"
                         style="height: calc(100vh - 200px);">

                        <!-- Fixed Search Bar at top of users list -->
                        <div class="border-b border-gray-200 bg-white p-4">
                            <div class="relative w-full">
                                <input type="text"
                                       wire:model.live.debounce.300ms="search"
                                       class="w-full rounded-lg border-2 border-gray-300 px-4 py-2 pr-10 focus:border-blue-900 focus:outline-none"
                                       placeholder="Search users..."
                                       value="">
                                <div class="absolute right-3 top-0 flex h-full items-center">
                                    <div wire:loading
                                         wire:target="search"
                                         class="animate-spin">
                                        <svg class="h-5 w-5 text-blue-500"
                                             xmlns="http://www.w3.org/2000/svg"
                                             fill="none"
                                             viewBox="0 0 24 24">
                                            <circle class="opacity-25"
                                                    cx="12"
                                                    cy="12"
                                                    r="10"
                                                    stroke="currentColor"
                                                    stroke-width="4"></circle>
                                            <path class="opacity-75"
                                                  fill="currentColor"
                                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                    </div>
                                    <svg wire:loading.remove
                                         wire:target="search"
                                         xmlns="http://www.w3.org/2000/svg"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke-width="1.5"
                                         stroke="currentColor"
                                         class="h-5 w-5 text-gray-400">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Scrollable Users List -->
                        <div class="flex-1 overflow-y-auto">
                            @forelse ($this->profiles as $user)
                                @php
                                    $lastMessage = $user->lastMessage;
                                    $isSelected =
                                        $selectedProfileId === $user->profileable_id &&
                                        $selectedProfileType === $user->profileable_type;
                                @endphp
                                <div wire:click="selectProfile({{ $user->profileable_id }}, {{ json_encode($user->profileable_type) }})"
                                     class="{{ $isSelected ? 'bg-blue-50 border-l-4 border-l-blue-500' : '' }} cursor-pointer border-b border-gray-100 p-4 transition-colors duration-200 hover:bg-gray-50">
                                    <div class="flex items-center space-x-3">
                                        <!-- Profile Avatar -->
                                        <div class="flex-shrink-0">
                                            <div
                                                 class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-500 text-lg font-semibold text-white">
                                                {{ strtoupper(substr($user->profile->fullName() ?? 'U', 0, 1)) }}
                                            </div>
                                            <!-- Online indicator (optional) -->
                                            <div
                                                 class="-mt-2 ml-9 h-3 w-3 rounded-full border-2 border-white bg-green-400">
                                            </div>
                                        </div>

                                        <!-- User Info -->
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between">
                                                <p class="truncate text-sm font-semibold text-gray-900">
                                                    {{ $user->profile->fullName() ?? 'Unknown User' }}
                                                </p>
                                                @if ($lastMessage)
                                                    <p class="text-xs text-gray-500">
                                                        {{ $lastMessage->created_at->diffForHumans() }}
                                                    </p>
                                                @endif
                                            </div>

                                            <!-- Role/Type -->
                                            <p class="text-xs capitalize text-gray-500">
                                                {{ split_by_capitals(Str::of($user->profileable_type)->explode('\\')->last()) }}
                                            </p>

                                            <!-- Last Message Preview -->
                                            @if ($lastMessage)
                                                <p class="mt-1 truncate text-sm text-gray-600">
                                                    {{ Str::limit($lastMessage->content, 30) }}
                                                </p>
                                            @else
                                                <p class="mt-1 text-sm italic text-gray-400">
                                                    No messages yet
                                                </p>
                                            @endif
                                        </div>

                                        <!-- Unread indicator -->
                                        <div class="flex-shrink-0">
                                            @if ($user->unreadCount > 0)
                                                <div
                                                     class="flex h-5 w-5 items-center justify-center rounded-full bg-blue-500 text-xs font-bold text-white">
                                                    {{ $user->unreadCount > 9 ? '9+' : $user->unreadCount }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400"
                                         xmlns="http://www.w3.org/2000/svg"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke-width="1.5"
                                         stroke="currentColor">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-semibold text-gray-900">No users found</h3>
                                    <p class="mt-1 text-sm text-gray-500">
                                        @if ($search)
                                            No users match your search criteria.
                                        @else
                                            You don't have access to message any users yet.
                                        @endif
                                    </p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Chat Area -->
                    <div class="{{ $selectedProfileId ? 'block' : 'hidden md:block' }} flex-1">
                        @if ($selectedProfileId && $this->selectedUser)
                            <!-- Chat Header -->
                            <div class="flex items-center justify-between border-b border-gray-200 bg-white p-4">
                                <div class="flex items-center space-x-3">
                                    <!-- Back button for mobile -->
                                    <button wire:click="selectProfile(null, null)"
                                            class="rounded-full p-1 hover:bg-gray-200 md:hidden">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke-width="1.5"
                                             stroke="currentColor"
                                             class="h-6 w-6">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M15.75 19.5 8.25 12l7.5-7.5" />
                                        </svg>
                                    </button>

                                    <div
                                         class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-500 font-semibold text-white">
                                        {{ strtoupper(substr($this->selectedUser->profile->fullName() ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">
                                            {{ $this->selectedUser->profile->fullName() ?? 'Unknown User' }}
                                        </h3>
                                        <p class="text-sm capitalize text-gray-500">
                                            {{ split_by_capitals(Str::of($this->selectedUser->profileable_type)->explode('\\')->last()) }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Chat actions -->
                                <div class="flex items-center space-x-2">
                                    <button class="rounded-full p-2 text-gray-600 hover:bg-gray-200">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke-width="1.5"
                                             stroke="currentColor"
                                             class="h-5 w-5">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Messages Area -->
                            <div class="flex-1 space-y-4 overflow-y-auto bg-gray-50 p-4"
                                 style="height: calc(100vh - 220px);"
                                 id="messages-container">
                                @forelse ($messages as $message)
                                    @php
                                        $message = (object) $message; // Convert array to object for easier access
                                        $isSentByCurrentUser =
                                            $message->sender_id == Auth::user()->profileable_id &&
                                            $message->sender_type == Auth::user()->profileable_type;
                                    @endphp

                                    <div class="{{ $isSentByCurrentUser ? 'justify-end' : 'justify-start' }} flex">
                                        <div
                                             class="{{ $isSentByCurrentUser ? 'bg-blue-500 text-white' : 'bg-white text-gray-800' }} max-w-xs rounded-lg px-4 py-2 shadow lg:max-w-md">
                                            <p class="text-sm">{{ $message->content }}</p>
                                            <div class="mt-1 flex items-center justify-between">
                                                <p
                                                   class="{{ $isSentByCurrentUser ? 'text-blue-100' : 'text-gray-500' }} text-xs">
                                                    {{ \Carbon\Carbon::parse($message->created_at)->format('g:i A') }}
                                                </p>
                                                @if ($isSentByCurrentUser)
                                                    <!-- Read Receipt for sent messages -->
                                                    <div class="ml-2 flex items-center">
                                                        @if (isset($message->is_read) && $message->is_read)
                                                            <!-- Read (double check) -->
                                                            <svg class="h-3 w-3 text-blue-200"
                                                                 fill="currentColor"
                                                                 viewBox="0 0 20 20"
                                                                 xmlns="http://www.w3.org/2000/svg"
                                                                 title="Read">
                                                                <path fill-rule="evenodd"
                                                                      d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                      clip-rule="evenodd"></path>
                                                            </svg>
                                                            <svg class="-ml-1 h-3 w-3 text-blue-200"
                                                                 fill="currentColor"
                                                                 viewBox="0 0 20 20"
                                                                 xmlns="http://www.w3.org/2000/svg"
                                                                 title="Read">
                                                                <path fill-rule="evenodd"
                                                                      d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                      clip-rule="evenodd"></path>
                                                            </svg>
                                                        @else
                                                            <!-- Sent (single check) -->
                                                            <svg class="h-3 w-3 text-blue-200"
                                                                 fill="currentColor"
                                                                 viewBox="0 0 20 20"
                                                                 xmlns="http://www.w3.org/2000/svg"
                                                                 title="Sent">
                                                                <path fill-rule="evenodd"
                                                                      d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                      clip-rule="evenodd"></path>
                                                            </svg>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-sm text-gray-500">
                                        Start your conversation with
                                        {{ $this->selectedUser->profile->fullName() ?? 'this user' }}
                                    </div>
                                @endforelse
                            </div>

                            <!-- Message Input -->
                            <form wire:submit="sendMessage"
                                  x-data="{ message: @entangle('newMessage') }"
                                  class="border-t border-gray-200 bg-white p-4">
                                <div class="flex items-center space-x-3">
                                    <div class="relative flex-1">
                                        <input type="text"
                                               x-model="message"
                                               placeholder="Type a message..."
                                               class="w-full rounded-full border border-gray-300 px-4 py-2 pr-12 focus:border-blue-500 focus:outline-none"
                                               maxlength="1000">
                                    </div>
                                    <button type="submit"
                                            x-bind:disabled="!message?.trim()"
                                            class="rounded-full bg-blue-500 p-2 text-white transition-colors hover:bg-blue-600 disabled:cursor-not-allowed disabled:opacity-50">
                                        <div wire:loading
                                             wire:target="sendMessage"
                                             class="animate-spin">
                                            <svg class="h-5 w-5"
                                                 xmlns="http://www.w3.org/2000/svg"
                                                 fill="none"
                                                 viewBox="0 0 24 24">
                                                <circle class="opacity-25"
                                                        cx="12"
                                                        cy="12"
                                                        r="10"
                                                        stroke="currentColor"
                                                        stroke-width="4"></circle>
                                                <path class="opacity-75"
                                                      fill="currentColor"
                                                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                </path>
                                            </svg>
                                        </div>
                                        <svg wire:loading.remove
                                             wire:target="sendMessage"
                                             xmlns="http://www.w3.org/2000/svg"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke-width="1.5"
                                             stroke="currentColor"
                                             class="h-5 w-5">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        @elseif($selectedProfileId)
                            <!-- Profile selected but not found (maybe filtered out) -->
                            <div class="flex flex-1 items-center justify-center bg-gray-50">
                                <div class="text-center">
                                    <svg class="mx-auto h-16 w-16 text-red-400"
                                         xmlns="http://www.w3.org/2000/svg"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke-width="1.5"
                                         stroke="currentColor">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                    </svg>
                                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Profile not available</h3>
                                    <p class="mt-2 text-sm text-gray-500">The selected profile is no longer available
                                        or
                                        you
                                        don't have permission to view it.</p>
                                    <button wire:click="selectProfile(null, null)"
                                            class="mt-4 rounded-lg bg-blue-500 px-4 py-2 text-white hover:bg-blue-600">
                                        Back to conversations
                                    </button>
                                </div>
                            </div>
                        @else
                            <!-- No chat selected state -->
                            <div class="hidden flex-1 items-center justify-center bg-gray-50 md:flex">
                                <div class="text-center">
                                    <svg class="mx-auto h-16 w-16 text-gray-400"
                                         xmlns="http://www.w3.org/2000/svg"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke-width="1.5"
                                         stroke="currentColor">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                                    </svg>
                                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Select a conversation</h3>
                                    <p class="mt-2 text-sm text-gray-500">Choose from your existing conversations or
                                        start
                                        a new
                                        one</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:init', () => {
            // Auto-scroll to bottom when messages are loaded or updated
            function scrollToBottom() {
                const container = document.getElementById('messages-container');
                if (container) {
                    setTimeout(() => {
                        container.scrollTop = container.scrollHeight;
                    }, 100);
                }
            }

            // Scroll to bottom when component loads or messages update
            Livewire.hook('message.processed', (message, component) => {
                if (component.name === 'app.messages') {
                    scrollToBottom();
                }
            });

            // Also scroll when profile is selected
            window.addEventListener('profile-selected', () => {
                scrollToBottom();
            });

            // Clear input on successful send and scroll for new messages
            window.addEventListener('message-sent', () => {
                scrollToBottom();
            });

            // Scroll when new message is received
            window.addEventListener('message-received', () => {
                scrollToBottom();
            });

            // Subscribe to WebSocket channels for the current user
            if (window.Echo && @auth) {
                const currentProfileType = '{{ Auth::user()->profileable_type }}';
                const currentProfileId = '{{ Auth::user()->profileable_id }}';
                const channelName = `messages.${currentProfileType}.${currentProfileId}`;
                
                window.Echo.private(channelName)
                    .listen('.message.sent', (e) => {
                        // Only handle if it's not from the current user (to avoid duplication)
                        if (e.message.sender_id != currentProfileId || e.message.sender_type != currentProfileType) {
                            Livewire.dispatch('messageReceived', e);
                        }
                    });
            }
            @endauth
        });

        // Handle Enter key to send message
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.target.matches('input[wire\\:model="newMessage"]')) {
                e.preventDefault();
                if (e.target.value.trim()) {
                    @this.sendMessage();
                }
            }
        });
    </script>
