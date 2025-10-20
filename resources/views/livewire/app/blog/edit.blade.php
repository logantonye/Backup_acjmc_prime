<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6">
        <div class="relative h-max bg-white shadow">
            <div class="border-b-2 border-gray-300 p-4">
                <div class="flex items-center justify-between">
                    <h3>Edit Blog Post</h3>
                    <a href="{{ route('app.blog.posts') }}"
                       wire:navigate
                       class="text-gray-600 hover:text-gray-800">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </a>
                </div>
            </div>

            <form wire:submit="update" class="p-6 space-y-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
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
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                        Post Content <span class="text-red-500">*</span>
                    </label>
                    <livewire:components.tiptap-editor :content="$content" name="content" />
                    @error('content')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Existing Images -->
                @if(count($existingImages) > 0)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Existing Images
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($existingImages as $image)
                                <div class="relative">
                                    <img src="{{ Storage::url($image['path']) }}" class="w-full h-32 object-cover rounded">
                                    <button type="button"
                                            wire:click="removeExistingImage({{ $image['id'] }})"
                                            wire:confirm="Are you sure you want to remove this image?"
                                            class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 hover:bg-red-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- New Images -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Add New Images
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded p-6">
                        <input type="file"
                               wire:model="images"
                               multiple
                               accept="image/*"
                               class="w-full">
                        <p class="mt-2 text-sm text-gray-500">Upload additional images for your blog post (Max 5MB per image)</p>
                    </div>
                    @error('images.*')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    
                    @if($images)
                        <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($images as $index => $image)
                                <div class="relative">
                                    <img src="{{ $image->temporaryUrl() }}" class="w-full h-32 object-cover rounded">
                                    <button type="button"
                                            wire:click="$set('images.{{ $index }}', null)"
                                            class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 hover:bg-red-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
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
                    <label for="published" class="text-sm font-medium text-gray-700">
                        Published
                    </label>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end gap-4 pt-4 border-t border-gray-300">
                    <a href="{{ route('app.blog.posts') }}"
                       wire:navigate
                       class="px-6 py-2 border border-gray-300 rounded text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-6 py-2 bg-blue-950 text-white rounded hover:bg-blue-900 disabled:opacity-50"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove>Update Post</span>
                        <span wire:loading>Updating...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
