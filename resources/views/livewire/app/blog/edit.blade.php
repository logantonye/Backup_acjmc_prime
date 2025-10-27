<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6">
        <div class="relative h-max bg-white shadow">
            <div class="border-b-2 border-gray-300 p-4">
                <div class="flex items-center justify-between">
                    <h3>Edit Blog Post</h3>
                    <a href="{{ route('app.blog.posts') }}"
                       wire:navigate
                       class="text-gray-600 hover:text-gray-800">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke-width="1.5"
                             stroke="currentColor"
                             class="h-6">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </a>
                </div>
            </div>

            <form wire:submit="update"
                  class="space-y-6 p-6">
                <!-- Title -->
                <div>
                    <label for="title"
                           class="mb-2 block text-sm font-medium text-gray-700">
                        Post Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="title"
                           wire:model="title"
                           class="w-full rounded border-2 border-gray-300 p-3 focus:border-blue-500 focus:outline-none"
                           placeholder="Enter post title">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Content Editor -->
                <div>
                    <label for="content"
                           class="mb-2 block text-sm font-medium text-gray-700">
                        Post Content <span class="text-red-500">*</span>
                    </label>
                    <x-tiptap-editor wire:model='content' />
                    @error('content')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Existing Images -->
                @if (count($existingImages) > 0)
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Existing Images
                        </label>
                        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                            @foreach ($existingImages as $image)
                                <div class="relative">
                                    <img src="{{ Storage::url($image['path']) }}"
                                         class="h-32 w-full rounded object-cover">
                                    <button type="button"
                                            wire:click="removeExistingImage({{ $image['id'] }})"
                                            wire:confirm="Are you sure you want to remove this image?"
                                            class="absolute right-1 top-1 rounded-full bg-red-500 p-1 text-white hover:bg-red-600">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-4 w-4"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- New Images -->
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Add New Images
                    </label>
                    <div class="rounded border-2 border-dashed border-gray-300 p-6">
                        <input type="file"
                               wire:model="images"
                               multiple
                               accept="image/*"
                               class="w-full">
                        <p class="mt-2 text-sm text-gray-500">Upload additional images for your blog post (Max 5MB per
                            image)</p>
                    </div>
                    @error('images.*')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    @if ($images)
                        <div class="mt-4 grid grid-cols-2 gap-4 md:grid-cols-4">
                            @foreach ($images as $index => $image)
                                <div class="relative">
                                    <img src="{{ $image->temporaryUrl() }}"
                                         class="h-32 w-full rounded object-cover">
                                    <button type="button"
                                            wire:click="$set('images.{{ $index }}', null)"
                                            class="absolute right-1 top-1 rounded-full bg-red-500 p-1 text-white hover:bg-red-600">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-4 w-4"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Published Status -->
                <div class="flex items-center gap-3">
                    <input type="checkbox"
                           id="published"
                           wire:model="published"
                           class="h-5 w-5 rounded border-gray-300 text-blue-950 focus:ring-blue-500">
                    <label for="published"
                           class="text-sm font-medium text-gray-700">
                        Published
                    </label>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end gap-4 border-t border-gray-300 pt-4">
                    <a href="{{ route('app.blog.posts') }}"
                       wire:navigate
                       class="rounded border border-gray-300 px-6 py-2 text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit"
                            class="rounded bg-blue-950 px-6 py-2 text-white hover:bg-blue-900 disabled:opacity-50"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove>Update Post</span>
                        <span wire:loading>Updating...</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="relative h-max bg-white shadow">
            <div class="border-b-2 border-gray-300 p-4">
                <div class="flex items-center justify-between">
                    <h3>Comments</h3>
                    <span class="text-sm text-gray-500">{{ $comments->count() }} total</span>
                </div>
            </div>

            <div class="space-y-6 p-6">
                <div class="space-y-4">
                    @forelse ($comments as $comment)
                        @include('livewire.partials.blog-comment', [
                            'comment' => $comment,
                            'activeCommentId' => $replyingToCommentId,
                            'replyAction' => 'beginReply',
                        ])
                    @empty
                        <p class="text-sm text-gray-500">No comments yet for this post.</p>
                    @endforelse
                </div>

                @if ($replyingToCommentId)
                    <form wire:submit.prevent="submitCommentReply"
                          class="space-y-4 rounded-lg border border-blue-200 bg-blue-50 p-4">
                        <div class="flex items-start justify-between gap-4 text-sm text-blue-900">
                            <div>
                                <p class="font-semibold">Replying to {{ $replyingToCommentAuthor }}</p>
                                @if ($replyingToCommentExcerpt)
                                    <p class="mt-1 text-xs text-blue-800">“{{ $replyingToCommentExcerpt }}”</p>
                                @endif
                            </div>
                            <button type="button"
                                    wire:click="cancelCommentReply"
                                    class="text-xs font-semibold hover:underline">
                                Cancel
                            </button>
                        </div>

                        <div>
                            <label for="reply-body"
                                   class="mb-1 block text-sm font-medium text-blue-900">Reply</label>
                            <textarea id="reply-body"
                                      rows="3"
                                      wire:model.defer="replyBody"
                                      class="w-full rounded border border-blue-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"></textarea>
                            @error('replyBody')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-3">
                            <button type="button"
                                    wire:click="cancelCommentReply"
                                    class="rounded border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-900 hover:bg-blue-100">
                                Cancel
                            </button>
                            <button type="submit"
                                    class="rounded bg-blue-950 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-900 disabled:opacity-50"
                                    wire:loading.attr="disabled">
                                <span wire:loading.remove>Send Reply</span>
                                <span wire:loading>Sending...</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
