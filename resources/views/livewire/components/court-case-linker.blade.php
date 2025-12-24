<div x-data
     class="relative flex flex-col gap-2">
    <label class="font-medium text-gray-700">{{ $label }} (Optional)</label>

    <div class="relative gap-4 border border-dashed p-4 text-gray-400">
        <div class="col-span-4 mb-2 text-sm text-gray-500">
            Linked Court Cases: {{ count($cases) }}
        </div>

        <div class="mb-2 flex flex-col space-y-3"
             x-data="{ showViewMore: {{ count($cases) > 5 ? 'true' : 'false' }}, viewMoreModal: false }"
             x-on:court-cases-updated.window="if ($event.detail[1] === '{{ $eventPrefix }}') { showViewMore = ($event.detail[0].length > 5); if (!showViewMore) { viewMoreModal = false } }">
            @foreach (array_slice($cases, 0, 5) as $key => $case)
                <div
                     class="cursor-pointer rounded-lg border border-blue-950 bg-blue-950 p-3 text-white transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <div class="flex w-full items-center justify-between gap-3">
                            <div>
                                <p class="font-medium leading-tight">
                                    {{ $case['charge_number'] ?? 'No Charge Number' }}
                                </p>
                                <p class="text-xs opacity-75">
                                    {{ $case['court_name'] ?? 'Court Name Not Set' }}
                                </p>
                                @if (isset($case['judge_name']) && $case['judge_name'])
                                    <p class="text-xs opacity-75">
                                        Judge: {{ $case['judge_name'] }}
                                    </p>
                                @endif
                                @if (isset($case['category']) && $case['category'])
                                    <p class="text-xs opacity-75">
                                        Category:
                                        {{ is_array($case['category']) ? $case['category']['name'] : $case['category'] }}
                                    </p>
                                @endif
                                @if (isset($case['status']) && $case['status'])
                                    <p class="text-xs opacity-75">
                                        Status:
                                        {{ is_array($case['status']) ? $case['status']['name'] : $case['status'] }}
                                    </p>
                                @endif
                            </div>
                            <button type="button"
                                    wire:click='removeCase({{ $key }})'
                                    wire:loading.attr='disabled'
                                    wire:loading.class='animate-pulse'
                                    class="flex h-5 w-5 cursor-pointer items-center justify-center rounded border border-white bg-white transition-colors">
                                <x-icon name='x-mark'
                                        class="h-4 w-4 text-blue-950" />
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- View More Button -->
            <div x-cloak
                 x-show="showViewMore"
                 class="mt-3">
                <button type="button"
                        x-on:click="viewMoreModal = true"
                        class="inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-slate-300 bg-gray-50 px-4 py-2 text-sm font-medium tracking-wide text-gray-700 transition hover:bg-gray-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-800">
                    <x-icon name='eye'
                            class="h-4 w-4" />
                    View More ({{ max(count($cases) - 5, 0) }} additional)
                </button>
            </div>

            <!-- View More Modal -->
            <div x-cloak
                 x-show="viewMoreModal"
                 x-transition.opacity.duration.200ms
                 x-trap.inert.noscroll="viewMoreModal"
                 x-on:keydown.esc.window="viewMoreModal = false"
                 x-on:click.self="viewMoreModal = false"
                 class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="courtCaseViewMoreModalTitle">
                <div class="max-h-[80vh] w-full max-w-4xl overflow-hidden rounded-lg bg-white shadow-xl">
                    <!-- Modal Header -->
                    <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                        <h3 id="courtCaseViewMoreModalTitle"
                            class="text-lg font-semibold text-gray-900">
                            All Linked Court Cases ({{ count($cases) }})
                        </h3>
                        <button type="button"
                                x-on:click="viewMoreModal = false"
                                class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600">
                            <x-icon name='x-mark'
                                    class="h-5 w-5" />
                        </button>
                    </div>

                    <!-- Modal Body -->
                    <div class="max-h-96 overflow-y-auto p-6">
                        <div class="flex flex-col space-y-3">
                            @foreach ($cases as $key => $case)
                                <div
                                     class="cursor-pointer rounded-lg border border-blue-950 bg-blue-950 p-3 text-white transition-all duration-200">
                                    <div class="flex items-center justify-between">
                                        <div class="flex w-full items-center justify-between gap-3">
                                            <div>
                                                <p class="font-medium leading-tight">
                                                    {{ $case['charge_number'] ?? 'No Charge Number' }}
                                                </p>
                                                <p class="text-xs opacity-75">
                                                    {{ $case['court_name'] ?? 'Court Name Not Set' }}
                                                </p>
                                                @if (isset($case['judge_name']) && $case['judge_name'])
                                                    <p class="text-xs opacity-75">
                                                        Judge: {{ $case['judge_name'] }}
                                                    </p>
                                                @endif
                                                @if (isset($case['category']) && $case['category'])
                                                    <p class="text-xs opacity-75">
                                                        Category:
                                                        {{ is_array($case['category']) ? $case['category']['name'] : $case['category'] }}
                                                    </p>
                                                @endif
                                                @if (isset($case['status']) && $case['status'])
                                                    <p class="text-xs opacity-75">
                                                        Status:
                                                        {{ is_array($case['status']) ? $case['status']['name'] : $case['status'] }}
                                                    </p>
                                                @endif
                                            </div>
                                            <button type="button"
                                                    wire:click='removeCase({{ $key }})'
                                                    wire:loading.attr='disabled'
                                                    wire:loading.class='animate-pulse'
                                                    class="flex h-5 w-5 cursor-pointer items-center justify-center rounded border border-white bg-white transition-colors">
                                                <x-icon name='x-mark'
                                                        class="h-4 w-4 text-blue-950" />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Court Cases Button -->
        <button type="button"
                x-on:click="$dispatch('show-select-court-case-{{ $eventPrefix }}')"
                class="inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm font-medium tracking-wide transition hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-800">
            <x-icon name='plus'
                    class="h-4 w-4" />
            Add Court Cases
        </button>
    </div>
</div>
