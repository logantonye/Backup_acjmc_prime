<div x-data="{ showCreateModal: false }"
     class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <!-- Header -->
    <div class="flex flex-col gap-4 bg-white p-4 shadow-sm md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-gray-900">User Management</h1>
            <p class="text-sm text-gray-600">Manage system users and their roles</p>
        </div>
        <button type="button"
                @click="showCreateModal = true"
                class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            <svg class="mr-2 h-4 w-4"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Add User
        </button>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            <div>
                <label for="search"
                       class="mb-1 block text-sm font-medium text-gray-700">Search</label>
                <input wire:model.live="search"
                       type="text"
                       id="search"
                       placeholder="Search by email or name..."
                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            </div>
            <div>
                <label for="roleFilter"
                       class="mb-1 block text-sm font-medium text-gray-700">Filter by Role</label>
                <select wire:model.live="roleFilter"
                        id="roleFilter"
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">All Roles</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}">{{ ucwords(str_replace('-', ' ', $role->name)) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="flex-1 bg-white shadow-sm">
        <div class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Profile Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($users as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <div
                                                 class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-300">
                                                <span class="text-sm font-medium text-gray-700">
                                                    {{ strtoupper(substr($user->profile?->fullname() ?? $user->email, 0, 2)) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $user->profile?->fullname() ?? 'No Name' }}
                                            </div>
                                            @if ($user->profile?->phone)
                                                <div class="text-sm text-gray-500">{{ $user->profile->phone }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">
                                    {{ $user->email }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    @if ($user->roles->count() > 0)
                                        @foreach ($user->roles as $role)
                                            <span
                                                  class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                                {{ ucwords(str_replace('-', ' ', $role->name)) }}
                                            </span>
                                        @endforeach
                                    @else
                                        <span
                                              class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800">
                                            No Role
                                        </span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ class_basename($user->profileable_type ?? 'N/A') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span
                                          class="{{ $user->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium">
                                        {{ ucfirst($user->status ?? 'active') }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium">
                                    <x-dropdown>
                                        <x-dropdown.item @click="$wire.editUser({{ $user->id }})">
                                            <div class="flex items-center">
                                                <svg class="mr-2 h-4 w-4"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                                Edit User
                                            </div>
                                        </x-dropdown.item>

                                        @if ($user->id !== auth()->id())
                                            <x-dropdown.item @click="deleteUser{{ $user->id }}"
                                                             x-data="{
                                                                 deleteUser{{ $user->id }}() {
                                                                     $wireui.confirmDialog({
                                                                         title: 'Delete User Account',
                                                                         description: 'WARNING: This action is IRREVERSIBLE and EXTREMELY DANGEROUS!\n\nIf the selected user has ANY records related to them on this platform (cases, reports, histories, files, etc.), deleting this account will cause IRREVERSIBLE DAMAGE that will BREAK THE ENTIRE APPLICATION.\n\nOnly proceed if you are absolutely certain this user has NO associated records whatsoever.\n\nAre you sure you want to permanently delete this user account?',
                                                                         icon: 'exclamation',
                                                                         iconColor: 'text-red-500',
                                                                         accept: {
                                                                             label: 'Yes, Delete Forever',
                                                                             execute: () => $wire.deleteUser({{ $user->id }})
                                                                         },
                                                                         reject: {
                                                                             label: 'Cancel'
                                                                         }
                                                                     });
                                                                 }
                                                             }"
                                                             class="text-red-600 hover:text-red-900">
                                                <div class="flex items-center">
                                                    <svg class="mr-2 h-4 w-4"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                    Delete User
                                                </div>
                                            </x-dropdown.item>
                                        @endif
                                    </x-dropdown>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"
                                    class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <svg class="mx-auto h-12 w-12 text-gray-400"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
                                            </path>
                                        </svg>
                                        <p class="mt-2 text-sm">No users found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if ($users->hasPages())
            <div class="border-t border-gray-200 bg-white px-4 py-3 sm:px-6">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Create User Modal -->
    <div x-cloak
         x-show="showCreateModal"
         x-transition.opacity.duration.200ms
         x-trap.inert.noscroll="showCreateModal"
         @keydown.esc.window="showCreateModal = false"
         @click.self="showCreateModal = false"
         @user-created.window="showCreateModal = false"
         class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
         role="dialog"
         aria-modal="true">
        <livewire:app.users.create />
    </div>

    <!-- Edit User Modal -->
    @if ($showEditModal)
        <div x-cloak
             x-show="true"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="true"
             @keydown.esc.window="$wire.set('showEditModal', false)"
             @click.self="$wire.set('showEditModal', false)"
             @user-updated.window="$wire.set('showEditModal', false)"
             class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true">
            <livewire:app.users.edit :user-id="$editingUserId"
                                     wire:key="edit-user-{{ $editingUserId }}" />
        </div>
    @endif
</div>
