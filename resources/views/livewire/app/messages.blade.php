<div>
    <div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
        <!-- Header -->
        <div class="bg-white shadow rounded-lg">
            <div class="border-b-2 p-4">
                <div class="flex flex-wrap gap-4 items-center justify-between mb-4">
                    <div class="flex justify-between items-center w-full md:w-max">
                        <h3 class="text-xl font-semibold text-gray-800">Messages</h3>
                        <button class="bg-blue-950 md:hidden p-2 rounded-full text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="h-6 w-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="relative w-full">
                    <input type="text" wire:model.live.debounce.300ms="search"
                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 pr-10 focus:outline-none focus:border-blue-900"
                        placeholder="Search users..." value="">
                    <div class="absolute top-0 right-3 h-full flex items-center">
                        <div wire:loading wire:target="search" class="animate-spin">
                            <svg class="h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                        </div>
                        <svg wire:loading.remove wire:target="search" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5 text-gray-400">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chat Layout -->
        <div class="flex-1 bg-white shadow rounded-lg overflow-hidden">
            <div class="flex h-full">
                <!-- Users List - Full width on mobile, sidebar on desktop -->
                <div
                    class="w-full md:w-1/3 lg:w-1/4 border-r border-gray-200 max-h-screen overflow-y-scroll {{ $selectedProfileId ? 'hidden md:block' : 'block' }}">
                    <div class="h-full overflow-y-auto">
                        @forelse ($this->profiles as $user)
                        @php
                        $lastMessage = $user->lastMessage;
                        $isSelected = $selectedProfileId === $user->profileable_id && $selectedProfileType ===
                        $user->profileable_type;
                        @endphp
                        <div wire:click="selectProfile({{ $user->profileable_id }}, {{ json_encode($user->profileable_type) }})"
                            class="p-4 border-b border-gray-100 hover:bg-gray-50 cursor-pointer transition-colors duration-200 {{ $isSelected ? 'bg-blue-50 border-l-4 border-l-blue-500' : '' }}">
                            <div class="flex items-center space-x-3">
                                <!-- Profile Avatar -->
                                <div class="flex-shrink-0">
                                    <div
                                        class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-semibold text-lg">
                                        {{ strtoupper(substr($user->profile->fullName() ?? 'U', 0, 1)) }}
                                    </div>
                                    <!-- Online indicator (optional) -->
                                    <div class="w-3 h-3 bg-green-400 border-2 border-white rounded-full -mt-2 ml-9">
                                    </div>
                                </div>

                                <!-- User Info -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-semibold text-gray-900 truncate">
                                            {{ $user->profile->fullName() ?? 'Unknown User' }}
                                        </p>
                                        @if($lastMessage)
                                        <p class="text-xs text-gray-500">
                                            {{ $lastMessage->created_at->diffForHumans() }}
                                        </p>
                                        @endif
                                    </div>

                                    <!-- Role/Type -->
                                    <p class="text-xs text-gray-500 capitalize">
                                        {{ str_replace('App\\Models\\Profiles\\', '', $user->profileable_type) }}
                                    </p>

                                    <!-- Last Message Preview -->
                                    @if($lastMessage)
                                    <p class="text-sm text-gray-600 truncate mt-1">
                                        {{ Str::limit($lastMessage->content, 30) }}
                                    </p>
                                    @else
                                    <p class="text-sm text-gray-400 italic mt-1">
                                        No messages yet
                                    </p>
                                    @endif
                                </div>

                                <!-- Unread indicator (optional) -->
                                <div class="flex-shrink-0">
                                    <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="p-8 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-semibold text-gray-900">No users found</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                @if($search)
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
                <div class="flex-1 {{ $selectedProfileId ? 'block' : 'hidden md:block' }}">
                    @if($selectedProfileId && $this->selectedUser)
                    <!-- Chat Header -->
                    <div class="flex items-center justify-between p-4 border-b border-gray-200 bg-gray-50">
                        <div class="flex items-center space-x-3">
                            <!-- Back button for mobile -->
                            <button wire:click="selectProfile(null, null)"
                                class="md:hidden p-1 rounded-full hover:bg-gray-200">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 19.5 8.25 12l7.5-7.5" />
                                </svg>
                            </button>

                            <div
                                class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-semibold">
                                {{ strtoupper(substr($this->selectedUser->profile->fullName() ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $this->selectedUser->profile->fullName() ??
                                    'Unknown User' }}</h3>
                                <p class="text-sm text-gray-500 capitalize">{{ str_replace('App\\Models\\Profiles\\',
                                    '', $this->selectedUser->profileable_type) }}</p>
                            </div>
                        </div>

                        <!-- Chat actions -->
                        <div class="flex items-center space-x-2">
                            {{-- <button class="p-2 rounded-full hover:bg-gray-200 text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                </svg>
                            </button> --}}
                            <button class="p-2 rounded-full hover:bg-gray-200 text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Messages Area -->
                    <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50" style="height: calc(100vh - 300px);">
                        <!-- Message bubbles will go here -->
                        <div class="text-center text-gray-500 text-sm">
                            Start your conversation with {{ $this->selectedUser->profile->fullName() ?? 'this user' }}
                        </div>
                    </div>

                    <!-- Message Input -->
                    <div class="border-t border-gray-200 p-4 bg-white">
                        <div class="flex items-center space-x-3">
                            {{-- <button class="p-2 rounded-full hover:bg-gray-100 text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                                </svg>
                            </button> --}}
                            <div class="flex-1 relative">
                                <input type="text" placeholder="Type a message..."
                                    class="w-full border border-gray-300 rounded-full px-4 py-2 pr-12 focus:outline-none focus:border-blue-500">
                                {{-- <button
                                    class="absolute right-2 top-1/2 transform -translate-y-1/2 p-1 rounded-full hover:bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-gray-600">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.182 15.182a4.5 4.5 0 0 1-6.364 0M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z" />
                                    </svg>
                                </button> --}}
                            </div>
                            <button class="bg-blue-500 text-white p-2 rounded-full hover:bg-blue-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    @elseif($selectedProfileId)
                    <!-- Profile selected but not found (maybe filtered out) -->
                    <div class="flex-1 items-center justify-center bg-gray-50 flex">
                        <div class="text-center">
                            <svg class="mx-auto h-16 w-16 text-red-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                            <h3 class="mt-4 text-lg font-semibold text-gray-900">Profile not available</h3>
                            <p class="mt-2 text-sm text-gray-500">The selected profile is no longer available or you
                                don't have permission to view it.</p>
                            <button wire:click="selectProfile(null, null)"
                                class="mt-4 bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                                Back to conversations
                            </button>
                        </div>
                    </div>
                    @else
                    <!-- No chat selected state -->
                    <div class="hidden md:flex flex-1 items-center justify-center bg-gray-50">
                        <div class="text-center">
                            <svg class="mx-auto h-16 w-16 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                            </svg>
                            <h3 class="mt-4 text-lg font-semibold text-gray-900">Select a conversation</h3>
                            <p class="mt-2 text-sm text-gray-500">Choose from your existing conversations or start a new
                                one</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>