<div class="max-h-[95%] w-full max-w-6xl overflow-y-auto bg-white">
    <div class="grid grid-cols-3 items-center justify-between border-b-2 border-gray-300 p-4">
        <h3>Create Return</h3>
        <div class="flex justify-center gap-2">
            <button class="h-4 w-4 rounded-full bg-blue-950"></button>
        </div>
        <div class="flex flex-row-reverse">
            <button x-on:click="returns = false">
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
                          d="M6 18 18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>
    </div>
    <x-layouts.errors />
    <form wire:submit.prevent='submit'
          class="grid gap-4 p-4 md:grid-cols-2">
        <div class="flex flex-col gap-4 border-r-2 border-gray-300 pr-4">
            <h3>Part A</h3>
            <input wire:model='title'
                   type="text"
                   name="report_title"
                   placeholder="Title of Return"
                   value=""
                   required />
            <div class="flex flex-col gap-2">
                <label for="reportType">Return Type</label>
                <select wire:model='type'
                        required="">
                    <option value="">Select Return Type</option>
                    @foreach ($this->types as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-2">
                <label for="quarter"
                       class="font-medium">Quarter Covered</label>
                <select wire:model="quarter"
                        class="rounded border border-gray-300 p-2"
                        required>
                    <option value="">Select Quarter</option>
                    @foreach ($this->quarters as $quarter)
                        <option value="{{ $quarter->id }}">{{ $quarter->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-2 flex flex-col gap-2 md:col-span-1">
                <livewire:components.case-linker :cases="$broughtOver"
                                                 label="Criminal Case(s) Brought Over from Previous Quarter"
                                                 event-prefix="broughtover" />
            </div>
            <div class="col-span-2 flex flex-col gap-2 md:col-span-1">
                <livewire:components.case-linker :cases="$currentQuarter"
                                                 label="Criminal Case(s) from Current Quarter"
                                                 event-prefix="currentquarter" />
            </div>

            <div class="col-span-2 flex flex-col gap-2 md:col-span-1">
                <livewire:components.case-linker :cases="$caseDisposed"
                                                 label="Criminal Case(s) Disposed Within the Quarter"
                                                 event-prefix="disposed" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Total Number of Remand Application Brought Forward</label>
                <input wire:model='remand_applications'
                       type="number"
                       name="bail_applications"
                       placeholder="Enter Number"
                       required
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Total Number of DPP Cases Brought Forward</label>
                <input wire:model='dpp_cases'
                       type="number"
                       name="bail_applications"
                       placeholder="Enter Number"
                       required
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Total Number of Private Complaints Brought Forward</label>
                <input wire:model='private_complaints'
                       type="number"
                       name="bail_applications"
                       placeholder="Enter Number"
                       required
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Total Number of Criminal Cases Brought Forward</label>
                <input wire:model='criminal_cases'
                       type="number"
                       name="bail_applications"
                       placeholder="Enter Number"
                       required
                       value="" />
            </div>
        </div>
        <div class="flex flex-col gap-6">
            <h3>Part B</h3>
            <div class="flex flex-col gap-2">
                <x-forms.image-multi-input wire:model='files'
                                           :multiple="true"
                                           label='Upload files (Optional)' />
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportStatus">Receiving Agency</label>
                <x-select wire:model='recipient'
                          :options="$this->recipients"
                          option-label="name"
                          option-value="id"
                          placeholder="Select Recipient" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="">Period Of Return (Start and End Date)</label>
                <input wire:model='start_date'
                       type="date"
                       name="report_start"
                       max="{{ now()->toDateString() }}"
                       required
                       value="" />
                <input wire:model='end_date'
                       type="date"
                       required
                       name="report_end"
                       max="{{ now()->toDateString() }}"
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Total Number of Cases/Applications Brought Forward</label>
                <input wire:model='cases_brought_forward'
                       type="number"
                       name="brought_forward_number"
                       placeholder="Enter Number"
                       value=""
                       required />
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Total Number of Cases Disposed During Quater</label>
                <input wire:model='cases_disposed'
                       type="number"
                       name="cases_disposed"
                       placeholder="Enter Number"
                       required
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Total Number of Bail Application Disposed During
                    Quater</label>
                <input wire:model='bail_applications'
                       type="number"
                       name="bail_applications"
                       placeholder="Enter Number"
                       required
                       value="" />
            </div>

            <div class="flex flex-col gap-2">
                <label for="reportType">Total Number of Disposed Old DPP Cases</label>
                <input wire:model='disposed_old_dpp_cases'
                       type="number"
                       name="bail_applications"
                       placeholder="Enter Number"
                       required
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Total Number of Disposed Remand Applications</label>
                <input wire:model='disposed_remand_applications'
                       type="number"
                       name="bail_applications"
                       placeholder="Enter Number"
                       required
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Total Number of Disposed Private Complaints</label>
                <input wire:model='disposed_private_complaints'
                       type="number"
                       name="bail_applications"
                       placeholder="Enter Number"
                       required
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Total Number of Disposed Criminal Cases</label>
                <input wire:model='disposed_criminal_cases'
                       type="number"
                       name="bail_applications"
                       placeholder="Enter Number"
                       required
                       value="" />
            </div>

            <button wire:loading.class='animate-pulse'
                    wire:target='submit'
                    type="submit"
                    class="btn2 md:w-full">
                <span wire:loading.remove
                      wire:target='submit'>Create</span>
                <span wire:loading
                      wire:target='submit'>Creating...</span>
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
    </form>
</div>
