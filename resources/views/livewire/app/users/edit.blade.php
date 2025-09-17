<div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-lg bg-white shadow-xl">
    @if ($user)
        <div class="flex items-center justify-between border-b border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">Edit User: {{ $user->profile?->fullname() ?? $user->email }}
            </h3>
            <button @click="$wire.dispatch('user-updated')"
                    type="button"
                    class="text-gray-400 hover:text-gray-500">
                <svg class="h-6 w-6"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form wire:submit="update"
              class="space-y-6 p-6">
            <!-- Account Information -->
            <div class="space-y-4">
                <h4 class="text-md font-medium text-gray-900">Account Information</h4>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label for="email"
                               class="mb-1 block text-sm font-medium text-gray-700">Email Address *</label>
                        <input wire:model="email"
                               type="email"
                               id="email"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                               required>
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status"
                               class="mb-1 block text-sm font-medium text-gray-700">Status *</label>
                        <select wire:model="status"
                                id="status"
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password"
                               class="mb-1 block text-sm font-medium text-gray-700">New Password</label>
                        <input wire:model="password"
                               type="password"
                               id="password"
                               placeholder="Leave blank to keep current password"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation"
                               class="mb-1 block text-sm font-medium text-gray-700">Confirm New Password</label>
                        <input wire:model="password_confirmation"
                               type="password"
                               id="password_confirmation"
                               placeholder="Confirm new password"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        @error('password_confirmation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Profile Information -->
            <div class="space-y-4">
                <h4 class="text-md font-medium text-gray-900">Profile Information</h4>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="name"
                               class="mb-1 block text-sm font-medium text-gray-700">Full Name *</label>
                        <input wire:model="name"
                               type="text"
                               id="name"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                               required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- <div>
                        <label for="lname" class="block text-sm font-medium text-gray-700 mb-1">Last Name *</label>
                        <input wire:model="lname"
                               type="text"
                               id="lname"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                               required>
                        @error('lname') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div> --}}

                    <div>
                        <label for="phone"
                               class="mb-1 block text-sm font-medium text-gray-700">Phone Number</label>
                        <input wire:model="phone"
                               type="text"
                               id="phone"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="id_number"
                               class="mb-1 block text-sm font-medium text-gray-700">ID Number</label>
                        <input wire:model="id_number"
                               type="text"
                               id="id_number"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        @error('id_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="location"
                               class="mb-1 block text-sm font-medium text-gray-700">Location</label>
                        <input wire:model="location"
                               type="text"
                               id="location"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        @error('location')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Role Assignment -->
            <div class="space-y-4">
                <h4 class="text-md font-medium text-gray-900">Role Assignment</h4>

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">Profile Type</label>
                        <p class="rounded border bg-gray-50 p-2 text-sm text-gray-600">
                            {{ $profileTypes[$profileType] ?? 'Unknown' }}
                            <span class="text-xs text-gray-500">(Profile type cannot be changed)</span>
                        </p>
                    </div>

                    <div>
                        <x-select label="Role *"
                                  placeholder="Select a role"
                                  wire:model="selectedRole">
                            @foreach ($roles as $role)
                                <x-select.option label="{{ ucwords(str_replace('-', ' ', $role->name)) }}"
                                                 value="{{ $role->name }}" />
                            @endforeach
                        </x-select>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3 border-t border-gray-200 pt-4">
                <button type="button"
                        @click="$wire.dispatch('user-updated')"
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Cancel
                </button>
                <button type="submit"
                        wire:loading.attr="disabled"
                        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50">
                    <span wire:loading.remove
                          wire:target="update">Update User</span>
                    <span wire:loading
                          wire:target="update">Updating...</span>
                </button>
            </div>
        </form>
    @else
        <div class="p-6 text-center">
            <p class="text-gray-500">User not found.</p>
        </div>
    @endif
</div>
