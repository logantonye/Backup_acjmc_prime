<div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-lg bg-white shadow-xl">
    <div class="flex items-center justify-between border-b border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900">Add New User</h3>
        <button @click="showCreateModal = false"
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

    <form wire:submit="create"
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
                           class="mb-1 block text-sm font-medium text-gray-700">Password *</label>
                    <input wire:model="password"
                           type="password"
                           id="password"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                           required>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation"
                           class="mb-1 block text-sm font-medium text-gray-700">Confirm Password *</label>
                    <input wire:model="password_confirmation"
                           type="password"
                           id="password_confirmation"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                           required>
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
                <div class="col-span-2">
                    <label for="name"
                           class="mb-1 block text-sm font-medium text-gray-700">Name *</label>
                    <input wire:model="name"
                           type="text"
                           id="fname"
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

        <!-- Profile Type and Auto-Assigned Role -->
        <div class="space-y-4">
            <h4 class="text-md font-medium text-gray-900">Profile Type & Role Assignment</h4>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="profileType"
                           class="mb-1 block text-sm font-medium text-gray-700">Profile Type *</label>
                    <select wire:model.live="profileType"
                            id="profileType"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                            required>
                        <option value="">Select a profile type</option>
                        @foreach ($profileTypes as $class => $label)
                            <option value="{{ $class }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('profileType')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Assigned Role</label>
                    <div
                         class="block w-full rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900">
                        @if ($this->selectedRoleName)
                            <span
                                  class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                {{ $this->selectedRoleName }}
                            </span>
                        @else
                            <span class="text-gray-500">Select profile type to see assigned role</span>
                        @endif
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Role is automatically assigned based on profile type</p>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end space-x-3 border-t border-gray-200 pt-4">
            <button type="button"
                    @click="showCreateModal = false"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Cancel
            </button>
            <button type="submit"
                    wire:loading.attr="disabled"
                    class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50">
                <span wire:loading.remove
                      wire:target="create">Create User</span>
                <span wire:loading
                      wire:target="create">Creating...</span>
            </button>
        </div>
    </form>
</div>
