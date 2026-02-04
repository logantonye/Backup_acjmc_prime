<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <!-- Report Generation Form -->
    <div class="hidden-print w-full bg-white p-6 shadow rounded-lg">
        <h2 class="mb-4 text-2xl font-bold text-gray-900">Generate Report</h2>

        <form wire:submit.prevent="generatePreview" class="space-y-4">
            <!-- Report Category -->
            <div>
                <label for="reportCategory" class="block text-sm font-medium text-gray-700">Report Category</label>
                <select id="reportCategory"
                        wire:model.live="reportCategory"
                        wire:change="resetPreview"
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

            <!-- Date Range -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="startDate" class="block text-sm font-medium text-gray-700">Start Date</label>
                    <input type="date"
                           id="startDate"
                           wire:model="startDate"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                    @error('startDate')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="endDate" class="block text-sm font-medium text-gray-700">End Date</label>
                    <input type="date"
                           id="endDate"
                           wire:model="endDate"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                    @error('endDate')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit"
                        wire:loading.attr="disabled"
                        class="flex items-center gap-2 rounded-md bg-blue-950 px-6 py-2 text-white hover:bg-blue-900 disabled:opacity-50">
                    <span wire:loading.remove wire:target="generatePreview">Generate Preview</span>
                    <span wire:loading wire:target="generatePreview">Generating...</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Report Preview -->
    @if ($showPreview && !empty($previewData))
        <div class="printable-content w-full space-y-6 bg-white p-6 shadow rounded-lg">
            <div class="print-header flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">{{ $reportTitle }}</h3>
                    <p class="text-sm text-gray-600">
                        Generated on {{ now()->format('F d, Y') }}
                        @if($startDate && $endDate)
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
                            @if(in_array($reportCategory, ['police_suspects', 'other_agencies_suspects']))
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Crime Reg No</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Division</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Suspect</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Gender</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Offence</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Arrest Date</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Release Date</th>
                            @elseif(in_array($reportCategory, ['high_court_convictions', 'magistrate_court_convictions', 'ccrr_convicts']))
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Category</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Name</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Gender</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Offence</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Charge No</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Conviction Date</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Sentence</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Court</th>
                            @elseif(in_array($reportCategory, ['high_court_returns', 'magistrate_court_returns']))
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Court Name</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Return Type</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Period Start</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Period End</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Submitted At</th>
                            @elseif($reportCategory === 'custodial_inmates')
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Category</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Name</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Gender</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Offence</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Facility</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Admitted At</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                            @elseif($reportCategory === 'non_custodial_convicts')
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Category</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Name</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Gender</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Offence</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Sentence</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach ($previewData as $row)
                            <tr>
                                @if(in_array($reportCategory, ['police_suspects', 'other_agencies_suspects']))
                                    <td class="px-4 py-3">{{ $row['serial_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['crime_registration_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['division_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['suspect_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['gender'] }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($row['offence'], 50) }}</td>
                                    <td class="px-4 py-3">{{ $row['arrest_date'] }}</td>
                                    <td class="px-4 py-3">{{ $row['status'] }}</td>
                                    <td class="px-4 py-3">{{ $row['release_date'] }}</td>
                                @elseif(in_array($reportCategory, ['high_court_convictions', 'magistrate_court_convictions', 'ccrr_convicts']))
                                    <td class="px-4 py-3">{{ $row['serial_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['category'] }}</td>
                                    <td class="px-4 py-3">{{ $row['convict_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['gender'] }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($row['offence'], 50) }}</td>
                                    <td class="px-4 py-3">{{ $row['charge_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['conviction_date'] }}</td>
                                    <td class="px-4 py-3">{{ $row['sentence'] }}</td>
                                    <td class="px-4 py-3">{{ $row['court_name'] }}</td>
                                @elseif(in_array($reportCategory, ['high_court_returns', 'magistrate_court_returns']))
                                    <td class="px-4 py-3">{{ $row['serial_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['court_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['return_type'] }}</td>
                                    <td class="px-4 py-3">{{ $row['period_start'] }}</td>
                                    <td class="px-4 py-3">{{ $row['period_end'] }}</td>
                                    <td class="px-4 py-3">{{ $row['status'] }}</td>
                                    <td class="px-4 py-3">{{ $row['submitted_at'] }}</td>
                                @elseif($reportCategory === 'custodial_inmates')
                                    <td class="px-4 py-3">{{ $row['serial_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['category'] }}</td>
                                    <td class="px-4 py-3">{{ $row['inmate_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['gender'] }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($row['offence'], 50) }}</td>
                                    <td class="px-4 py-3">{{ $row['facility'] }}</td>
                                    <td class="px-4 py-3">{{ $row['admitted_at'] }}</td>
                                    <td class="px-4 py-3">{{ $row['status'] }}</td>
                                @elseif($reportCategory === 'non_custodial_convicts')
                                    <td class="px-4 py-3">{{ $row['serial_number'] }}</td>
                                    <td class="px-4 py-3">{{ $row['category'] }}</td>
                                    <td class="px-4 py-3">{{ $row['convict_name'] }}</td>
                                    <td class="px-4 py-3">{{ $row['gender'] }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($row['offence'], 50) }}</td>
                                    <td class="px-4 py-3">{{ $row['sentence'] }}</td>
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
                    <x-icon name="arrow-down-tray" class="w-5 h-5" />
                    <span wire:loading.remove wire:target="downloadPdf">Download PDF</span>
                    <span wire:loading wire:target="downloadPdf">Preparing...</span>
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
