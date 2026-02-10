<div x-data="{
    inmateStep: 1,
}"
     class="max-h-[95%] w-full max-w-4xl overflow-y-auto bg-white">
    <div class="sticky top-0 grid grid-cols-3 border-b-2 border-gray-300 bg-white p-4">
        <h3>Create Inmate</h3>
        <div class="flex items-center justify-center gap-2">
            <template x-for="i in 3"
                      :key="i">
                <button x-on:click="inmateStep = i"
                        class="h-4 w-4 rounded-full"
                        :class="inmateStep === i ? 'bg-blue-950' : 'bg-gray-300'"
                        :aria-label="'Page ' + i">
                </button>
            </template>
        </div>
        <div class="flex justify-end">
            <button x-on:click="inmate = false"
                    type="button">
                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-6">
                    <path fill-rule="evenodd"
                          d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z"
                          clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
    </div>
    <x-layouts.errors />
    <section x-cloak
             x-show="inmateStep == 1"
             class="flex flex-col gap-4 p-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <input type="text"
                   placeholder="Inmate Custody Number"
                   wire:model="custody_number"
                   required=""
                   value="">
            <input type="text"
                   placeholder="Name of Inmate"
                   wire:model="name"
                   required=""
                   value="">
            <div class="flex flex-col gap-1">
                <label>Date of Admission</label>
                <input type="date"
                       wire:model="date_of_admission"
                       max="{{ now()->toDateString() }}"
                       required=""
                       value="">
            </div>
            <div class="flex flex-col gap-1">
                <label>Date of Arraignment</label>
                <input type="date"
                       wire:model="date_of_arraignment"
                       max="{{ now()->toDateString() }}"
                       required=""
                       value="">
            </div>
            <div class="flex flex-col gap-1">
                <label>Date of Sentence</label>
                <input type="date"
                       wire:model="date_of_sentence"
                       max="{{ now()->toDateString() }}"
                       required=""
                       value="">
            </div>
            <select wire:model="gender"
                    required="">
                <option value="">Select Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
            </select>
            <select wire:model="marital_status"
                    required="">
                <option value="">Select Marital Status</option>
                <option value="Single">Single</option>
                <option value="Married">Married</option>
                <option value="Divorced">Divorced</option>
                <option value="Widow/Widower">Widow/Widower</option>
            </select>
            <input type="text"
                   placeholder="Contact Address"
                   wire:model="contact_address"
                   required=""
                   value="">
            <div class="flex flex-col gap-2">
                <input type="text"
                       placeholder="Permanent Home Address"
                       wire:model="permanent_address"
                       required=""
                       value="">
                <small class="text-xs text-gray-600">(Leave blank if same as Contact Address)</small>
            </div>
            <input type="text"
                   placeholder="Residential LGA"
                   wire:model="residential_lga"
                   required=""
                   value="">
            <input type="text"
                   placeholder="Phone Number/Email"
                   wire:model="phone_email"
                   required=""
                   value="">
        </div>
        <x-forms.image-multi-input label="Image of Inmate"
                                   name="image"
                                   accept="image/*" />
        <button x-on:click="inmateStep = 2"
                type="button"
                class="w-full bg-blue-950 py-2 text-lg font-semibold text-white">Next</button>
    </section>

    <section x-cloak
             x-show="inmateStep == 2"
             class="flex flex-col gap-4 p-4">
        <h3>Next of Kin Details</h3>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <input type="text"
                   placeholder="Name of Next of Kin"
                   wire:model="next_of_kin_name"
                   required=""
                   value="">
            <input type="text"
                   placeholder="Address of Next of Kin"
                   wire:model="next_of_kin_address"
                   required=""
                   value="">
            <input type="text"
                   placeholder="Phone Number/Email"
                   wire:model="next_of_kin_phone_email"
                   required=""
                   value="">
            <input type="text"
                   placeholder="Relationship with Next of Kin"
                   wire:model="next_of_kin_relationship"
                   required=""
                   value="">
        </div>
        <div class="flex flex-col gap-2 md:flex-row">
            <button x-on:click="inmateStep = 1"
                    type="button"
                    class="w-full border-2 border-blue-950 bg-white py-2 text-lg font-semibold text-blue-950 md:w-1/2">Previous</button>
            <button x-on:click="inmateStep = 3"
                    type="button"
                    class="w-full bg-blue-950 py-2 text-lg font-semibold text-white md:w-1/2">Next</button>
        </div>
    </section>

    <section x-cloak
             x-show="inmateStep == 3"
             class="flex flex-col gap-4 p-4">
        <h3>Court/Offence Details</h3>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="flex flex-col gap-2">
                <label for="courtName">Court Name</label>
                <div class="relative">
                    <x-select wire:model.live='court_name'
                              placeholder="Search or Select Court(s)"
                              :options="$this->courts"
                              option-label="name"
                              option-value="value" />
                </div>
            </div>
            <input type="text"
                   placeholder="Charge/Information Number"
                   wire:model="charge_number"
                   required=""
                   value="">
            <input type="text"
                   placeholder="Name of Judge/Magistrate"
                   wire:model="judge_magistrate_name"
                   required=""
                   value="">
            @if ($court_name)
                <div class="flex flex-col gap-2">
                    <label for="judicialDivision">Judicial Division/Magisterial District</label>
                    <div class="relative">
                        <x-select wire:model='judicial_division'
                                  placeholder="Select Judicial Division"
                                  :options="$this->courtDivisions"
                                  option-label="name"
                                  option-value="name" />
                    </div>
                </div>
            @endif
            <input type="text"
                   placeholder="Section of the Law"
                   wire:model="section_of_law"
                   required=""
                   value="">
            <input type="text"
                   placeholder="Name of Prosecuting Agency"
                   wire:model="prosecuting_agency"
                   required=""
                   value="">
            <select wire:model.live="category"
                    required="">
                <option value="">Select Category of Inmate</option>
                @foreach ($this->categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="status"
                    required="">
                <option value="">Nature of Case Disposal</option>
                @foreach ($this->statuses as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </select>
            @if ($othersStatusId && (int) $status === $othersStatusId)
                <div class="flex flex-col gap-2">
                    <label for="customStatus">Specify Nature of Case Disposal</label>
                    <input id="customStatus"
                           type="text"
                           wire:model="custom_status"
                           required>
                    @error('custom_status')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
            @endif
            @if ((int) $category === \App\InmateCategory::CONVICTED->value)
                <div class="flex flex-col gap-2">
                    <label for="convictionTerm">Conviction Term</label>
                    <select id="convictionTerm"
                            wire:model="term"
                            required>
                        <option value="">Select Term</option>
                        @foreach ($convictionTerms as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="flex flex-col gap-1">
                <label>Date of Release from Custody</label>
                <input type="date"
                       wire:model="date_of_release"
                       value="">
            </div>

        </div>
        <div class="flex flex-col gap-2">
            <label>Offence(s)</label>
            <div class="relative">
                <x-select wire:model='offences'
                          placeholder="Search or Select offence(s)"
                          :async-data="route('api.offences')"
                          option-label="name"
                          option-value="id"
                          option-description="section"
                          multiselect>
                    <x-slot name="afterOptions"
                            class="flex flex-col justify-center p-2"
                            x-show="displayOptions.length === 0">
                        <span class="mb-1 text-sm"
                              x-html="`Create Offence <b>${search}</b>?`"></span>
                        <livewire:app.offences.create x-bind:name="search" />
                    </x-slot>
                </x-select>
            </div>
        </div>
        <textarea placeholder="Sentence"
                  wire:model="sentence"
                  required=""
                  class="w-full"></textarea>
        <textarea placeholder="Remarks"
                  wire:model="remark"
                  required=""
                  class="w-full"></textarea>
        <div class="flex flex-col gap-2 md:flex-row">
            <button x-on:click="inmateStep = 2"
                    type="button"
                    class="w-full border-2 border-blue-950 bg-white py-2 text-lg font-semibold text-blue-950 md:w-1/2">Previous</button>
            <button wire:click='create'
                    wire:loading.class='animate-pulse'
                    wire:target='create'
                    class="w-full bg-blue-950 py-2 text-lg font-semibold text-white md:w-1/2">
                <span wire:loading.remove
                      wire:target='create'>Submit</span>
                <span wire:loading
                      wire:target='create'>Creating...</span>
            </button>
        </div>
    </section>
</div>
