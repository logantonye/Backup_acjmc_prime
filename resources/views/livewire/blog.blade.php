<div class="mt-14 md:mt-24">
    <!-- Header Section -->
    <section class="bg-blue-950 py-16">
        <div class="mw">
            <h1 class="text-3xl md:text-5xl text-white font-bold mb-4">Blog</h1>
            <p class="text-white/80 text-lg">Latest news and updates from Rivers State ACJMC</p>
        </div>
    </section>

    <!-- Search Section -->
    <section class="bg-gray-50 py-8 border-b">
        <div class="mw">
            <div class="relative max-w-2xl">
                <input type="text"
                       wire:model.live="search"
                       class="w-full rounded-lg border-2 border-gray-300 p-4 pr-12 focus:border-blue-500 focus:outline-none"
                       placeholder="Search blog posts...">
                <div class="absolute right-0 top-0 flex h-full items-center pr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 text-gray-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Posts Grid -->
    <section class="py-12">
        <div class="mw">
            @if($posts->count() > 0)
                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($posts as $post)
                        <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                            <!-- Post Image -->
                            @php
                                $firstImage = $post->images->first();
                            @endphp
                            @if($firstImage)
                                <div class="h-48 overflow-hidden">
                                    <img src="{{ Storage::url($firstImage->path) }}"
                                         alt="{{ $post->title }}"
                                         class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="h-48 bg-gradient-to-br from-blue-950 to-blue-800 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                    </svg>
                                </div>
                            @endif

                            <!-- Post Content -->
                            <div class="p-6">
                                <div class="mb-2 flex items-center gap-2 text-sm text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <time datetime="{{ $post->published_at->format('Y-m-d') }}">
                                        {{ $post->published_at->format('M d, Y') }}
                                    </time>
                                </div>

                                <h3 class="mb-3 text-xl font-bold text-gray-900 line-clamp-2">
                                    {{ $post->title }}
                                </h3>

                                <p class="mb-4 text-gray-600 line-clamp-3">
                                    {{ Str::limit(strip_tags($post->content), 150) }}
                                </p>

                                <a href="{{ route('blog.post', $post->slug) }}"
                                   wire:navigate
                                   class="inline-flex items-center gap-2 text-blue-950 font-semibold hover:text-blue-800">
                                    Read More
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($posts->hasPages())
                    <div class="mt-12">
                        {{ $posts->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-16">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    <h3 class="mt-4 text-xl font-medium text-gray-900">No blog posts found</h3>
                    <p class="mt-2 text-gray-500">Check back later for updates.</p>
                </div>
            @endif
        </div>
    </section>
</div>
