<div class="max-h-[95%] w-full max-w-6xl overflow-y-auto bg-white">
    <div class="h-max bg-white shadow">
        <div class="flex items-center justify-between border-b-2 border-gray-300 p-4">
            <h3 class="text-xl font-semibold text-blue-950">Create Pre-Sentence Supervision Intake Form</h3>
        </div>
        <div class="p-4">
            <form wire:submit="save"
                  class="space-y-8">
                {{-- Page 1: Officer and Defendant Information --}}
                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="space-y-8">
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h3 class="text-lg font-semibold text-gray-900">Supervising Officer Information</h3>
                            </div>
                            <div class="space-y-6 p-6">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <label for="officer_name"
                                               class="block text-sm font-medium text-gray-700">Name of Supervising
                                            Officer</label>
                                        <input type="text"
                                               id="officer_name"
                                               wire:model="officer_name"
                                               class="@error('officer_name') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('officer_name')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="officer_rank"
                                               class="block text-sm font-medium text-gray-700">Rank and Official
                                            Number</label>
                                        <input type="text"
                                               id="officer_rank"
                                               wire:model="officer_rank"
                                               class="@error('officer_rank') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('officer_rank')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="officer_phone"
                                               class="block text-sm font-medium text-gray-700">Phone Number</label>
                                        <input type="tel"
                                               id="officer_phone"
                                               wire:model="officer_phone"
                                               class="@error('officer_phone') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('officer_phone')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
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
                                               class="@error('defendant_name') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('defendant_name')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="offences"
                                               class="block text-sm font-medium text-gray-700">Offence/s</label>
                                        <input type="text"
                                               id="offences"
                                               wire:model="offences"
                                               class="@error('offences') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('offences')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="charge_numbers"
                                               class="block text-sm font-medium text-gray-700">Charge Number/s</label>
                                        <input type="text"
                                               id="charge_numbers"
                                               wire:model="charge_numbers"
                                               class="@error('charge_numbers') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('charge_numbers')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="arrest_date"
                                               class="block text-sm font-medium text-gray-700">Date of Arrest</label>
                                        <input type="date"
                                               id="arrest_date"
                                               wire:model="arrest_date"
                                               class="@error('arrest_date') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('arrest_date')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="arrest_place"
                                               class="block text-sm font-medium text-gray-700">Place of Arrest</label>
                                        <input type="text"
                                               id="arrest_place"
                                               wire:model="arrest_place"
                                               class="@error('arrest_place') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('arrest_place')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Page 2: Personal and Location Information --}}
                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="space-y-8">
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h3 class="text-lg font-semibold text-gray-900">Personal Information</h3>
                            </div>
                            <div class="space-y-6 p-6">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <label for="date_of_birth"
                                               class="block text-sm font-medium text-gray-700">Date of Birth</label>
                                        <input type="date"
                                               id="date_of_birth"
                                               wire:model="date_of_birth"
                                               class="@error('date_of_birth') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('date_of_birth')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="age"
                                               class="block text-sm font-medium text-gray-700">Age</label>
                                        <input type="number"
                                               id="age"
                                               wire:model="age"
                                               class="@error('age') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required
                                               min="1"
                                               max="120">
                                        @error('age')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="gender"
                                               class="block text-sm font-medium text-gray-700">Gender</label>
                                        <select id="gender"
                                                wire:model="gender"
                                                class="@error('gender') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                                required>
                                            <option value="">Select Gender</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                        @error('gender')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="address"
                                               class="block text-sm font-medium text-gray-700">Residential
                                            Address</label>
                                        <input type="text"
                                               id="address"
                                               wire:model="address"
                                               class="@error('address') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('address')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h3 class="text-lg font-semibold text-gray-900">Location Information</h3>
                            </div>
                            <div class="space-y-6 p-6">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <label for="nationality"
                                               class="block text-sm font-medium text-gray-700">Nationality</label>
                                        <input type="text"
                                               id="nationality"
                                               wire:model="nationality"
                                               class="@error('nationality') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('nationality')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="state_origin"
                                               class="block text-sm font-medium text-gray-700">State of Origin</label>
                                        <input type="text"
                                               id="state_origin"
                                               wire:model="state_origin"
                                               class="@error('state_origin') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('state_origin')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="lga"
                                               class="block text-sm font-medium text-gray-700">LGA</label>
                                        <input type="text"
                                               id="lga"
                                               wire:model="lga"
                                               class="@error('lga') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('lga')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="town"
                                               class="block text-sm font-medium text-gray-700">Town</label>
                                        <input type="text"
                                               id="town"
                                               wire:model="town"
                                               class="@error('town') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('town')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Page 3: Contact & Employment Information --}}
                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="space-y-8">
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h3 class="text-lg font-semibold text-gray-900">Contact & Employment Information</h3>
                            </div>
                            <div class="space-y-6 p-6">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <label for="phone"
                                               class="block text-sm font-medium text-gray-700">Phone Number</label>
                                        <input type="tel"
                                               id="phone"
                                               wire:model="phone"
                                               class="@error('phone') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('phone')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="email"
                                               class="block text-sm font-medium text-gray-700">Email Address</label>
                                        <input type="email"
                                               id="email"
                                               wire:model="email"
                                               class="@error('email') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
                                        @error('email')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="arresting_agency"
                                               class="block text-sm font-medium text-gray-700">Arresting Agency</label>
                                        <input type="text"
                                               id="arresting_agency"
                                               wire:model="arresting_agency"
                                               class="@error('arresting_agency') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('arresting_agency')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-gray-700">Employment
                                            Status</label>
                                        <div class="space-y-3 rounded-lg border border-gray-300 bg-white p-4">
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       id="employed"
                                                       wire:model="employment_status"
                                                       value="employed"
                                                       class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <label for="employed"
                                                       class="ml-3 text-sm text-gray-700">Employed</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       id="self_employed"
                                                       wire:model="employment_status"
                                                       value="self_employed"
                                                       class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <label for="self_employed"
                                                       class="ml-3 text-sm text-gray-700">Self Employed</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       id="unemployed"
                                                       wire:model="employment_status"
                                                       value="unemployed"
                                                       class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <label for="unemployed"
                                                       class="ml-3 text-sm text-gray-700">Unemployed</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       id="student"
                                                       wire:model="employment_status"
                                                       value="student"
                                                       class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <label for="student"
                                                       class="ml-3 text-sm text-gray-700">Student</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       id="other_employment"
                                                       wire:model="employment_status"
                                                       value="other"
                                                       class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <label for="other_employment"
                                                       class="ml-3 text-sm text-gray-700">Other</label>
                                            </div>
                                        </div>
                                        @error('employment_status')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="employer_details"
                                               class="block text-sm font-medium text-gray-700">Name and Address of
                                            Employer/School/College</label>
                                        <input type="text"
                                               id="employer_details"
                                               wire:model="employer_details"
                                               class="@error('employer_details') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
                                        @error('employer_details')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="annual_income"
                                               class="block text-sm font-medium text-gray-700">Estimated Annual
                                            Income</label>
                                        <input type="number"
                                               id="annual_income"
                                               wire:model="annual_income"
                                               class="@error('annual_income') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               min="0"
                                               step="0.01">
                                        @error('annual_income')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Page 4: Family and Next of Kin Information --}}
                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="space-y-8">
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h3 class="text-lg font-semibold text-gray-900">Family Information</h3>
                            </div>
                            <div class="space-y-6 p-6">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-gray-700">Marital Status</label>
                                        <div class="space-y-3 rounded-lg border border-gray-300 bg-white p-4">
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       id="married"
                                                       wire:model="marital_status"
                                                       value="married"
                                                       class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <label for="married"
                                                       class="ml-3 text-sm text-gray-700">Married</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       id="single"
                                                       wire:model="marital_status"
                                                       value="single"
                                                       class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <label for="single"
                                                       class="ml-3 text-sm text-gray-700">Single</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       id="divorced"
                                                       wire:model="marital_status"
                                                       value="divorced"
                                                       class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <label for="divorced"
                                                       class="ml-3 text-sm text-gray-700">Divorced</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       id="widow"
                                                       wire:model="marital_status"
                                                       value="widow"
                                                       class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <label for="widow"
                                                       class="ml-3 text-sm text-gray-700">Widow</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       id="widower"
                                                       wire:model="marital_status"
                                                       value="widower"
                                                       class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <label for="widower"
                                                       class="ml-3 text-sm text-gray-700">Widower</label>
                                            </div>
                                        </div>
                                        @error('marital_status')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="spouse_name"
                                               class="block text-sm font-medium text-gray-700">Name of Spouse</label>
                                        <input type="text"
                                               id="spouse_name"
                                               wire:model="spouse_name"
                                               class="@error('spouse_name') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
                                        @error('spouse_name')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="spouse_address"
                                               class="block text-sm font-medium text-gray-700">Spouse Address</label>
                                        <input type="text"
                                               id="spouse_address"
                                               wire:model="spouse_address"
                                               class="@error('spouse_address') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
                                        @error('spouse_address')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="spouse_phone"
                                               class="block text-sm font-medium text-gray-700">Spouse Phone
                                            Number</label>
                                        <input type="tel"
                                               id="spouse_phone"
                                               wire:model="spouse_phone"
                                               class="@error('spouse_phone') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
                                        @error('spouse_phone')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="children_count"
                                               class="block text-sm font-medium text-gray-700">Number of
                                            Children</label>
                                        <input type="number"
                                               id="children_count"
                                               wire:model="children_count"
                                               class="@error('children_count') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               min="0">
                                        @error('children_count')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h3 class="text-lg font-semibold text-gray-900">Next of Kin Information</h3>
                            </div>
                            <div class="space-y-6 p-6">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <label for="next_of_kin"
                                               class="block text-sm font-medium text-gray-700">Next of Kin
                                            (NOK)</label>
                                        <input type="text"
                                               id="next_of_kin"
                                               wire:model="next_of_kin"
                                               class="@error('next_of_kin') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('next_of_kin')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="nok_address"
                                               class="block text-sm font-medium text-gray-700">Address of NOK</label>
                                        <input type="text"
                                               id="nok_address"
                                               wire:model="nok_address"
                                               class="@error('nok_address') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('nok_address')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="nok_phone"
                                               class="block text-sm font-medium text-gray-700">Phone Number of
                                            NOK</label>
                                        <input type="tel"
                                               id="nok_phone"
                                               wire:model="nok_phone"
                                               class="@error('nok_phone') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('nok_phone')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Page 5: Additional Information --}}
                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="space-y-8">
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h3 class="text-lg font-semibold text-gray-900">Additional Information</h3>
                            </div>
                            <div class="space-y-6 p-6">
                                <div class="space-y-6">
                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-gray-700">Previously convicted of
                                            any offence?</label>
                                        <div class="flex gap-6 rounded-lg border border-gray-300 bg-white p-4">
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       id="conviction_yes"
                                                       wire:model="previous_conviction"
                                                       value="yes"
                                                       class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <label for="conviction_yes"
                                                       class="ml-3 text-sm text-gray-700">Yes</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       id="conviction_no"
                                                       wire:model="previous_conviction"
                                                       value="no"
                                                       class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <label for="conviction_no"
                                                       class="ml-3 text-sm text-gray-700">No</label>
                                            </div>
                                        </div>
                                        @error('previous_conviction')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="conviction_details"
                                               class="block text-sm font-medium text-gray-700">If YES, give
                                            detail</label>
                                        <textarea id="conviction_details"
                                                  wire:model="conviction_details"
                                                  rows="3"
                                                  class="@error('conviction_details') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                        @error('conviction_details')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="previous_sanctions"
                                               class="block text-sm font-medium text-gray-700">History of and
                                            compliance with previous sanctions/sentences</label>
                                        <textarea id="previous_sanctions"
                                                  wire:model="previous_sanctions"
                                                  rows="3"
                                                  class="@error('previous_sanctions') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                        @error('previous_sanctions')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="health_issues"
                                               class="block text-sm font-medium text-gray-700">Any current relevant
                                            health/mental health/disability issues?</label>
                                        <textarea id="health_issues"
                                                  wire:model="health_issues"
                                                  rows="3"
                                                  class="@error('health_issues') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                        @error('health_issues')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="mental_health_history"
                                               class="block text-sm font-medium text-gray-700">History of mental health
                                            issues, including addictions or substance misuse</label>
                                        <textarea id="mental_health_history"
                                                  wire:model="mental_health_history"
                                                  rows="3"
                                                  class="@error('mental_health_history') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                        @error('mental_health_history')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="medical_contact"
                                               class="block text-sm font-medium text-gray-700">Contact details for
                                            relevant medical practitioner/clinic/counsellor/therapist</label>
                                        <textarea id="medical_contact"
                                                  wire:model="medical_contact"
                                                  rows="3"
                                                  class="@error('medical_contact') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                        @error('medical_contact')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="background_info"
                                               class="block text-sm font-medium text-gray-700">Other relevant
                                            background information</label>
                                        <textarea id="background_info"
                                                  wire:model="background_info"
                                                  rows="3"
                                                  class="@error('background_info') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                        @error('background_info')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="support_factors"
                                               class="block text-sm font-medium text-gray-700">Factors that may support
                                            the defendant in avoiding further offending</label>
                                        <textarea id="support_factors"
                                                  wire:model="support_factors"
                                                  rows="3"
                                                  class="@error('support_factors') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                        @error('support_factors')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="court_decision"
                                               class="block text-sm font-medium text-gray-700">Court Decision /
                                            Sentence</label>
                                        <textarea id="court_decision"
                                                  wire:model="court_decision"
                                                  rows="3"
                                                  class="@error('court_decision') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                        @error('court_decision')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="further_reports"
                                               class="block text-sm font-medium text-gray-700">Any further Court
                                            adjournment or progress report/s required?</label>
                                        <textarea id="further_reports"
                                                  wire:model="further_reports"
                                                  rows="3"
                                                  class="@error('further_reports') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                        @error('further_reports')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="additional_comments"
                                               class="block text-sm font-medium text-gray-700">Any additional comments
                                            or notes on this matter</label>
                                        <textarea id="additional_comments"
                                                  wire:model="additional_comments"
                                                  rows="3"
                                                  class="@error('additional_comments') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>
                                        @error('additional_comments')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="supervision_date"
                                               class="block text-sm font-medium text-gray-700">Date of
                                            Supervision</label>
                                        <input type="date"
                                               id="supervision_date"
                                               wire:model="supervision_date"
                                               class="@error('supervision_date') border-red-500 @enderror block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                               required>
                                        @error('supervision_date')
                                            <span class="text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="flex items-center justify-center">
                            <button wire:click='save'
                                    type="button"
                                    class="inline-flex items-center rounded-lg border border-transparent bg-blue-950 px-8 py-3 text-base font-medium text-white transition-colors hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50"
                                    wire:loading.attr="disabled">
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
            </form>

            {{-- Success Message --}}
            @if (session()->has('message'))
                <div class="mt-4 rounded-md bg-green-50 p-4">
                    <div class="flex">
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">
                                {{ session('message') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
