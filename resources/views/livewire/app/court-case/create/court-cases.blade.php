<div x-data="{
    selections: @entangle('selected'),
    isSelected(caseId) {
        return this.selections.includes(caseId.toString())
    },
    toggleSelection(caseId) {
        caseId = caseId.toString()
        const index = this.selections.indexOf(caseId)
        if (index === -1) {
            this.selections.push(caseId)
        } else {
            this.selections.splice(index, 1)
        }
    }
}"
     class="relative h-full w-full bg-white">
    <div class="flex h-full flex-col gap-4 border-b-2 p-4 pb-16">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold">Link Court Cases (Optional)</h3>
            <div class="flex gap-6">
                <button type="button"
                        x-on:click="courtCaseSelect{{ Str::studly($eventPrefix) }} = false"
                        class="text-gray-500 hover:text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         aria-hidden="true"
                         data-slot="icon"
                         class="h-6 w-6">
                        <path fill-rule="evenodd"
                              d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z"
                              clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        </div>
        <div class="inline-flex flex-wrap rounded-lg border border-gray-200 bg-white p-1">
            <button wire:click="toggleFilter('all')"
                    type="button"
                    @class([
                        'inline-block rounded-md px-4 py-2 text-sm font-medium transition-all',
                        'bg-blue-950 text-white shadow' => $filter === 'all',
                        'text-gray-500 hover:bg-gray-100' => $filter !== 'all',
                    ])>
                All
            </button>

            <button wire:click="toggleFilter('with_charge_number')"
                    type="button"
                    @class([
                        'inline-block rounded-md px-4 py-2 text-sm font-medium transition-all',
                        'bg-blue-950 text-white shadow' => $filter === 'with_charge_number',
                        'text-gray-500 hover:bg-gray-100' => $filter !== 'with_charge_number',
                    ])>
                With Charge Number
            </button>

            <button wire:click="toggleFilter('without_charge_number')"
                    type="button"
                    @class([
                        'inline-block rounded-md px-4 py-2 text-sm font-medium transition-all',
                        'bg-blue-950 text-white shadow' => $filter === 'without_charge_number',
                        'text-gray-500 hover:bg-gray-100' => $filter !== 'without_charge_number',
                    ])>
                Without Charge Number
            </button>

            <button wire:click="toggleFilter('active')"
                    type="button"
                    @class([
                        'inline-block rounded-md px-4 py-2 text-sm font-medium transition-all',
                        'bg-blue-950 text-white shadow' => $filter === 'active',
                        'text-gray-500 hover:bg-gray-100' => $filter !== 'active',
                    ])>
                Active
            </button>

            <button wire:click="toggleFilter('disposed')"
                    type="button"
                    @class([
                        'inline-block rounded-md px-4 py-2 text-sm font-medium transition-all',
                        'bg-blue-950 text-white shadow' => $filter === 'disposed',
                        'text-gray-500 hover:bg-gray-100' => $filter !== 'disposed',
                    ])>
                Disposed
            </button>
        </div>
        <div class="relative w-full">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   class="w-full rounded-md border-2 py-2 pl-4 pr-10"
                   placeholder="Search by charge number, court name, judge name...">
            <div class="absolute right-3 top-3">
                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-5 w-5 text-gray-400">
                    <path fill-rule="evenodd"
                          d="M10.5 3.75a6.75 6.75 0 1 0 0 13.5 6.75 6.75 0 0 0 0-13.5ZM2.25 10.5a8.25 8.25 0 1 1 14.59 5.28l4.69 4.69a.75.75 0 1 1-1.06 1.06l-4.69-4.69A8.25 8.25 0 0 1 2.25 10.5Z"
                          clip-rule="evenodd"></path>
                </svg>
            </div>

            <div x-data="{ showFilters: window.innerWidth >= 768 }"
                 class="relative">
                <button type="button"
                        @click="showFilters = !showFilters"
                        class="mt-4 flex w-full justify-center bg-zinc-200 p-2 md:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         :class="{ 'rotate-180': showFilters }"
                         class="h-6 transition-transform">
                        <path fill-rule="evenodd"
                              d="M11.47 13.28a.75.75 0 0 0 1.06 0l7.5-7.5a.75.75 0 0 0-1.06-1.06L12 11.69 5.03 4.72a.75.75 0 0 0-1.06 1.06l7.5 7.5Z"
                              clip-rule="evenodd"></path>
                    </svg>
                </button>

                <div x-show="showFilters"
                     x-transition
                     class="mt-2 flex flex-col gap-4 md:mt-4 md:flex-row md:items-end">
                    <div class="flex-col">
                        <label for="startDate"
                               class="text-xs">Start Date</label>
                        <input type="date"
                               id="startDate"
                               wire:model.live="startDate"
                               class="border-2 p-2">
                    </div>
                    <div class="flex-col">
                        <label for="endDate"
                               class="text-xs">End Date</label>
                        <input type="date"
                               id="endDate"
                               wire:model.live="endDate"
                               class="border-2 p-2">
                    </div>
                    <button type="button"
                            wire:click="resetFilters"
                            class="rounded bg-blue-950 px-4 py-2 text-white">
                        Clear
                    </button>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <button type="button"
                    x-on:click="$wire.selectAll()"
                    class="text-xs font-semibold text-blue-950">
                Select All
            </button>
            <button type="button"
                    x-on:click="$wire.unselectAll()"
                    class="text-xs font-semibold text-blue-950">
                Unselect All
            </button>
        </div>

        <div class="h-full overflow-y-auto px-4">
            @if ($this->cases->count() > 0)
                <ul class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($this->cases as $case)
                        <li x-on:click="toggleSelection({{ $case->id }})"
                            class="cursor-pointer rounded-lg border p-3 transition-all duration-200"
                            :class="isSelected({{ $case->id }}) ? 'bg-blue-950 text-white border-blue-950' :
                                'bg-white hover:bg-gray-50 border-gray-200'">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-5 w-5 items-center justify-center rounded border transition-colors"
                                         :class="isSelected({{ $case->id }}) ? 'border-white bg-white' : 'border-gray-300'">
                                        <svg x-show="isSelected({{ $case->id }})"
                                             xmlns="http://www.w3.org/2000/svg"
                                             class="h-4 w-4 text-blue-950"
                                             viewBox="0 0 20 20"
                                             fill="currentColor">
                                            <path fill-rule="evenodd"
                                                  d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                  clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium leading-tight">
                                            {{ $case->charge_number ?: 'No Charge Number' }}
                                        </p>
                                        <p class="text-xs opacity-75">
                                            {{ $case->court_name ?: 'Court Name Not Set' }}
                                        </p>
                                        @if ($case->judge_name)
                                            <p class="text-xs opacity-75">
                                                Judge: {{ $case->judge_name }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex flex-col gap-1">
                                    @if ($case->category)
                                        <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium"
                                              :class="isSelected({{ $case->id }}) ? 'bg-white text-blue-950' :
                                                  'bg-blue-100 text-blue-700'">
                                            {{ $case->category?->name }}
                                        </span>
                                    @endif
                                    @if ($case->status)
                                        <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium"
                                              :class="isSelected({{ $case->id }}) ? 'bg-white text-blue-950' :
                                                  ({{ $case->disposed_at ? 'true' : 'false' }} ?
                                                      'bg-red-100 text-red-700' : 'bg-green-100 text-green-700')">
                                            {{ $case->status?->name }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="flex h-full items-center justify-center">
                    <p class="text-gray-500">No court cases found matching your criteria.</p>
                </div>
            @endif
        </div>
        <div class="absolute bottom-4 right-4 flex w-full justify-end gap-4">
            <button type="button"
                    wire:click="done"
                    x-on:click="courtCaseSelect{{ Str::studly($eventPrefix) }} = false"
                    wire:loading.attr="disabled"
                    :disabled="selections.length === 0"
                    @class([
                        'py-2 px-4 rounded bg-blue-950 text-white md:w-1/3',
                        'disabled:bg-zinc-300 disabled:text-zinc-500',
                    ])>
                <span wire:loading.remove
                      wire:target='done'>Done</span>
                <span wire:loading
                      wire:target='done'>Processing...</span>
            </button>
        </div>
    </div>
</div>
