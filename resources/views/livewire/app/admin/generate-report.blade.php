<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <!-- Report Generation Form -->
    <div class="hidden-print w-full rounded-lg bg-white p-6 shadow">
        <h2 class="mb-4 text-2xl font-bold text-gray-900">Generate Report</h2>

        <form wire:submit.prevent="generatePreview"
              class="space-y-4">
            <!-- Report Category -->
            <div>
                <label for="reportCategory"
                       class="block text-sm font-medium text-gray-700">Report Category</label>
                <select id="reportCategory"
                        wire:model.live="reportCategory"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        required>
                    <option value="">-- Select a category --</option>
                    @foreach ($categories as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
                @error('reportCategory')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            @if ($reportCategory)
                <!-- DPP Report Navigation Tabs -->
                @if ($reportCategory === 'dpp_report')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Report Section</label>
                        <div class="mt-1 flex gap-2 rounded-lg border border-gray-200 bg-gray-50 p-1">
                            @foreach (['court' => 'Court', 'police' => 'Police Divisions / Tactical Teams', 'agencies' => 'Other Law Enforcement Agencies'] as $section => $label)
                                <button type="button"
                                        wire:click="$set('dppSection', '{{ $section }}')"
                                        class="{{ $dppSection === $section ? 'bg-white text-blue-950 shadow-sm' : 'text-gray-600 hover:text-gray-900' }} flex-1 rounded-md px-3 py-2 text-sm font-medium transition-colors">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Custodial Inmates Navigation Tabs -->
                @if ($reportCategory === 'custodial_inmates')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Custodial Centre</label>
                        <div class="mt-1 flex flex-wrap gap-2 rounded-lg border border-gray-200 bg-gray-50 p-1">
                            <button type="button"
                                    wire:click="$set('custodialSection', '')"
                                    class="{{ $custodialSection === '' ? 'bg-white text-blue-950 shadow-sm' : 'text-gray-600 hover:text-gray-900' }} rounded-md px-3 py-2 text-sm font-medium transition-colors">
                                All Centres
                            </button>
                            @foreach ($this->availableCustodialCentres as $centre)
                                <button type="button"
                                        wire:click="$set('custodialSection', '{{ $centre['name'] }}')"
                                        class="{{ $custodialSection === $centre['name'] ? 'bg-white text-blue-950 shadow-sm' : 'text-gray-600 hover:text-gray-900' }} rounded-md px-3 py-2 text-sm font-medium transition-colors">
                                    {{ $centre['name'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Date Range -->
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label for="startDate"
                               class="block text-sm font-medium text-gray-700">Start Date</label>
                        <input type="date"
                               id="startDate"
                               wire:model="startDate"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        @error('startDate')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="endDate"
                               class="block text-sm font-medium text-gray-700">End Date</label>
                        <input type="date"
                               id="endDate"
                               wire:model="endDate"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        @error('endDate')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Suspects: Warrant Type & Division filters -->
                @if (in_array($reportCategory, ['police_suspects', 'other_agencies_suspects']))
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label for="warrantType"
                                   class="block text-sm font-medium text-gray-700">Type of Arrest</label>
                            <select id="warrantType"
                                    wire:model="warrantType"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Types</option>
                                <option value="with_warrant">With Warrant</option>
                                <option value="without_warrant">Without Warrant</option>
                            </select>
                        </div>

                        @if ($reportCategory === 'police_suspects')
                            <div>
                                <label for="filterType"
                                       class="block text-sm font-medium text-gray-700">Division / Tactical Team</label>
                                <select id="filterType"
                                        wire:model.live="filterType"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="all">All Divisions / Tactical Teams</option>
                                    <option value="specific">List of Divisions / Tactical Teams</option>
                                </select>
                            </div>
                        @endif
                    </div>

                    @if ($reportCategory === 'police_suspects' && $filterType === 'specific')
                        <div>
                            <label for="specificId"
                                   class="block text-sm font-medium text-gray-700">Select Division / Tactical Team</label>
                            <select id="specificId"
                                    wire:model="specificId"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Select --</option>
                                @foreach ($this->availableDivisions as $division)
                                    <option value="{{ $division['id'] }}">{{ $division['name'] }}</option>
                                @endforeach
                            </select>
                            @error('specificId')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                            @enderror
                        </div>
                    @endif
                @endif

                <!-- Convictions: Category & Court filters -->
                @if (in_array($reportCategory, ['high_court_convictions', 'high_court_family_court_convictions', 'magistrate_court_convictions', 'magistrate_court_family_convictions']))
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label for="convictCategoryFilter"
                                   class="block text-sm font-medium text-gray-700">Convict Categories</label>
                            <select id="convictCategoryFilter"
                                    wire:model.live="convictCategoryFilter"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="all">All Convicts</option>
                                <option value="specific">List of Convict Categories</option>
                            </select>
                        </div>
                        <div>
                            <label for="courtFilter"
                                   class="block text-sm font-medium text-gray-700">Court</label>
                            <select id="courtFilter"
                                    wire:model.live="courtFilter"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="all">All Courts</option>
                                <option value="specific">List of Courts</option>
                            </select>
                        </div>
                    </div>
                    @if ($convictCategoryFilter === 'specific')
                        <div>
                            <label for="convictCategoryId"
                                   class="block text-sm font-medium text-gray-700">Select Convict Category</label>
                            <select id="convictCategoryId"
                                    wire:model="convictCategoryId"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Select --</option>
                                @foreach ($this->availableConvictCategories as $category)
                                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    @if ($courtFilter === 'specific')
                        <div>
                            <label for="courtId"
                                   class="block text-sm font-medium text-gray-700">Select Court</label>
                            <select id="courtId"
                                    wire:model="courtId"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Select --</option>
                                @php
                                    $courts = in_array($reportCategory, ['high_court_convictions', 'high_court_family_court_convictions'])
                                        ? $this->availableHighCourts
                                        : $this->availableMagistrateCourts;
                                @endphp
                                @foreach ($courts as $court)
                                    <option value="{{ $court['id'] }}">{{ $court['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                @endif

                <!-- CCRR: Convict Category & Court filters -->
                @if ($reportCategory === 'ccrr_convicts')
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label for="convictCategoryFilter"
                                   class="block text-sm font-medium text-gray-700">Convict Categories</label>
                            <select id="convictCategoryFilter"
                                    wire:model.live="convictCategoryFilter"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="all">All Convicts</option>
                                <option value="specific">List of Convict Categories</option>
                            </select>
                        </div>
                        <div>
                            <label for="courtFilter"
                                   class="block text-sm font-medium text-gray-700">Convicting Court</label>
                            <select id="courtFilter"
                                    wire:model.live="courtFilter"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="all">All Courts</option>
                                <option value="specific">List of Courts</option>
                            </select>
                        </div>
                    </div>
                    @if ($convictCategoryFilter === 'specific')
                        <div>
                            <label for="convictCategoryId"
                                   class="block text-sm font-medium text-gray-700">Select Convict Category</label>
                            <select id="convictCategoryId"
                                    wire:model="convictCategoryId"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Select --</option>
                                @foreach ($this->availableConvictCategories as $category)
                                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    @if ($courtFilter === 'specific')
                        <div>
                            <label for="courtId"
                                   class="block text-sm font-medium text-gray-700">Select Court</label>
                            <select id="courtId"
                                    wire:model="courtId"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Select --</option>
                                @foreach (array_merge($this->availableHighCourts, $this->availableMagistrateCourts) as $court)
                                    <option value="{{ $court['id'] }}">{{ $court['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                @endif

                <!-- Returns: Court filter -->
                @if (in_array($reportCategory, ['high_court_returns', 'high_court_family_court_returns', 'magistrate_court_returns', 'magistrate_court_family_returns']))
                    <div>
                        <label for="courtFilter"
                               class="block text-sm font-medium text-gray-700">Court</label>
                        <select id="courtFilter"
                                wire:model.live="courtFilter"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="all">All Courts</option>
                            <option value="specific">List of Courts</option>
                        </select>
                    </div>
                    @if ($courtFilter === 'specific')
                        <div>
                            <label for="courtId"
                                   class="block text-sm font-medium text-gray-700">Select Court</label>
                            <select id="courtId"
                                    wire:model="courtId"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Select --</option>
                                @php
                                    $courts = in_array($reportCategory, ['high_court_returns', 'high_court_family_court_returns'])
                                        ? $this->availableHighCourts
                                        : $this->availableMagistrateCourts;
                                @endphp
                                @foreach ($courts as $court)
                                    <option value="{{ $court['id'] }}">{{ $court['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                @endif

                <!-- Forwarded Case Files: Case Category & Court filters -->
                @if (in_array($reportCategory, ['magistrate_forwarded_case_files', 'magistrate_family_forwarded_case_files']))
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label for="caseCategoryFilter"
                                   class="block text-sm font-medium text-gray-700">Case Category</label>
                            <select id="caseCategoryFilter"
                                    wire:model="caseCategoryFilter"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="remand_application">Remand Applications</option>
                                <option value="old_dpp">Old DPP Cases</option>
                            </select>
                        </div>
                        <div>
                            <label for="courtFilter"
                                   class="block text-sm font-medium text-gray-700">Court</label>
                            <select id="courtFilter"
                                    wire:model.live="courtFilter"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="all">All Courts</option>
                                <option value="specific">List of Courts</option>
                            </select>
                        </div>
                    </div>
                    @if ($courtFilter === 'specific')
                        <div>
                            <label for="courtId"
                                   class="block text-sm font-medium text-gray-700">Select Court</label>
                            <select id="courtId"
                                    wire:model="courtId"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Select --</option>
                                @foreach ($this->availableMagistrateCourts as $court)
                                    <option value="{{ $court['id'] }}">{{ $court['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                @endif

                <!-- DPP Report: Court sub-filters -->
                @if ($reportCategory === 'dpp_report' && $dppSection === 'court')
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label for="caseCategoryFilter"
                                   class="block text-sm font-medium text-gray-700">Case Category</label>
                            <select id="caseCategoryFilter"
                                    wire:model="caseCategoryFilter"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="remand_application">Remand Applications</option>
                                <option value="old_dpp">Old DPP Cases</option>
                                <option value="legal_advice">Legal Advice</option>
                                <option value="information_filed">Information Filed</option>
                            </select>
                        </div>
                        <div>
                            <label for="courtFilter"
                                   class="block text-sm font-medium text-gray-700">Court</label>
                            <select id="courtFilter"
                                    wire:model.live="courtFilter"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="all">All Courts</option>
                                <option value="specific">List of Courts</option>
                            </select>
                        </div>
                    </div>
                    @if ($courtFilter === 'specific')
                        <div>
                            <label for="courtId"
                                   class="block text-sm font-medium text-gray-700">Select Court</label>
                            <select id="courtId"
                                    wire:model="courtId"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Select --</option>
                                @foreach ($this->availableMagistrateCourts as $court)
                                    <option value="{{ $court['id'] }}">{{ $court['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                @endif

                <!-- DPP Report: Police/Agencies sub-filters -->
                @if ($reportCategory === 'dpp_report' && in_array($dppSection, ['police', 'agencies']))
                    <div>
                        <label for="filterType"
                               class="block text-sm font-medium text-gray-700">
                            {{ $dppSection === 'police' ? 'Division / Tactical Team' : 'Agency' }}
                        </label>
                        <select id="filterType"
                                wire:model.live="filterType"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="all">
                                {{ $dppSection === 'police' ? 'All Divisions / Tactical Teams' : 'All Agencies' }}
                            </option>
                            <option value="specific">
                                {{ $dppSection === 'police' ? 'List of Divisions / Tactical Teams' : 'List of Agencies' }}
                            </option>
                        </select>
                    </div>
                    @if ($filterType === 'specific')
                        <div>
                            <label for="specificId"
                                   class="block text-sm font-medium text-gray-700">
                                Select {{ $dppSection === 'police' ? 'Division / Tactical Team' : 'Agency' }}
                            </label>
                            <select id="specificId"
                                    wire:model="specificId"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Select --</option>
                                @foreach ($this->availableDivisions as $division)
                                    <option value="{{ $division['id'] }}">{{ $division['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                @endif

                <!-- Custodial: Category filter -->
                @if ($reportCategory === 'custodial_inmates')
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label for="convictCategoryFilter"
                                   class="block text-sm font-medium text-gray-700">Inmate Categories</label>
                            <select id="convictCategoryFilter"
                                    wire:model.live="convictCategoryFilter"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="all">All Categories</option>
                                <option value="specific">List of Categories</option>
                            </select>
                        </div>
                        <div>
                            <label for="courtFilter"
                                   class="block text-sm font-medium text-gray-700">Court</label>
                            <select id="courtFilter"
                                    wire:model.live="courtFilter"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="all">All Courts</option>
                                <option value="specific">List of Courts</option>
                            </select>
                        </div>
                    </div>
                    @if ($convictCategoryFilter === 'specific')
                        <div>
                            <label for="convictCategoryId"
                                   class="block text-sm font-medium text-gray-700">Select Inmate Category</label>
                            <select id="convictCategoryId"
                                    wire:model="convictCategoryId"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Select --</option>
                                @foreach ($this->availableInmateCategories as $category)
                                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    @if ($courtFilter === 'specific')
                        <div>
                            <label for="courtId"
                                   class="block text-sm font-medium text-gray-700">Select Court</label>
                            <select id="courtId"
                                    wire:model="courtId"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Select --</option>
                                @foreach (array_merge($this->availableHighCourts, $this->availableMagistrateCourts) as $court)
                                    <option value="{{ $court['id'] }}">{{ $court['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                @endif

                <!-- Non-Custodial: Category filter -->
                @if ($reportCategory === 'non_custodial_convicts')
                    <div>
                        <label for="convictCategoryFilter"
                               class="block text-sm font-medium text-gray-700">Convict Categories</label>
                        <select id="convictCategoryFilter"
                                wire:model.live="convictCategoryFilter"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="all">All Categories</option>
                            <option value="specific">List of Categories</option>
                        </select>
                    </div>
                    @if ($convictCategoryFilter === 'specific')
                        <div>
                            <label for="convictCategoryId"
                                   class="block text-sm font-medium text-gray-700">Select Category</label>
                            <select id="convictCategoryId"
                                    wire:model="convictCategoryId"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Select --</option>
                                @foreach ($this->availableNonCustodialCategories as $category)
                                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                @endif

                <!-- Submit -->
                <div class="flex justify-end">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="flex items-center gap-2 rounded-md bg-blue-950 px-6 py-2 text-white hover:bg-blue-900 disabled:opacity-50">
                        <span wire:loading.remove
                              wire:target="generatePreview">Generate Preview</span>
                        <span wire:loading
                              wire:target="generatePreview">Generating...</span>
                    </button>
                </div>
            @endif
        </form>
    </div>

    <!-- Report Preview -->
    @if ($showPreview && !empty($previewData))
        <div class="printable-content w-full space-y-6 rounded-lg bg-white p-6 shadow">
            <div class="print-header flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">{{ $reportTitle }}</h3>
                    <p class="text-sm text-gray-600">
                        Generated on {{ now()->format('F d, Y') }}
                        @if ($startDate && $endDate)
                            | Period: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} -
                            {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
                        @endif
                    </p>
                </div>
                <div class="hidden-print">
                    <span class="text-sm text-gray-600">{{ count($previewData) }} records found</span>
                </div>
            </div>

            <!-- Data Table -->
            <div class="print-section overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            @if (in_array($reportCategory, ['police_suspects', 'other_agencies_suspects']))
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Crime Reg No</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Division / Agency</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Suspect</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Gender</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Alleged Offence(s)</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date of Arrest</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date of Release</th>
                            @elseif (in_array($reportCategory, ['high_court_convictions', 'high_court_family_court_convictions', 'magistrate_court_convictions', 'magistrate_court_family_convictions']))
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Convict Category</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Name of Convict</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Gender</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Offence(s)</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Charge/Info No</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date of Conviction</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Sentence</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Convicting Court</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Type of Conviction</th>
                            @elseif ($reportCategory === 'ccrr_convicts')
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Charge/Info No</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Name of Convict</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Gender</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Offence(s)</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date of Conviction</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Sentence</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Type of Conviction</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Convicting Court / No</th>
                            @elseif (in_array($reportCategory, ['high_court_returns', 'high_court_family_court_returns', 'magistrate_court_returns', 'magistrate_court_family_returns']))
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Court Name</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Return Type</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Period Start</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Period End</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Submitted At</th>
                            @elseif (in_array($reportCategory, ['magistrate_forwarded_case_files', 'magistrate_family_forwarded_case_files']) || ($reportCategory === 'dpp_report' && $dppSection === 'court'))
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Application/Charge No</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Offence(s)</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Parties</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Court Name / No</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Name of Magistrate</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date Forwarded</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date of Receipt</th>
                            @elseif ($reportCategory === 'dpp_report' && in_array($dppSection, ['police', 'agencies']))
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Crime Reg No</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Offence(s)</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Name of Suspect(s)</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">{{ $dppSection === 'police' ? 'Police Division / Tactical Team' : 'Agency' }}</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Name of IPO</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date Received</th>
                            @elseif ($reportCategory === 'custodial_inmates')
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Category</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Full Name</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Gender</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Charge/Info/App No</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Offence(s)</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Section of Law</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date of Arraignment</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Custodial Centre</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date of Admission</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Judge / Magistrate</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                            @elseif ($reportCategory === 'non_custodial_convicts')
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Category</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Full Name</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Gender</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Charge/Info No</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Offence(s)</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Section of Law</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date of Arraignment</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Judge / Magistrate</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Sentence</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date of Sentence</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date of Completion</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach ($previewData as $row)
                            <tr>
                                @if (in_array($reportCategory, ['police_suspects', 'other_agencies_suspects']))
                                    <td class="px-4 py-3">{{ $row['serial_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['crime_registration_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['division_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['suspect_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['gender'] }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($row['offence'], 50) }}</td>
                                    <td class="px-4 py-3">{{ $row['arrest_date'] }}</td>
                                    <td class="px-4 py-3">{{ $row['status'] }}</td>
                                    <td class="px-4 py-3">{{ $row['release_date'] }}</td>
                                @elseif (in_array($reportCategory, ['high_court_convictions', 'high_court_family_court_convictions', 'magistrate_court_convictions', 'magistrate_court_family_convictions']))
                                    <td class="px-4 py-3">{{ $row['serial_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['category'] }}</td>
                                    <td class="px-4 py-3">{{ $row['convict_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['gender'] }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($row['offence'], 50) }}</td>
                                    <td class="px-4 py-3">{{ $row['charge_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['conviction_date'] }}</td>
                                    <td class="px-4 py-3">{{ $row['sentence'] }}</td>
                                    <td class="px-4 py-3">{{ $row['court_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['conviction_type'] }}</td>
                                @elseif ($reportCategory === 'ccrr_convicts')
                                    <td class="px-4 py-3">{{ $row['serial_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['charge_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['convict_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['gender'] }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($row['offence'], 50) }}</td>
                                    <td class="px-4 py-3">{{ $row['conviction_date'] }}</td>
                                    <td class="px-4 py-3">{{ $row['sentence'] }}</td>
                                    <td class="px-4 py-3">{{ $row['conviction_type'] }}</td>
                                    <td class="px-4 py-3">{{ $row['court_name'] }} {{ $row['court_number'] !== 'N/A' ? '/ '.$row['court_number'] : '' }}</td>
                                @elseif (in_array($reportCategory, ['high_court_returns', 'high_court_family_court_returns', 'magistrate_court_returns', 'magistrate_court_family_returns']))
                                    <td class="px-4 py-3">{{ $row['serial_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['court_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['return_type'] }}</td>
                                    <td class="px-4 py-3">{{ $row['period_start'] }}</td>
                                    <td class="px-4 py-3">{{ $row['period_end'] }}</td>
                                    <td class="px-4 py-3">{{ $row['status'] }}</td>
                                    <td class="px-4 py-3">{{ $row['submitted_at'] }}</td>
                                @elseif (in_array($reportCategory, ['magistrate_forwarded_case_files', 'magistrate_family_forwarded_case_files']) || ($reportCategory === 'dpp_report' && $dppSection === 'court'))
                                    <td class="px-4 py-3">{{ $row['serial_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['application_charge_number'] }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($row['offences'], 50) }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($row['parties'], 40) }}</td>
                                    <td class="px-4 py-3">{{ $row['court_name'] }} {{ $row['court_number'] !== 'N/A' ? '/ '.$row['court_number'] : '' }}</td>
                                    <td class="px-4 py-3">{{ $row['magistrate_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['forwarded_at'] }}</td>
                                    <td class="px-4 py-3">{{ $row['received_at'] }}</td>
                                @elseif ($reportCategory === 'dpp_report' && in_array($dppSection, ['police', 'agencies']))
                                    <td class="px-4 py-3">{{ $row['serial_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['crime_registration_number'] }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($row['offences'], 50) }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($row['suspect_names'], 40) }}</td>
                                    <td class="px-4 py-3">{{ $row['division_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['ipo'] }}</td>
                                    <td class="px-4 py-3">{{ $row['received_at'] }}</td>
                                @elseif ($reportCategory === 'custodial_inmates')
                                    <td class="px-4 py-3">{{ $row['serial_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['category'] }}</td>
                                    <td class="px-4 py-3">{{ $row['inmate_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['gender'] }}</td>
                                    <td class="px-4 py-3">{{ $row['charge_number'] }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($row['offence'], 40) }}</td>
                                    <td class="px-4 py-3">{{ $row['section_of_law'] }}</td>
                                    <td class="px-4 py-3">{{ $row['arraigned_at'] }}</td>
                                    <td class="px-4 py-3">{{ $row['facility'] }}</td>
                                    <td class="px-4 py-3">{{ $row['admitted_at'] }}</td>
                                    <td class="px-4 py-3">{{ $row['judge_magistrate'] }}</td>
                                    <td class="px-4 py-3">{{ $row['status'] }}</td>
                                @elseif ($reportCategory === 'non_custodial_convicts')
                                    <td class="px-4 py-3">{{ $row['serial_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['category'] }}</td>
                                    <td class="px-4 py-3">{{ $row['convict_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['gender'] }}</td>
                                    <td class="px-4 py-3">{{ $row['charge_number'] }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($row['offence'], 40) }}</td>
                                    <td class="px-4 py-3">{{ $row['section_of_law'] }}</td>
                                    <td class="px-4 py-3">{{ $row['arraigned_at'] }}</td>
                                    <td class="px-4 py-3">{{ $row['judge_magistrate'] }}</td>
                                    <td class="px-4 py-3">{{ $row['sentence'] }}</td>
                                    <td class="px-4 py-3">{{ $row['sentenced_at'] }}</td>
                                    <td class="px-4 py-3">{{ $row['released_at'] }}</td>
                                    <td class="px-4 py-3">{{ $row['status'] }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Action Buttons -->
            <div class="hidden-print mt-6 flex justify-end gap-4">
                <button type="button"
                        wire:click="downloadPdf"
                        wire:loading.attr="disabled"
                        wire:target="downloadPdf"
                        class="flex items-center gap-2 rounded-md bg-green-600 px-6 py-2 text-white hover:bg-green-700 disabled:opacity-50">
                    <x-icon name="arrow-down-tray"
                            class="h-5 w-5" />
                    <span wire:loading.remove
                          wire:target="downloadPdf">Download PDF</span>
                    <span wire:loading
                          wire:target="downloadPdf">Preparing...</span>
                </button>
                <button type="button"
                        wire:click="resetPreview"
                        class="rounded-md bg-gray-200 px-6 py-2 text-gray-700 hover:bg-gray-300">
                    New Report
                </button>
            </div>
        </div>
    @endif
</div>
