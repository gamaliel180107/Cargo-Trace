@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header Banner Block with distinct border & line -->
    <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b-2 border-cyan-500">
            <div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <i class="fa-solid fa-chart-line text-cyan-600"></i>
                    <span>{{ __('cargo.dashboard_title') }}</span>
                </h1>
                <p class="text-xs text-slate-600 mt-1 font-medium">
                    {{ __('cargo.dashboard_subtitle') }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                @if (auth()->check() && auth()->user()->isCustomer())
                    <a href="{{ route('pickup.create') }}" class="inline-flex items-center space-x-2 bg-cyan-600 hover:bg-cyan-500 text-white font-bold text-xs px-4 py-2.5 rounded-lg shadow-sm transition-colors border border-cyan-700">
                        <i class="fa-solid fa-truck-ramp-box"></i>
                        <span>{{ __('cargo.nav_pickup') }} (Rp 1.500/km)</span>
                    </a>
                @endif
                @if (!auth()->user()->isCustomer())
                    <a href="{{ route('operator.queue') }}" class="inline-flex items-center space-x-2 bg-amber-500 hover:bg-amber-600 text-slate-900 font-bold text-xs px-4 py-2.5 rounded-lg shadow-sm transition-colors border border-amber-600">
                        <i class="fa-solid fa-truck-fast"></i>
                        <span>{{ __('cargo.nav_operator_queue') }}</span>
                    </a>
                    <a href="{{ route('shipments.create') }}" class="inline-flex items-center space-x-2 bg-marine-600 hover:bg-marine-700 text-white font-bold text-xs px-4 py-2.5 rounded-lg shadow-sm transition-colors border border-marine-700">
                        <i class="fa-solid fa-plus"></i>
                        <span>{{ __('cargo.new_shipment') }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- KPI Metric Cards Grid (Aggregated directly from database) -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
        <!-- Total Shipments -->
        <div class="bg-white p-4 rounded-xl border-2 border-slate-300 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider">{{ __('cargo.kpi_total') }}</span>
                <i class="fa-solid fa-boxes-packing text-marine-600"></i>
            </div>
            <div class="text-2xl font-black text-slate-900">{{ number_format($totalShipments) }}</div>
            <div class="text-[10px] text-slate-500 font-medium mt-1">{{ __('cargo.kpi_total_desc') }}</div>
        </div>

        <!-- In Transit -->
        <div class="bg-white p-4 rounded-xl border-2 border-slate-300 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider">{{ __('cargo.kpi_in_transit') }}</span>
                <i class="fa-solid fa-ship text-blue-500"></i>
            </div>
            <div class="text-2xl font-black text-blue-600">{{ number_format($inTransitCount) }}</div>
            <div class="text-[10px] text-slate-500 font-medium mt-1">{{ __('cargo.kpi_in_transit_desc') }}</div>
        </div>

        <!-- Delivered -->
        <div class="bg-white p-4 rounded-xl border-2 border-slate-300 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider">{{ __('cargo.kpi_delivered') }}</span>
                <i class="fa-solid fa-circle-check text-emerald-500"></i>
            </div>
            <div class="text-2xl font-black text-emerald-600">{{ number_format($deliveredCount) }}</div>
            <div class="text-[10px] text-slate-500 font-medium mt-1">{{ __('cargo.kpi_delivered_desc') }}</div>
        </div>

        <!-- Delayed -->
        <div class="bg-white p-4 rounded-xl border-2 border-slate-300 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider">{{ __('cargo.kpi_delayed') }}</span>
                <i class="fa-solid fa-clock text-amber-500"></i>
            </div>
            <div class="text-2xl font-black text-amber-600">{{ number_format($delayedCount) }}</div>
            <div class="text-[10px] text-slate-500 font-medium mt-1">{{ __('cargo.kpi_delayed_desc') }}</div>
        </div>

        <!-- Open Exceptions -->
        <div class="bg-white p-4 rounded-xl border-2 border-slate-300 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider">{{ __('cargo.kpi_exceptions') }}</span>
                <i class="fa-solid fa-triangle-exclamation text-rose-500"></i>
            </div>
            <div class="text-2xl font-black text-rose-600">{{ number_format($openExceptionsCount) }}</div>
            <div class="text-[10px] text-slate-500 font-medium mt-1">{{ __('cargo.kpi_exceptions_desc') }}</div>
        </div>

        <!-- Delay Rate % -->
        <div class="bg-white p-4 rounded-xl border-2 border-slate-300 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider">{{ __('cargo.kpi_delay_rate') }}</span>
                <i class="fa-solid fa-percent text-purple-500"></i>
            </div>
            <div class="text-2xl font-black {{ $delayRate > 20 ? 'text-rose-600' : 'text-slate-900' }}">{{ $delayRate }}%</div>
            <div class="text-[10px] text-slate-500 font-medium mt-1">{{ __('cargo.kpi_delay_rate_desc') }}</div>
        </div>

        <!-- Exception Rate % -->
        <div class="bg-white p-4 rounded-xl border-2 border-slate-300 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider">{{ __('cargo.kpi_issue_rate') }}</span>
                <i class="fa-solid fa-chart-pie text-cyan-600"></i>
            </div>
            <div class="text-2xl font-black {{ $exceptionRate > 15 ? 'text-rose-600' : 'text-slate-900' }}">{{ $exceptionRate }}%</div>
            <div class="text-[10px] text-slate-500 font-medium mt-1">{{ __('cargo.kpi_issue_rate_desc') }}</div>
        </div>
    </div>

    @if (!auth()->user()->isCustomer())
    <!-- Charts Row (Chart.js) - Admin & Operator Only -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Status Breakdown Chart -->
        <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm">
            <div class="flex items-center justify-between pb-3 border-b-2 border-slate-300 mb-4">
                <h3 class="text-sm font-black text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-chart-pie text-marine-600"></i>
                    <span>{{ __('cargo.chart_status_title') }}</span>
                </h3>
                <span class="text-[11px] text-slate-500 font-semibold">{{ __('cargo.chart_status_subtitle') }}</span>
            </div>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Carrier Volume Share Chart -->
        <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm">
            <div class="flex items-center justify-between pb-3 border-b-2 border-slate-300 mb-4">
                <h3 class="text-sm font-black text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-chart-bar text-cyan-600"></i>
                    <span>{{ __('cargo.chart_carrier_title') }}</span>
                </h3>
                <span class="text-[11px] text-slate-500 font-semibold">{{ __('cargo.chart_carrier_subtitle') }}</span>
            </div>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Shipments Table Card (Distinct background, border & row styling) -->
    <div class="bg-white rounded-xl border-2 border-slate-300 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 bg-slate-100 border-b-2 border-slate-300 flex items-center justify-between">
            <div>
                <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-boxes-stacked text-cyan-600"></i>
                    <span>{{ __('cargo.recent_shipments') }}</span>
                </h3>
                <p class="text-[11px] text-slate-500 font-medium mt-0.5">{{ __('cargo.recent_shipments_desc') }}</p>
            </div>
            <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-cyan-700 hover:text-cyan-800 bg-white px-3 py-1 rounded-md border border-slate-300 shadow-2xs transition-colors">
                {{ __('cargo.view_all') }}
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-200/90 text-slate-800 uppercase tracking-wider font-extrabold border-b-2 border-slate-300">
                        <th class="py-3 px-4 border-r border-slate-300">{{ __('cargo.col_shipment_no') }}</th>
                        <th class="py-3 px-4 border-r border-slate-300">{{ __('cargo.col_customer') }}</th>
                        <th class="py-3 px-4 border-r border-slate-300">{{ __('cargo.col_route') }}</th>
                        <th class="py-3 px-4 border-r border-slate-300">{{ __('cargo.col_carrier') }}</th>
                        <th class="py-3 px-4 border-r border-slate-300">{{ __('cargo.col_status') }}</th>
                        <th class="py-3 px-4 border-r border-slate-300">{{ __('cargo.col_delay_state') }}</th>
                        <th class="py-3 px-4 text-right">{{ __('cargo.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="text-slate-800">
                    @forelse ($recentShipments as $shipment)
                        <tr class="odd:bg-white even:bg-slate-50/80 hover:bg-cyan-50/70 border-b-2 border-slate-200 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-cyan-800 border-r border-slate-200">
                                <a href="{{ route('shipments.show', $shipment->id) }}" class="hover:underline flex items-center gap-1.5">
                                    <i class="fa-solid fa-barcode text-slate-400 text-[10px]"></i>
                                    <span>{{ $shipment->shipment_number }}</span>
                                </a>
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-900 border-r border-slate-200">
                                <div class="font-bold text-slate-900">{{ $shipment->customer?->name }}</div>
                            </td>
                            <td class="py-3 px-4 border-r border-slate-200">
                                <div class="flex items-center space-x-1.5 font-bold">
                                    <span>{{ $shipment->originLocation?->city }}</span>
                                    <i class="fa-solid fa-arrow-right text-[10px] text-cyan-600"></i>
                                    <span>{{ $shipment->destinationLocation?->city }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-slate-700 font-semibold border-r border-slate-200">
                                {{ $shipment->carrier?->name }}
                            </td>
                            <td class="py-3 px-4 border-r border-slate-200">
                                @php
                                    $statusColors = [
                                        'CREATED'    => 'bg-slate-100 text-slate-700 border-slate-300',
                                        'BOOKED'     => 'bg-blue-100 text-blue-800 border-blue-300',
                                        'PICKED_UP'  => 'bg-indigo-100 text-indigo-800 border-indigo-300',
                                        'IN_TRANSIT' => 'bg-amber-100 text-amber-800 border-amber-300',
                                        'DELIVERED'  => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                        'CANCELLED'  => 'bg-rose-100 text-rose-800 border-rose-300',
                                    ];
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold border {{ $statusColors[$shipment->current_status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ __('cargo.status_' . $shipment->current_status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 border-r border-slate-200">
                                @if ($shipment->is_delayed)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-300">
                                        <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                                        +{{ (float) $shipment->delay_hours }}h ({{ $shipment->delay_severity }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-300">
                                        <i class="fa-solid fa-check text-[10px]"></i> {{ __('cargo.on_time') }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('shipments.show', $shipment->id) }}" class="inline-flex items-center space-x-1 bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-300 px-3 py-1 rounded-md text-xs font-bold transition-colors">
                                    <span>{{ __('cargo.track') }}</span>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-500"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 bg-white">
                                {{ __('cargo.no_shipments_db') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@if (!auth()->user()->isCustomer())
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Status Doughnut Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusCounts = @json($statusCounts);

        const statusLabelsMap = {
            'CREATED': '{{ __('cargo.status_CREATED') }}',
            'BOOKED': '{{ __('cargo.status_BOOKED') }}',
            'PICKED_UP': '{{ __('cargo.status_PICKED_UP') }}',
            'IN_TRANSIT': '{{ __('cargo.status_IN_TRANSIT') }}',
            'DELIVERED': '{{ __('cargo.status_DELIVERED') }}',
            'CANCELLED': '{{ __('cargo.status_CANCELLED') }}'
        };

        const translatedLabels = Object.keys(statusCounts).map(k => statusLabelsMap[k] || k);

        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: translatedLabels,
                datasets: [{
                    data: Object.values(statusCounts),
                    backgroundColor: [
                        '#94a3b8', // CREATED (Slate)
                        '#3b82f6', // BOOKED (Blue)
                        '#6366f1', // PICKED_UP (Indigo)
                        '#f59e0b', // IN_TRANSIT (Amber)
                        '#10b981', // DELIVERED (Emerald)
                        '#ef4444'  // CANCELLED (Rose)
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 12,
                            font: { size: 11, family: 'Inter' }
                        }
                    }
                },
                cutout: '65%'
            }
        });

        // Carrier Bar Chart
        const carrierCtx = document.getElementById('carrierChart').getContext('2d');
        const carrierData = @json($carrierStats);

        new Chart(carrierCtx, {
            type: 'bar',
            data: {
                labels: carrierData.map(c => c.name),
                datasets: [{
                    label: '{{ __('cargo.kpi_in_transit') }}',
                    data: carrierData.map(c => c.shipments_count),
                    backgroundColor: '#0284c7',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, font: { size: 10, family: 'Inter' } }
                    },
                    x: {
                        ticks: {
                            font: { size: 10, family: 'Inter' },
                            callback: function(val, index) {
                                let label = this.getLabelForValue(val);
                                return label.length > 15 ? label.substr(0, 15) + '...' : label;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
@endif
