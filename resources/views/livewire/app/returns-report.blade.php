<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <!-- Report Generation Form -->
    <div class="hidden-print w-full bg-white p-6 shadow">
        <h2 class="mb-4 text-2xl font-bold text-gray-900">Generate Report on Returns</h2>

        <form wire:submit.prevent="generateReport"
              class="space-y-4">
            <!-- Date Range -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="startDate"
                           class="block text-sm font-medium text-gray-700">Start Date</label>
                    <input type="date"
                           id="startDate"
                           wire:model="startDate"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           required />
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
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           required />
                    @error('endDate')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Profile Model Selection -->
            <div>
                <label for="selectedModel"
                       class="block text-sm font-medium text-gray-700">Select Profile Model</label>
                <select id="selectedModel"
                        wire:model="selectedModel"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        required>
                    <option value="">-- Select a model --</option>
                    @foreach ($availableModels as $model)
                        <option value="{{ $model }}">{{ class_basename($model) }}</option>
                    @endforeach
                </select>
                @error('selectedModel')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit"
                        wire:loading.attr="disabled"
                        class="flex items-center gap-2 rounded-md bg-blue-950 px-6 py-2 text-white hover:bg-blue-900 disabled:opacity-50">
                    <span wire:loading.remove
                          wire:target="generateReport">Generate Report</span>
                    <span wire:loading
                          wire:target="generateReport">Generating...</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Report Display -->
    @if (!empty($reportData))
        <div class="printable-content w-full space-y-6 bg-white p-6 shadow">
            <div class="print-header">
                <h3 class="text-xl font-bold text-gray-900">Returns Report Results</h3>
                <p class="text-sm text-gray-600">
                    Generated on {{ now()->format('F d, Y') }} |
                    Date Range: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} -
                    {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
                </p>
            </div>

            <!-- Cross-tabulation Table -->
            <div class="print-section overflow-x-auto">
                <h4 class="mb-3 font-semibold text-gray-900">Offences by Profile</h4>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">Offence</th>
                            @foreach ($profiles as $profile)
                                <th class="px-4 py-3 text-center font-semibold text-gray-700">{{ $profile }}</th>
                            @endforeach
                            <th class="px-4 py-3 text-center font-semibold text-gray-700">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach ($offences as $offence)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $offence }}</td>
                                @php
                                    $rowTotal = 0;
                                @endphp
                                @foreach ($profiles as $profile)
                                    @php
                                        $count = $reportData[$offence][$profile] ?? 0;
                                        $rowTotal += $count;
                                    @endphp
                                    <td class="px-4 py-3 text-center">
                                        <span @class([
                                            'inline-flex items-center justify-center rounded-full px-3 py-1',
                                            'bg-gray-100 text-gray-600' => $count === 0,
                                            'bg-blue-100 text-blue-800' => $count > 0 && $count <= 5,
                                            'bg-green-100 text-green-800' => $count > 5 && $count <= 10,
                                            'bg-yellow-100 text-yellow-800' => $count > 10 && $count <= 20,
                                            'bg-red-100 text-red-800' => $count > 20,
                                        ])>
                                            {{ $count }}
                                        </span>
                                    </td>
                                @endforeach
                                <td class="px-4 py-3 text-center font-semibold text-gray-900">{{ $rowTotal }}</td>
                            </tr>
                        @endforeach
                        <!-- Totals Row -->
                        <tr class="bg-gray-50 font-semibold">
                            <td class="px-4 py-3 text-gray-900">Total</td>
                            @php
                                $grandTotal = 0;
                            @endphp
                            @foreach ($profiles as $profile)
                                @php
                                    $columnTotal = 0;
                                    foreach ($offences as $offence) {
                                        $columnTotal += $reportData[$offence][$profile] ?? 0;
                                    }
                                    $grandTotal += $columnTotal;
                                @endphp
                                <td class="px-4 py-3 text-center text-gray-900">{{ $columnTotal }}</td>
                            @endforeach
                            <td class="px-4 py-3 text-center text-gray-900">{{ $grandTotal }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Chart -->
            <div class="print-section mt-8">
                <h4 class="mb-4 text-lg font-semibold text-gray-900">Visual Representation</h4>
                <div class="relative"
                     style="height: 400px;">
                    <canvas id="returnsChart"
                            x-data="{
                                chartData: @js($chartData),
                                chart: null,
                                renderChart() {
                                    if (typeof Chart === 'undefined') {
                                        return;
                                    }
                            
                                    const context = this.$el.getContext('2d');
                            
                                    if (this.chart) {
                                        this.chart.destroy();
                                    }
                            
                                    this.chart = new Chart(context, {
                                        type: 'bar',
                                        data: this.chartData,
                                        options: {
                                            responsive: true,
                                            maintainAspectRatio: false,
                                            animation: false, // Disable animation for better print support
                                            plugins: {
                                                title: {
                                                    display: true,
                                                    text: 'Offences by Profile',
                                                    font: {
                                                        size: 16,
                                                        weight: 'bold'
                                                    }
                                                },
                                                legend: {
                                                    position: 'top',
                                                },
                                                tooltip: {
                                                    mode: 'index',
                                                    intersect: false,
                                                }
                                            },
                                            scales: {
                                                x: {
                                                    stacked: false,
                                                    title: {
                                                        display: true,
                                                        text: 'Offences'
                                                    }
                                                },
                                                y: {
                                                    stacked: false,
                                                    beginAtZero: true,
                                                    title: {
                                                        display: true,
                                                        text: 'Count'
                                                    },
                                                    ticks: {
                                                        stepSize: 1
                                                    }
                                                }
                                            }
                                        }
                                    });
                                }
                            }"
                            x-init="$nextTick(() => {
                                renderChart();
                                $watch('chartData', () => renderChart());
                            });"></canvas>
                </div>
            </div>

            <!-- Print Button -->
            <div class="hidden-print mt-6 flex justify-end gap-4">
                <button type="button"
                        wire:click="downloadExcel"
                        wire:loading.attr="disabled"
                        wire:target="downloadExcel"
                        class="flex items-center gap-2 rounded-md bg-green-600 px-6 py-2 text-white hover:bg-green-700 disabled:opacity-50">
                    <span wire:loading.remove
                          wire:target="downloadExcel">Download Excel</span>
                    <span wire:loading
                          wire:target="downloadExcel">Preparing...</span>
                </button>
                <a href="{{ route('returns') }}"
                   wire:navigate
                   class="rounded-md bg-blue-950 px-6 py-2 text-white hover:bg-blue-900">
                    Back to Returns
                </a>
            </div>
        </div>
    @endif
</div>
