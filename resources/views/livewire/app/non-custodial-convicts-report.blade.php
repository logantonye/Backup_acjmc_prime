<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="hidden-print w-full bg-white p-6 shadow">
        <h2 class="mb-4 text-2xl font-bold text-gray-900">Generate Report on Non-Custodial Convicts</h2>

        <form wire:submit.prevent="generateReport"
              class="space-y-4">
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

    @if (!empty($reportData))
        <div class="printable-content w-full space-y-6 bg-white p-6 shadow">
            <div class="print-header">
                <h3 class="text-xl font-bold text-gray-900">Non-Custodial Convicts Report Results</h3>
                <p class="text-sm text-gray-600">
                    Generated on {{ now()->format('F d, Y') }} |
                    Date Range: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} -
                    {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
                </p>
            </div>

            <div class="print-section overflow-x-auto">
                <h4 class="mb-3 font-semibold text-gray-900">Offences Overview</h4>
                @php
                    $grandTotal = 0;
                    $offenceCounts = [];
                    foreach ($offences as $offence) {
                        $count = $reportData[$offence] ?? 0;
                        $offenceCounts[$offence] = $count;
                        $grandTotal += $count;
                    }
                @endphp
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="w-40 px-4 py-3 text-left font-semibold text-gray-700">Non-Custodial Convicts</th>
                            @foreach ($offenceCounts as $offence => $count)
                                <th class="px-4 py-3 text-center font-semibold text-gray-700">{{ $offence }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        <tr>
                            <th scope="row"
                                class="px-4 py-3 text-left font-semibold text-gray-900">Non-Custodial Convicts</th>
                            @foreach ($offenceCounts as $offence => $count)
                                <td class="px-4 py-3 text-center">
                                    <span @class([
                                        'inline-flex min-w-[3rem] items-center justify-center rounded-full px-3 py-1',
                                        'bg-gray-100 text-gray-600' => $count === 0,
                                        'bg-blue-100 text-blue-800' => $count > 0 && $count <= 5,
                                        'bg-green-100 text-green-800' => $count > 5 && $count <= 10,
                                        'bg-yellow-100 text-yellow-800' => $count > 10 && $count <= 20,
                                        'bg-red-100 text-red-800' => $count > 20,
                                    ])>{{ $count }}</span>
                                </td>
                            @endforeach
                        </tr>
                        <tr class="bg-gray-50 font-semibold">
                            <th scope="row"
                                class="px-4 py-3 text-left text-gray-900">Total Offences Count</th>
                            <td colspan="{{ count($offenceCounts) }}"
                                class="px-4 py-3 text-center text-gray-900">{{ $grandTotal }}</td>
                        </tr>
                        <tr class="bg-gray-50 font-semibold">
                            <th scope="row"
                                class="px-4 py-3 text-left text-gray-900">Total Non-Custodial Convicts</th>
                            <td colspan="{{ count($offenceCounts) }}"
                                class="px-4 py-3 text-center text-gray-900">{{ $totalConvicts }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="print-section mt-8">
                <h4 class="mb-4 text-lg font-semibold text-gray-900">Visual Representation</h4>
                <div class="relative"
                     style="height: 400px;">
                    <canvas id="nonCustodialConvictsChart"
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
                                            animation: false,
                                            plugins: {
                                                title: {
                                                    display: true,
                                                    text: 'Offences Recorded for Non-Custodial Convicts',
                                                    font: {
                                                        size: 16,
                                                        weight: 'bold'
                                                    }
                                                },
                                                legend: {
                                                    display: false,
                                                },
                                                tooltip: {
                                                    mode: 'index',
                                                    intersect: false,
                                                }
                                            },
                                            scales: {
                                                x: {
                                                    title: {
                                                        display: true,
                                                        text: 'Offences'
                                                    }
                                                },
                                                y: {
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
                <a href="{{ route('non-custodial-convicts') }}"
                   wire:navigate
                   class="rounded-md bg-blue-950 px-6 py-2 text-white hover:bg-blue-900">
                    Back to Non-Custodial Convicts
                </a>
            </div>
        </div>
    @endif
</div>
