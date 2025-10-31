<div class="mt-14 md:mt-24"
     x-data="{
         scrollToForm() {
             const form = document.getElementById('comment-form');
             if (!form) {
                 return;
             }
     
             form.scrollIntoView({ behavior: 'smooth', block: 'start' });
     
             const focusField = form.querySelector('[data-comment-focus]');
             if (focusField) {
                 setTimeout(() => focusField.focus({ preventScroll: true }), 300);
             }
         }
     }"
     @comment-form-scroll.window="setTimeout(() => scrollToForm(), 50)">
    <!-- Header Section -->
    <article class="bg-white">
        <!-- Post Header -->
        <header class="bg-blue-950 py-16">
            <div class="mw max-w-4xl px-4 md:px-0">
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

                <h1 class="wrap-break-word mb-6 hyphens-auto text-3xl font-bold leading-tight text-white md:text-5xl">
                    {{ $post->title }}</h1>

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
                <div class="mw max-w-4xl px-4 md:px-0">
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
            <div class="mw max-w-4xl px-4 md:px-0">
                <div class="prose prose-lg wrap-break-word max-w-none hyphens-auto">
                    {!! $post->content !!}
                </div>
            </div>
        </section>

        <!-- Comments -->
        <section class="border-t border-gray-200 bg-gray-50 py-12">
            <div class="mw max-w-4xl space-y-10 px-4 md:px-0">
                <div>
                    <h2 class="text-2xl font-semibold text-blue-950">Comments</h2>
                    <p class="mt-1 text-sm text-gray-600">Share your thoughts about this post.</p>
                </div>

                @if (session()->has('commentSubmitted'))
                    <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                        {{ session('commentSubmitted') }}
                    </div>
                @endif

                <form id="comment-form"
                      wire:submit.prevent="submitComment"
                      class="space-y-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    @if ($replyingTo)
                        <div
                             class="flex items-start justify-between rounded-lg border border-blue-200 bg-blue-50 p-3 text-sm text-blue-800">
                            <div class="pr-4">
                                <p>
                                    Replying to <span class="font-semibold">{{ $replyingToName }}</span>
                                </p>
                                @if ($replyingToExcerpt)
                                    <p class="mt-1 text-xs text-blue-700">“{{ $replyingToExcerpt }}”</p>
                                @endif
                            </div>
                            <button type="button"
                                    wire:click="cancelReply"
                                    class="text-xs font-semibold text-blue-950 hover:underline">
                                Cancel
                            </button>
                        </div>
                    @endif

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label for="comment-name"
                                   class="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text"
                                   id="comment-name"
                                   wire:model.live="name"
                                   data-comment-focus
                                   class="mt-1 w-full rounded border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                   placeholder="Jane Doe">
                            @error('name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="comment-email"
                                   class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email"
                                   id="comment-email"
                                   wire:model.live="email"
                                   class="mt-1 w-full rounded border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                   placeholder="jane@example.com">
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="comment-body"
                               class="block text-sm font-medium text-gray-700">Comment</label>
                        <textarea id="comment-body"
                                  wire:model.live="comment"
                                  rows="4"
                                  class="mt-1 w-full rounded border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                  placeholder="Add your thoughts"></textarea>
                        @error('comment')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-full bg-blue-950 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                                wire:loading.attr="disabled"
                                wire:target="submitComment">
                            <svg wire:loading
                                 wire:target="submitComment"
                                 class="h-4 w-4 animate-spin text-white"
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
                                      d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span wire:loading.remove
                                  wire:target="submitComment">Post Comment</span>
                            <span wire:loading
                                  wire:target="submitComment">Posting...</span>
                        </button>
                    </div>
                </form>

                <div class="space-y-4">
                    @forelse ($comments as $comment)
                        @include('livewire.partials.blog-comment', [
                            'comment' => $comment,
                            'activeCommentId' => $replyingTo,
                        ])
                    @empty
                        <p class="text-sm text-gray-500">No comments yet. Be the first to share your thoughts.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Post Footer -->
        <footer class="border-t border-gray-200 py-8">
            <div class="mw max-w-4xl px-4 md:px-0">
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
