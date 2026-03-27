<div class="max-h-[95%] w-full max-w-6xl overflow-y-auto bg-white">
    <div class="h-max bg-white shadow">
        <div class="flex items-center justify-between border-b-2 border-gray-300 p-4">
            <h3 class="text-xl font-semibold text-blue-950">Create Pre-Sentence Fast Delivery Form</h3>
        </div>
        <div class="p-4">
            {{-- Form content will be added here --}}
            <div class="rounded-lg bg-white p-6 shadow">
                <div class="mb-6"></div>
                <div class="p-6">
                    <div class="space-y-8">
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h3 class="text-lg font-semibold text-gray-900">Court and Officer Information</h3>
                            </div>
                            <div class="space-y-6 p-6">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <label for="court_name"
                                               class="block text-sm font-medium text-gray-700">Name of Court</label>
                                        <input type="text"
                                               id="court_name"
                                               wire:model="court_name"
                                               class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('court_name')
                                            <span class="text-sm text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="officer_name"
                                               class="block text-sm font-medium text-gray-700">Name of Non-Custodial
                                            Officer</label>
                                        <input type="text"
                                               id="officer_name"
                                               wire:model="officer_name"
                                               class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('officer_name')
                                            <span class="text-sm text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="officer_rank"
                                               class="block text-sm font-medium text-gray-700">Rank &amp; Official
                                            Number</label>
                                        <input type="text"
                                               id="officer_rank"
                                               wire:model="officer_rank"
                                               class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('officer_rank')
                                            <span class="text-sm text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="office_address"
                                               class="block text-sm font-medium text-gray-700">Office Address</label>
                                        <input type="text"
                                               id="office_address"
                                               wire:model="office_address"
                                               class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('office_address')
                                            <span class="text-sm text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2 md:col-span-2">
                                        <label for="information_sources"
                                               class="block text-sm font-medium text-gray-700">Source/s of information
                                            for this report</label>
                                        <textarea id="information_sources"
                                                  wire:model="information_sources"
                                                  rows="3"
                                                  class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                                  required></textarea>
                                        @error('information_sources')
                                            <span class="text-sm text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h3 class="text-lg font-semibold text-gray-900">Defendant Information</h3>
                            </div>
                            <div class="space-y-6 p-6">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <label for="defendant_name"
                                               class="block text-sm font-medium text-gray-700">Defendant's Name</label>
                                        <input type="text"
                                               id="defendant_name"
                                               wire:model="defendant_name"
                                               class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('defendant_name')
                                            <span class="text-sm text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="residential_address"
                                               class="block text-sm font-medium text-gray-700">Residential
                                            Address</label>
                                        <input type="text"
                                               id="residential_address"
                                               wire:model="residential_address"
                                               class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('residential_address')
                                            <span class="text-sm text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="mb-6"></div>
                    <div class="p-6">
                        <div class="space-y-8">
                            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Personal and Case Information</h3>
                                </div>
                                <div class="space-y-6 p-6">
                                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                        <div class="space-y-2">
                                            <label for="date_of_birth"
                                                   class="block text-sm font-medium text-gray-700">Date of Birth</label>
                                            <input type="date"
                                                   id="date_of_birth"
                                                   wire:model="date_of_birth"
                                                   class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                                   required>
                                            @error('date_of_birth')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label for="age"
                                                   class="block text-sm font-medium text-gray-700">Age</label>
                                            <input type="number"
                                                   id="age"
                                                   wire:model="age"
                                                   class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                                   required>
                                            @error('age')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label for="gender"
                                                   class="block text-sm font-medium text-gray-700">Gender</label>
                                            <select id="gender"
                                                    wire:model="gender"
                                                    class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                                    required>
                                                <option value="">Select Gender</option>
                                                <option value="male">Male</option>
                                                <option value="female">Female</option>
                                                <option value="other">Other</option>
                                            </select>
                                            @error('gender')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label for="charge_number"
                                                   class="block text-sm font-medium text-gray-700">Charge
                                                Number</label>
                                            <input type="text"
                                                   id="charge_number"
                                                   wire:model="charge_number"
                                                   class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                                   required>
                                            @error('charge_number')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label for="arresting_agency"
                                                   class="block text-sm font-medium text-gray-700">Arresting
                                                Agency</label>
                                            <input type="text"
                                                   id="arresting_agency"
                                                   wire:model="arresting_agency"
                                                   class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                                   required>
                                            @error('arresting_agency')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-gray-700">Previous
                                                conviction/s?</label>
                                            <div class="flex gap-6 rounded-lg border border-gray-300 bg-white p-4">
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="previous_conviction"
                                                           id="conviction_yes"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="yes">
                                                    <label for="conviction_yes"
                                                           class="ml-3 text-sm text-gray-700">Yes</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="previous_conviction"
                                                           id="conviction_no"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="no">
                                                    <label for="conviction_no"
                                                           class="ml-3 text-sm text-gray-700">No</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="previous_conviction"
                                                           id="conviction_dont_know"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="dont_know">
                                                    <label for="conviction_dont_know"
                                                           class="ml-3 text-sm text-gray-700">Don't Know</label>
                                                </div>
                                            </div>
                                            @error('previous_conviction')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2 md:col-span-2">
                                            <label for="conviction_details"
                                                   class="block text-sm font-medium text-gray-700">If YES, give
                                                detail</label>
                                            <textarea id="conviction_details"
                                                      wire:model="conviction_details"
                                                      rows="3"
                                                      class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                            @error('conviction_details')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-gray-700">Does defendant
                                                accept responsibility for the current offence/s?</label>
                                            <div class="flex gap-6 rounded-lg border border-gray-300 bg-white p-4">
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="accepts_responsibility"
                                                           id="responsibility_yes"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="yes">
                                                    <label for="responsibility_yes"
                                                           class="ml-3 text-sm text-gray-700">Yes</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="accepts_responsibility"
                                                           id="responsibility_no"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="no">
                                                    <label for="responsibility_no"
                                                           class="ml-3 text-sm text-gray-700">No</label>
                                                </div>
                                            </div>
                                            @error('accepts_responsibility')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2 md:col-span-2">
                                            <label for="offence_summary"
                                                   class="block text-sm font-medium text-gray-700">Brief summary of
                                                defendant's view of current offence/s</label>
                                            <textarea id="offence_summary"
                                                      wire:model="offence_summary"
                                                      rows="3"
                                                      class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                                      required></textarea>
                                            @error('offence_summary')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="mb-6"></div>
                    <div class="p-6">
                        <div class="space-y-8">
                            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Analysis and Recommendations</h3>
                                </div>
                                <div class="space-y-6 p-6">
                                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                        <div class="space-y-2 md:col-span-2">
                                            <label for="offending_pattern"
                                                   class="block text-sm font-medium text-gray-700">Any identifiable
                                                pattern of offending behaviour and related risk issues?</label>
                                            <textarea id="offending_pattern"
                                                      wire:model="offending_pattern"
                                                      rows="3"
                                                      class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                                      required></textarea>
                                            @error('offending_pattern')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-gray-700">Is the defendant
                                                motivated to comply with a non-custodial sentence?</label>
                                            <div class="flex gap-6 rounded-lg border border-gray-300 bg-white p-4">
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="motivated_to_comply"
                                                           id="motivated_yes"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="yes">
                                                    <label for="motivated_yes"
                                                           class="ml-3 text-sm text-gray-700">Yes</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="motivated_to_comply"
                                                           id="motivated_no"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="no">
                                                    <label for="motivated_no"
                                                           class="ml-3 text-sm text-gray-700">No</label>
                                                </div>
                                            </div>
                                            @error('motivated_to_comply')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2 md:col-span-2">
                                            <label for="victim_issues"
                                                   class="block text-sm font-medium text-gray-700">Any victim-related
                                                issues, including defendant's understanding/appreciation of
                                                these?</label>
                                            <textarea id="victim_issues"
                                                      wire:model="victim_issues"
                                                      rows="3"
                                                      class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                                      required></textarea>
                                            @error('victim_issues')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2 md:col-span-2">
                                            <label for="offending_analysis"
                                                   class="block text-sm font-medium text-gray-700">Non-Custodial
                                                Officer's analysis of current (and any previous) offending
                                                behaviour</label>
                                            <textarea id="offending_analysis"
                                                      wire:model="offending_analysis"
                                                      rows="3"
                                                      class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                                      required></textarea>
                                            @error('offending_analysis')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-gray-700">Employment
                                                Status</label>
                                            <div class="space-y-3 rounded-lg border border-gray-300 bg-white p-4">
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="employment_status"
                                                           id="employed"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="employed">
                                                    <label for="employed"
                                                           class="ml-3 text-sm text-gray-700">Employed</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="employment_status"
                                                           id="self_employed"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="self_employed">
                                                    <label for="self_employed"
                                                           class="ml-3 text-sm text-gray-700">Self Employed</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="employment_status"
                                                           id="unemployed"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="unemployed">
                                                    <label for="unemployed"
                                                           class="ml-3 text-sm text-gray-700">Unemployed</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="employment_status"
                                                           id="student"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="student">
                                                    <label for="student"
                                                           class="ml-3 text-sm text-gray-700">Student</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="employment_status"
                                                           id="other_employment"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="other">
                                                    <label for="other_employment"
                                                           class="ml-3 text-sm text-gray-700">Other</label>
                                                </div>
                                            </div>
                                            @error('employment_status')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-gray-700"
                                                   for="employment_details">Employment Details</label>
                                            <textarea id="employment_details"
                                                      wire:model="employment_details"
                                                      rows="3"
                                                      class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                            @error('employment_details')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-gray-700">Marital
                                                Status</label>
                                            <div class="space-y-3 rounded-lg border border-gray-300 bg-white p-4">
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="marital_status"
                                                           id="married"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="married">
                                                    <label for="married"
                                                           class="ml-3 text-sm text-gray-700">Married</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="marital_status"
                                                           id="widow"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="widow">
                                                    <label for="widow"
                                                           class="ml-3 text-sm text-gray-700">Widow</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="marital_status"
                                                           id="widower"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="widower">
                                                    <label for="widower"
                                                           class="ml-3 text-sm text-gray-700">Widower</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="marital_status"
                                                           id="single"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="single">
                                                    <label for="single"
                                                           class="ml-3 text-sm text-gray-700">Single</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input type="radio"
                                                           wire:model="marital_status"
                                                           id="divorced"
                                                           class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                                           value="divorced">
                                                    <label for="divorced"
                                                           class="ml-3 text-sm text-gray-700">Divorced</label>
                                                </div>
                                            </div>
                                            @error('marital_status')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-gray-700"
                                                   for="children_count">How many Children?</label>
                                            <input type="number"
                                                   id="children_count"
                                                   wire:model="children_count"
                                                   class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                                   min="0">
                                            @error('children_count')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2 md:col-span-2">
                                            <label for="background_info"
                                                   class="block text-sm font-medium text-gray-700">Other relevant
                                                background information including physical/mental health, financial or
                                                accommodation issues, addictions, significant relationships,
                                                associates/peers, other responsibilities, interests, use of leisure time
                                                etc</label>
                                            <textarea id="background_info"
                                                      wire:model="background_info"
                                                      rows="3"
                                                      class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                            @error('background_info')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2 md:col-span-2">
                                            <label for="support_factors"
                                                   class="block text-sm font-medium text-gray-700">Factors that may
                                                support the defendant in avoiding further offending behaviour</label>
                                            <textarea id="support_factors"
                                                      wire:model="support_factors"
                                                      rows="3"
                                                      class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                            @error('support_factors')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2 md:col-span-2">
                                            <label for="officer_conclusion"
                                                   class="block text-sm font-medium text-gray-700">Non-Custodial
                                                Officer's conclusion and proposal to the Court</label>
                                            <textarea id="officer_conclusion"
                                                      wire:model="officer_conclusion"
                                                      rows="3"
                                                      class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                            @error('officer_conclusion')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2 md:col-span-2">
                                            <label for="adjournment_details"
                                                   class="block text-sm font-medium text-gray-700">If further
                                                adjournment is requested, give details of proposal</label>
                                            <textarea id="adjournment_details"
                                                      wire:model="adjournment_details"
                                                      rows="3"
                                                      class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                            @error('adjournment_details')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label for="submission_date"
                                                   class="block text-sm font-medium text-gray-700">Date of
                                                submission</label>
                                            <input type="date"
                                                   id="submission_date"
                                                   wire:model="submission_date"
                                                   class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                                   required>
                                            @error('submission_date')
                                                <span class="text-sm text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <x-layouts.errors />
                        <div class="mt-8 flex items-center justify-center">
                            <button wire:click='save'
                                    wire:loading.attr="disabled"
                                    class="inline-flex items-center rounded-lg border border-transparent bg-blue-950 px-6 py-3 text-base font-medium text-white transition-colors hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50">
                                <span wire:loading.remove>Submit Form</span>
                                <span wire:loading>Submitting...</span>
                                <svg wire:loading.remove
                                     xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor"
                                     aria-hidden="true"
                                     data-slot="icon"
                                     class="ml-2 h-5 w-5">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="m8.25 4.5 7.5 7.5-7.5 7.5"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Form ends here --}}
            </div>
        </div>
    </div>
