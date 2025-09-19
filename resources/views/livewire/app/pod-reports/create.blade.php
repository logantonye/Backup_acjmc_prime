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
    <form x-cloak
          x-show="reportStep == 1"
          x-on:submit.prevent="reportStep = 2"
          class="grid gap-4 p-4 md:grid-cols-2">
        <div class="flex flex-col gap-4 border-gray-300 md:border-r-2 md:pr-4">
            <input required
                   type="text"
                   name="report_title"
                   placeholder="Title of Report">
            <div class="flex flex-col gap-2">
                <label for="reportType">Date of Visit</label>
                <input required
                       type="date"
                       name="report_title"
                       placeholder="Date of Visit"
                       value="">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Name of Facility Visit</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Name of Facility">
            </div>
            <div class="flex flex-col gap-2">
                <label for="">Period Of Report (Start and End
                    Date)</label>
                <input required
                       type="date"
                       name="report_start"
                       value=""
                       max="2025-09-19"><input required
                       type="date"
                       name="report_end"
                       max="2025-09-19"
                       value="">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Detention Place</label>
                <input required
                       aria-label="Assignee"
                       placeholder="Enter Place of Detention"
                       class="rounded border p-2"
                       id="headlessui-combobox-input-:rk:"
                       role="combobox"
                       type="text"
                       aria-expanded="false"
                       aria-autocomplete="list"
                       data-headlessui-state=""
                       value="">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Number of Arrests</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Number of Arrests">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Number of Bail Granted</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Number of Bail Granted">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Number of Cases Charged to Court</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Number of Cases Charged to Court">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Number of Transfered Cases</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Number of Transfered Cases">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Number of Suspects in Detention</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Number of Suspects in Detention">
            </div>
        </div>
        <div class="flex flex-col gap-6">
            <h3 class="border-t pt-4 md:border-t-0 md:pt-0">Order/Directives</h3>
            <div class="flex flex-col gap-2">
                <label for="reportType">Number of Directives Affected</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Number of Directives Affected">
            </div>
            <div class="flex flex-col gap-2"><label for="reportType">Order of Remand in Correctional
                    Facilities</label><input required
                       type="text"
                       name="report_title"
                       placeholder="Order of Remand in Correctional Facilities"></div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Directive for Improved Health
                    Care</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Directive for Improved Health Care">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Directive for Release of Persons Who have
                    Commited Offences Unknown to Law</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Directive for Release of Persons Who have Commited Offences Unknown to Law">
            </div>
            <div class="flex flex-col gap-2"><label for="reportType">Directive for Release of Minor(s)
                </label><input required
                       type="text"
                       name="report_title"
                       placeholder="Directive for Release of Minor(s) "></div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Order of Arraignment</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Order of Arraignment">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Order Granting Bail</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Order Granting Bail">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Order Releasing Persons Illegaly
                    Detained</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Order Releasing Persons Illegaly Detained">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Directive for the Seperation of Minors from
                    Adult Detention cell</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Directive for the Seperation of Minors from Adult Detention cell">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">General Comments and Observations</label>
                <textarea name="report_title"
                          placeholder="General Comments and Observations">dfghjklkjhgf</textarea>
            </div>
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
                <label for="reportType">Action Taken by Magistrate</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Action Taken by Magistrate">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Name of Magistrate</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Name of Magistrate">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportType">Name of Officer in Charge</label>
                <input required
                       type="text"
                       name="report_title"
                       placeholder="Name of Officer in Charge">
            </div>
            <div class="flex flex-col gap-2">
                <label for="reportStatus">Remark</label>
                <textarea name="report_title"
                          placeholder="Date of Submission"></textarea>
            </div>
        </div>
        <div class="flex flex-col gap-6">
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
