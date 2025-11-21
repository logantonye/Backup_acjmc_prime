<div x-data="{
    reportStep: 1,
}"
     class="max-h-[95%] w-full max-w-6xl overflow-y-auto bg-white">
    <div class="grid grid-cols-3 items-center justify-between border-b-2 border-gray-300 p-4">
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
        <div class="flex flex-row-reverse">
            <button x-on:click="podReport = false">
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

    <!-- Error Display -->
    @if ($errors->any())
        <div class="mx-4 mt-4 rounded-lg border border-red-200 bg-red-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400"
                         viewBox="0 0 20 20"
                         fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                              clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Please correct the following errors:</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <form x-cloak
          x-show="reportStep == 1"
          x-on:submit.prevent="reportStep = 2"
          class="grid gap-4 p-4 md:grid-cols-2">
        <div class="flex flex-col gap-4 border-gray-300 md:border-r-2 md:pr-4">
            <input required
                   type="text"
                   wire:model="report_title"
                   placeholder="Title of Report">
            <div class="flex flex-col gap-2">
                <label for="date_of_visit">Date of Visit</label>
                <input required
                       type="date"
                       wire:model="date_of_visit"
                       placeholder="Date of Visit">
            </div>
            <div class="flex flex-col gap-2">
                <label for="facility_name">Name of Facility Visited</label>
                <input required
                       type="text"
                       wire:model="facility_name"
                       placeholder="Name of Facility">
            </div>
            <div class="flex flex-col gap-2">
                <label for="">Period Of Report (Start and End
                    Date)</label>
                <input required
                       type="date"
                       wire:model="report_start_date"
                       max="2025-09-19"><input required
                       type="date"
                       wire:model="report_end_date"
                       max="2025-09-19">
            </div>
            {{-- <div class="flex flex-col gap-2">
                <label for="detention_place">Detention Place</label>
                <input required
                       wire:model="detention_place"
                       placeholder="Enter Place of Detention"
                       class="rounded border p-2"
                       type="text">
            </div> --}}
            <div class="flex flex-col gap-2">
                <label for="number_of_arrests">Number of Arrests</label>
                <input required
                       type="number"
                       wire:model="number_of_arrests"
                       placeholder="Number of Arrests"
                       min="0">
            </div>
            <div class="flex flex-col gap-2">
                <label for="number_of_bail_granted">Number of Bail Granted</label>
                <input required
                       type="number"
                       wire:model="number_of_bail_granted"
                       placeholder="Number of Bail Granted"
                       min="0">
            </div>
            <div class="flex flex-col gap-2">
                <label for="number_of_cases_charged">Number of Cases Charged to Court</label>
                <input required
                       type="number"
                       wire:model="number_of_cases_charged"
                       placeholder="Number of Cases Charged to Court"
                       min="0">
            </div>
            <div class="flex flex-col gap-2">
                <label for="number_of_transferred_cases">Number of Transferred Cases</label>
                <input required
                       type="number"
                       wire:model="number_of_transferred_cases"
                       placeholder="Number of Transferred Cases"
                       min="0">
            </div>
            <div class="flex flex-col gap-2">
                <label for="number_of_suspects_in_detention">Number of Suspects in Detention</label>
                <input required
                       type="number"
                       wire:model="number_of_suspects_in_detention"
                       placeholder="Number of Suspects in Detention"
                       min="0">
            </div>
        </div>
        <div class="flex flex-col gap-6">
            {{-- <h3 class="border-t pt-4 md:border-t-0 md:pt-0">Order/Directives</h3>
            <div class="flex flex-col gap-2">
                <label for="number_of_directives_affected">Number of Directives Affected</label>
                <input required
                       type="number"
                       wire:model="number_of_directives_affected"
                       placeholder="Number of Directives Affected"
                       min="0">
            </div>
            <div class="flex flex-col gap-2"><label for="order_of_remand">Order of Remand in Correctional
                    Facilities</label><input required
                       type="number"
                       wire:model="order_of_remand"
                       placeholder="Order of Remand in Correctional Facilities"
                       min="0"></div>
            <div class="flex flex-col gap-2">
                <label for="directive_improved_healthcare">Directive for Improved Health
                    Care</label>
                <input required
                       type="number"
                       wire:model="directive_improved_healthcare"
                       placeholder="Directive for Improved Health Care"
                       min="0">
            </div>
            <div class="flex flex-col gap-2">
                <label for="directive_release_unknown_offences">Directive for Release of Persons Who have
                    Committed Offences Unknown to Law</label>
                <input required
                       type="number"
                       wire:model="directive_release_unknown_offences"
                       placeholder="Directive for Release of Persons Who have Committed Offences Unknown to Law"
                       min="0">
            </div>
            <div class="flex flex-col gap-2"><label for="directive_release_minors">Directive for Release of Minor(s)
                </label><input required
                       type="number"
                       wire:model="directive_release_minors"
                       placeholder="Directive for Release of Minor(s)"
                       min="0"></div>
            <div class="flex flex-col gap-2">
                <label for="order_of_arraignment">Order of Arraignment</label>
                <input required
                       type="number"
                       wire:model="order_of_arraignment"
                       placeholder="Order of Arraignment"
                       min="0">
            </div>
            <div class="flex flex-col gap-2">
                <label for="order_granting_bail">Order Granting Bail</label>
                <input required
                       type="number"
                       wire:model="order_granting_bail"
                       placeholder="Order Granting Bail"
                       min="0">
            </div>
            <div class="flex flex-col gap-2">
                <label for="order_releasing_illegally_detained">Order Releasing Persons Illegally
                    Detained</label>
                <input required
                       type="number"
                       wire:model="order_releasing_illegally_detained"
                       placeholder="Order Releasing Persons Illegally Detained"
                       min="0">
            </div>
            <div class="flex flex-col gap-2">
                <label for="directive_separation_minors">Directive for the Separation of Minors from
                    Adult Detention Cell</label>
                <input required
                       type="number"
                       wire:model="directive_separation_minors"
                       placeholder="Directive for the Separation of Minors from Adult Detention Cell"
                       min="0">
            </div> --}}
            {{-- <div class="flex flex-col gap-2">
                <label for="general_comments">General Comments and Observations</label>
                <textarea wire:model="general_comments"
                          placeholder="General Comments and Observations"></textarea>
            </div> --}}
            <x-forms.file-multi-input name='files'
                                      label="Files Relating To Report"
                                      multiple />
            <button type="submit"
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
    </form>

    <form x-cloak
          x-show="reportStep == 2"
          wire:submit.prevent='create'
          class="grid gap-4 p-4 md:grid-cols-2">
        <div class="flex flex-col gap-4 md:border-r-2 md:pr-4">
            <h3 class="">Police Inspection and Other Places of Detention</h3>
            <div class="flex flex-col gap-2">
                <label for="action_taken_by_magistrate">Action Taken by Magistrate</label>
                <input required
                       type="text"
                       wire:model="action_taken_by_magistrate"
                       placeholder="Action Taken by Magistrate">
            </div>
            <div class="flex flex-col gap-2">
                <label for="magistrate_name">Name of Magistrate</label>
                <input required
                       type="text"
                       wire:model="magistrate_name"
                       placeholder="Name of Magistrate">
            </div>
            <div class="flex flex-col gap-2">
                <label for="officer_in_charge_name">Name of Officer in Charge</label>
                <input required
                       type="text"
                       wire:model="officer_in_charge_name"
                       placeholder="Name of Officer in Charge">
            </div>
            <div class="flex flex-col gap-2">
                <label for="remark">Remark</label>
                <textarea wire:model="remark"
                          placeholder="Enter your remarks here"></textarea>
            </div>
        </div>
        <div class="flex flex-col gap-6">
            <div class="flex flex-col gap-2">
                <label for="reportStatus">Receiving Agency</label>
                <x-select wire:model='recipient'
                          :options="$this->recipients"
                          option-label="name"
                          option-value="id"
                          placeholder="Select Recipient" />
            </div>
            <button type="submit"
                    wire:loading.class='animate-pulse'
                    wire:target='create'
                    class="btn2 mt-auto md:w-full">
                <span wire:loading.remove
                      wire:target='create'>Create</span>
                <span wire:loading
                      wire:target='create'>Creating...</span>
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
