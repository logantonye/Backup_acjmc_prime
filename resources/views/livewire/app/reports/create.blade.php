<div x-data="{
    reportStep: 1,
}"
     class="max-h-[95%] w-full max-w-6xl overflow-y-auto bg-white">
    <div class="grid grid-cols-3 border-b-2 border-gray-300 p-4">
        <h3>Create Report</h3>
        <div class="flex justify-center gap-2">
            <template x-for="i in 2"
                      :key="i">
                <button x-on:click="reportStep = i"
                        class="h-4 w-4 rounded-full"
                        :class="reportStep === i ? 'bg-blue-950' : 'bg-gray-300'"
                        :aria-label="'Page ' + i">
                </button>
            </template>
        </div>
        <div class="flex justify-end">
            <button x-on:click="report = false"
                    type="button"
                    class="">
                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.5"
                     stroke="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-6">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M6 18 18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
    <x-layouts.errors />
    {{-- Step 1 --}}
    <div x-cloak
         x-show="reportStep === 1"
         class="grid gap-4 p-4 md:grid-cols-2">
        <div class="flex flex-col gap-4 border-r-2 pr-4">
            <input wire:model='title'
                   type="text"
                   name="report_title"
                   placeholder="Report Title"
                   value="">
            <div class="flex flex-col gap-2">
                <label for="">Summary of Report</label>
                <textarea wire:model='summary'
                          name="report_details"
                          placeholder="Summary of Report"
                          style="width: 100%; height: 300px;"></textarea>
            </div>
        </div>
        <div class="flex flex-col gap-6">
            <div class="flex flex-col gap-2">
                <label for="reportType">Type</label>
                <x-select wire:model='type'
                          :options="$this->types"
                          option-label="name"
                          option-value="id"
                          option-description="description"
                          placeholder="Select Report Type" />
            </div>
            @if (auth()->user()->can('view suspects'))
                <livewire:components.suspect-linker :suspects="$suspects" />
            @endif
            @if (auth()->user()->can('view convicts'))
                <livewire:components.convict-linker :convicts="$convicts" />
            @endif
            @if (auth()->user()->can('view inmates'))
                <livewire:components.inmate-linker :inmates="$inmates" />
            @endif
            @can('view non custodial convicts')
                <livewire:components.non-custodial-convict-linker :convicts="$non_custodial_convicts" />
            @endcan
            <button x-on:click="reportStep = 2"
                    type="button"
                    class="btn2 md:w-full">Next <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="absolute right-4 top-4 h-8">
                    <path fill-rule="evenodd"
                          d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                          clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
    </div>
    {{-- End Step 1 --}}
    {{-- Step 2 --}}
    <div x-cloak
         x-show="reportStep === 2"
         class="grid gap-4 p-4 md:grid-cols-2">
        <div class="flex flex-col gap-4 border-r-2 pr-4">
            <x-forms.file-multi-input name='files'
                                      label="Files Relating To Report"
                                      multiple />
            <div class="flex flex-col gap-2">
                <label for="reportStatus">Receiver</label>
                <x-select wire:model='recipient'
                          :options="$this->recipients"
                          option-label="name"
                          option-value="id"
                          placeholder="Select Recipient" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="">Period Of Report (Start and End Date)</label>
                <input wire:model='start_date'
                       type="date"
                       name="report_start"
                       max="{{ now()->toDateString() }}"
                       value="">
                <input wire:model='end_date'
                       type="date"
                       name="report_end"
                       max="{{ now()->toDateString() }}"
                       value="">
                <input wire:model='officer'
                       type="text"
                       placeholder="Name of Reporting Officer"
                       value="">
            </div>

        </div>
        <div class="flex flex-col gap-6">
            <button x-on:click="reportStep = 1"
                    type="button"
                    class="btn1 relative mt-auto flex items-center justify-center border-4 border-blue-950 p-4 md:w-full">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="24"
                     height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     class="lucide lucide-chevron-left absolute left-4 top-4 h-8">
                    <path d="m15 18-6-6 6-6"></path>
                </svg>Previous
            </button>
            <button wire:click='submit'
                    wire:loading.class='animate-pulse'
                    wire:target='submit'
                    class="btn2 md:w-full">
                <span wire:loading.remove
                      wire:target='submit'>Create</span>
                <span wire:loading
                      wire:target='submit'>Processing...</span>
                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="absolute right-4 top-4 h-8">
                    <path fill-rule="evenodd"
                          d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                          clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
    </div>
    {{-- End Step 2 --}}
</div>
