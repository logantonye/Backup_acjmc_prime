<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6">
        <div class="relative h-max bg-white shadow md:col-span-2">
            <div class="border-b-2 border-gray-300 p-4">
                <div class="flex items-center justify-between">
                    <h3>Blog Posts</h3>
                    <a href="{{ route('app.blog.create') }}"
                       wire:navigate
                       class="flex items-center gap-2 rounded bg-blue-950 px-4 py-2 text-white font-semibold hover:bg-blue-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span class="hidden md:inline">New Post</span>
                    </a>
                </div>

                <div class="mt-4 flex flex-col gap-4 md:flex-row md:justify-between">
                    <div class="relative w-full md:w-96">
                        <input type="text"
                               wire:model.live="search"
                               class="w-full rounded border-2 p-2 pr-10"
                               placeholder="Search posts...">
                        <div class="absolute right-0 top-0 flex h-full items-center pr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 text-gray-400">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button wire:click="$set('statusFilter', 'all')"
                                class="rounded px-4 py-2 {{ $statusFilter === 'all' ? 'bg-blue-950 text-white' : 'bg-gray-200' }}">
                            All
                        </button>
                        <button wire:click="$set('statusFilter', 'published')"
                                class="rounded px-4 py-2 {{ $statusFilter === 'published' ? 'bg-blue-950 text-white' : 'bg-gray-200' }}">
                            Published
                        </button>
                        <button wire:click="$set('statusFilter', 'draft')"
                                class="rounded px-4 py-2 {{ $statusFilter === 'draft' ? 'bg-blue-950 text-white' : 'bg-gray-200' }}">
                            Draft
                        </button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b-2 border-gray-300 bg-gray-50">
                        <tr>
                            <th class="p-4 text-left">Title</th>
                            <th class="p-4 text-left">Author</th>
                            <th class="p-4 text-left">Status</th>
                            <th class="p-4 text-left">Published Date</th>
                            <th class="p-4 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="p-4">
                                    <div class="font-medium">{{ $post->title }}</div>
                                    <div class="text-sm text-gray-500">{{ Str::limit(strip_tags($post->content), 100) }}</div>
                                </td>
                                <td class="p-4">{{ $post->user->name ?? 'Unknown' }}</td>
                                <td class="p-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $post->published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $post->published ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="p-4">{{ $post->published_at ? $post->published_at->format('M d, Y') : 'N/A' }}</td>
                                <td class="p-4">
                                    <div class="flex gap-2">
                                        <a href="{{ route('app.blog.edit', $post->id) }}"
                                           wire:navigate
                                           class="text-blue-600 hover:text-blue-800"
                                           title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                        </a>
                                        <button wire:click="togglePublished({{ $post->id }})"
                                                class="text-green-600 hover:text-green-800"
                                                title="{{ $post->published ? 'Unpublish' : 'Publish' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                        </button>
                                        <button wire:click="deletePost({{ $post->id }})"
                                                wire:confirm="Are you sure you want to delete this post?"
                                                class="text-red-600 hover:text-red-800"
                                                title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-500">
                                    No blog posts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($posts->hasPages())
                <div class="border-t-2 border-gray-300 p-4">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
