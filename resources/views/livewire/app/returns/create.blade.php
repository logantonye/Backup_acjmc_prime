<div class="max-h-[95%] w-full max-w-6xl overflow-y-auto bg-white">
    <div class="grid grid-cols-3 items-center justify-between border-b-2 border-gray-300 p-4">
        <h3 class="text-sm md:text-base">Create Return</h3>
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
        <div class="flex flex-col gap-4 md:border-r-2 md:border-gray-300 md:pr-4">
            <h3 class="text-lg font-bold text-gray-800">Part A - Basic Information</h3>

            <!-- Common Fields -->
            <div class="flex flex-col gap-2">
                <label for="court_name">Court Name</label>
                <input wire:model='court_name'
                       type="text"
                       placeholder="Enter Court Name"
                       required />
            </div>

            @if ($this->isMagistrateCourt())
                <div class="flex flex-col gap-2">
                    <label for="magistrate_name">Magistrate Name</label>
                    <input wire:model='magistrate_name'
                           type="text"
                           placeholder="Enter Magistrate Name"
                           required />
                </div>
            @endif

            @if ($this->isHighCourt())
                <div class="flex flex-col gap-2">
                    <label for="judge_name">Judge Name</label>
                    <input wire:model='judge_name'
                           type="text"
                           placeholder="Enter Judge Name"
                           required />
                </div>

                <div class="flex flex-col gap-2">
                    <label for="judicial_division">Judicial Division</label>
                    <input wire:model='judicial_division'
                           type="text"
                           placeholder="Enter Judicial Division"
                           required />
                </div>
            @endif

            <div class="flex flex-col gap-2">
                <label for="title">Title of Returns</label>
                <input wire:model='title'
                       type="text"
                       placeholder="Title of Return"
                       required />
            </div>

            <div class="flex flex-col gap-2">
                <label for="type">Returns Type</label>
                <select wire:model='type'
                        required>
                    <option value="">Select Return Type</option>
                    @foreach ($this->types as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

<<<<<<< HEAD
<div class="flex flex-col gap-2">
                <label for="quarter">Quarter Assigned</label>
                <select wire:model="quarter">
=======
            <div class="flex flex-col gap-2">
                <label for="quarter">Quarter Assigned</label>
                <select wire:model="quarter"
                        required>
>>>>>>> main
                    <option value="">Select Quarter</option>
                    @foreach ($this->quarters as $q)
                        <option value="{{ $q->id }}">{{ $q->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-2">
                <label for="period">Period of Returns (Start and End Date)</label>
                <input wire:model='start_date'
                       type="date"
                       max="{{ now()->toDateString() }}"
                       required />
                <input wire:model='end_date'
                       type="date"
                       max="{{ now()->toDateString() }}"
                       required />
            </div>

            <!-- Magistrate Court - Brought Forward -->
            @if ($this->isMagistrateCourt())
                <h4 class="mt-4 font-semibold text-gray-700">Cases/Applications Brought Forward from Last Quarter</h4>

                <div class="flex flex-col gap-2">
                    <label>Criminal Charges Brought Forward</label>
                    <input wire:model='bf_criminal_charges'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>

                <div class="flex flex-col gap-2">
                    <label>Remand Applications Brought Forward</label>
                    <input wire:model='bf_remand_applications'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>

                <div class="flex flex-col gap-2">
                    <label>Continued Detention Applications Brought Forward</label>
                    <input wire:model='bf_continued_detention'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>

                <div class="flex flex-col gap-2">
                    <label>Private Complaints Brought Forward</label>
                    <input wire:model='bf_private_complaints'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>

                <div class="flex flex-col gap-2">
                    <label>Old DPP Cases Brought Forward</label>
                    <input wire:model='bf_old_dpp_cases'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>
            @endif

            <!-- High Court - Brought Forward -->
            @if ($this->isHighCourt())
                <h4 class="mt-4 font-semibold text-gray-700">Cases/Applications Brought Forward</h4>

                <div class="flex flex-col gap-2">
                    <label>Criminal Cases Brought Forward</label>
                    <input wire:model='bf_criminal_cases_hc'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>

                <div class="flex flex-col gap-2">
                    <label>Bail Applications Brought Forward</label>
                    <input wire:model='bf_bail_applications'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>

                <div class="flex flex-col gap-2">
                    <label>Criminal Appeals Brought Forward</label>
                    <input wire:model='bf_criminal_appeals'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>
            @endif
        </div>

        <!-- Right Column -->
        <div class="flex flex-col gap-6 md:pl-4">
            <!-- Part B - Assigned Cases -->
            <h3 class="text-lg font-bold text-gray-800">Part B - Cases/Applications Assigned within the Quarter</h3>

            @if ($this->isMagistrateCourt())
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">i. Criminal Charges Assigned</h4>
                        <livewire:components.case-linker :cases="$assigned_criminal_charges"
                                                         label="Link Criminal Charges"
                                                         event-prefix="assigned-criminal-charges" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">ii. Remand Applications Assigned</h4>
                        <livewire:components.case-linker :cases="$assigned_remand_applications"
                                                         label="Link Remand Applications"
                                                         event-prefix="assigned-remand-applications" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">iii. Continued Detention Applications Assigned</h4>
                        <livewire:components.case-linker :cases="$assigned_continued_detention"
                                                         label="Link Continued Detention Applications"
                                                         event-prefix="assigned-continued-detention" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">iv. Private Complaints Assigned</h4>
                        <livewire:components.case-linker :cases="$assigned_private_complaints"
                                                         label="Link Private Complaints"
                                                         event-prefix="assigned-private-complaints" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">v. Old DPP Cases Assigned</h4>
                        <livewire:components.case-linker :cases="$assigned_old_dpp_cases"
                                                         label="Link Old DPP Cases"
                                                         event-prefix="assigned-old-dpp-cases" />
                    </div>
                </div>
            @endif

            @if ($this->isHighCourt())
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">i. Criminal Cases Assigned within the Quarter</h4>
                        <livewire:components.court-case-linker :cases="$assigned_criminal_cases_hc"
                                                               label="Link Criminal Cases"
                                                               event-prefix="assigned-criminal-cases-hc" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">ii. Bail Applications Assigned within the Quarter</h4>
                        <livewire:components.court-case-linker :cases="$assigned_bail_applications_hc"
                                                               label="Link Bail Applications"
                                                               event-prefix="assigned-bail-applications-hc" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">iii. Criminal Appeals Assigned within the Quarter</h4>
                        <livewire:components.court-case-linker :cases="$assigned_criminal_appeals_hc"
                                                               label="Link Criminal Appeals"
                                                               event-prefix="assigned-criminal-appeals-hc" />
                    </div>
                </div>
            @endif

            <!-- Part C - Disposed Cases -->
            <h3 class="text-lg font-bold text-gray-800">Part C - Cases/Applications Disposed within the Quarter</h3>

            @if ($this->isMagistrateCourt())
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">vi. Criminal Charges Disposed</h4>
                        <livewire:components.case-linker :cases="$disposed_criminal_charges"
                                                         label="Link Criminal Charges"
                                                         event-prefix="disposed-criminal-charges" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">vii. Remand Applications Disposed</h4>
                        <livewire:components.case-linker :cases="$disposed_remand_applications"
                                                         label="Link Remand Applications"
                                                         event-prefix="disposed-remand-applications" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">viii. Continued Detention Applications Disposed</h4>
                        <livewire:components.case-linker :cases="$disposed_continued_detention"
                                                         label="Link Continued Detention Applications"
                                                         event-prefix="disposed-continued-detention" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">ix. Private Complaints Disposed</h4>
                        <livewire:components.case-linker :cases="$disposed_private_complaints"
                                                         label="Link Private Complaints"
                                                         event-prefix="disposed-private-complaints" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">x. Old DPP Cases Disposed</h4>
                        <livewire:components.case-linker :cases="$disposed_old_dpp_cases"
                                                         label="Link Old DPP Cases"
                                                         event-prefix="disposed-old-dpp-cases" />
                    </div>
                </div>
            @endif

            @if ($this->isHighCourt())
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">i. Criminal Cases Disposed</h4>
                        <livewire:components.court-case-linker :cases="$disposed_criminal_cases_hc"
                                                               label="Link Criminal Cases"
                                                               event-prefix="disposed-criminal-cases-hc" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">ii. Bail Applications Disposed</h4>
                        <livewire:components.court-case-linker :cases="$disposed_bail_applications_hc"
                                                               label="Link Bail Applications"
                                                               event-prefix="disposed-bail-applications-hc" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <h4 class="font-semibold text-gray-700">iii. Criminal Appeals Disposed</h4>
                        <livewire:components.court-case-linker :cases="$disposed_criminal_appeals_hc"
                                                               label="Link Criminal Appeals"
                                                               event-prefix="disposed-criminal-appeals-hc" />
                    </div>
                </div>
            @endif

            <!-- Part D - Pending Cases -->
            <h3 class="text-lg font-bold text-gray-800">Part D - Cases/Applications Pending at End of Quarter</h3>

            @if ($this->isMagistrateCourt())
                <div class="flex flex-col gap-2">
                    <label>Criminal Charges Pending</label>
                    <input wire:model='pending_criminal_charges'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>

                <div class="flex flex-col gap-2">
                    <label>Remand Applications Pending</label>
                    <input wire:model='pending_remand_applications'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>

                <div class="flex flex-col gap-2">
                    <label>Continued Detention Applications Pending</label>
                    <input wire:model='pending_continued_detention'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>

                <div class="flex flex-col gap-2">
                    <label>Private Complaints Pending</label>
                    <input wire:model='pending_private_complaints'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>

                <div class="flex flex-col gap-2">
                    <label>Old DPP Cases Pending</label>
                    <input wire:model='pending_old_dpp_cases'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>
            @endif

            @if ($this->isHighCourt())
                <div class="flex flex-col gap-2">
                    <label>Criminal Cases Pending</label>
                    <input wire:model='pending_criminal_cases_hc'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>

                <div class="flex flex-col gap-2">
                    <label>Bail Applications Pending</label>
                    <input wire:model='pending_bail_applications'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>

                <div class="flex flex-col gap-2">
                    <label>Criminal Appeals Pending</label>
                    <input wire:model='pending_criminal_appeals'
                           type="number"
                           min="0"
                           placeholder="Enter Number"
                           required />
                </div>
            @endif

            <!-- Additional Fields -->
            <div class="flex flex-col gap-2">
                <x-forms.file-multi-input wire:model='files'
                                          :multiple="true"
                                          label='Upload files (Optional)' />
            </div>

            <div class="flex flex-col gap-2">
                <label for="recipient">Receiving Agency</label>
                <x-select wire:model='recipient'
                          :options="$this->recipients"
                          option-label="name"
                          option-value="id"
                          placeholder="Select Recipient" />
            </div>

            <button wire:loading.class='animate-pulse'
                    wire:target='submit'
                    type="submit"
                    class="btn2 md:w-full">
                <span wire:loading.remove
                      wire:target='submit'>Create Return</span>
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
