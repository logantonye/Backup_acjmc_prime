<div class="mt-14 md:mt-24">
    <!-- Header Section -->
    <article class="bg-white">
        <!-- Post Header -->
        <header class="bg-blue-950 py-16">
            <div class="mw max-w-4xl">
                <a href="{{ route('blog') }}"
                   wire:navigate
                   class="mb-6 inline-flex items-center gap-2 text-white/80 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5"
                         viewBox="0 0 20 20"
                         fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                              clip-rule="evenodd" />
                    </svg>
                    Back to Blog
                </a>

                <h1 class="mb-6 text-3xl font-bold text-white md:text-5xl">{{ $post->title }}</h1>

                <div class="flex flex-wrap items-center gap-4 text-white/80">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>{{ $post->user->name ?? 'ACJMC' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <time datetime="{{ $post->published_at->format('Y-m-d') }}">
                            {{ $post->published_at->format('F d, Y') }}
                        </time>
                    </div>
                </div>
            </div>
        </header>

        <!-- Post Images -->
        @if ($post->images->count() > 0)
            <section class="bg-gray-50 py-8">
                <div class="mw max-w-4xl">
                    @if ($post->images->count() === 1)
                        <img src="{{ Storage::url($post->images->first()->path) }}"
                             alt="{{ $post->title }}"
                             class="h-auto w-full rounded-lg shadow-lg">
                    @else
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            @foreach ($post->images as $image)
                                <img src="{{ Storage::url($image->path) }}"
                                     alt="{{ $post->title }}"
                                     class="h-64 w-full rounded-lg object-cover shadow-lg">
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <!-- Post Content -->
        <section class="py-12">
            <div class="mw max-w-4xl">
                <div class="prose prose-lg max-w-none">
                    {!! $post->content !!}
                </div>
            </div>
        </section>

        <!-- Post Footer -->
        <footer class="border-t border-gray-200 py-8">
            <div class="mw max-w-4xl">
                <div class="flex items-center justify-between">
                    <a href="{{ route('blog') }}"
                       wire:navigate
                       class="inline-flex items-center gap-2 font-semibold text-blue-950 hover:text-blue-800">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             viewBox="0 0 20 20"
                             fill="currentColor">
                            <path fill-rule="evenodd"
                                  d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                                  clip-rule="evenodd" />
                        </svg>
                        Back to Blog
                    </a>

                    <div x-data="{
                        copied: false,
                        title: @js($post->title),
                        async share() {
                            const shareData = { title: this.title, url: window.location.href };
                    
                            if (navigator?.share) {
                                try {
                                    await navigator.share(shareData);
                                    return;
                                } catch (error) {
                                    if (error?.name === 'AbortError') {
                                        return;
                                    }
                                }
                            }
                    
                            if (navigator?.clipboard?.writeText) {
                                try {
                                    await navigator.clipboard.writeText(shareData.url);
                                    this.copied = true;
                                    setTimeout(() => {
                                        this.copied = false;
                                    }, 2000);
                                    return;
                                } catch (clipboardError) {
                                    // Ignore and use prompt fallback
                                }
                            }
                    
                            window.prompt('Copy this link', shareData.url);
                        }
                    }"
                         class="flex items-center gap-2 text-gray-500">
                        <span class="text-sm">Share:</span>
                        <button type="button"
                                @click.prevent="share"
                                class="rounded-full p-2 hover:bg-gray-100"
                                aria-label="Share this post">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                            </svg>
                        </button>
                        <span x-show="copied"
                              x-transition
                              x-cloak
                              class="text-xs font-medium text-blue-600"
                              aria-live="polite">
                            Link copied!
                        </span>
                    </div>
                </div>
            </div>
        </footer>
    </article>
</div>
