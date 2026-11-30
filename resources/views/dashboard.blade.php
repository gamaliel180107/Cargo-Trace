@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header Banner Block with Animated Neon Global Hologram Theme -->
    <div class="relative overflow-hidden bg-gradient-to-r from-slate-950 via-[#030d1d] to-[#041933] p-6 sm:p-7 rounded-2xl border-2 border-cyan-500/50 shadow-2xl text-white">
        <!-- Animated Rotating Glowing 3D Globe Sphere (Only Globe Rotates, Zero Box Edges) -->
        <div class="absolute -right-8 -bottom-16 sm:-right-4 sm:-bottom-16 w-60 h-60 sm:w-72 sm:h-72 pointer-events-none select-none z-0">
            <!-- Stationary Ambient Aura / Glow (Does not spin) -->
            <div class="absolute inset-2 rounded-full bg-cyan-500/25 blur-2xl"></div>
            <div class="absolute inset-8 rounded-full bg-amber-500/15 blur-xl"></div>
            
            <!-- Perfectly Circular Mask for the Globe -->
            <div class="w-full h-full rounded-full overflow-hidden p-0.5">
                <!-- Only the Globe Sphere spins smoothly -->
                <img src="{{ asset('images/neon-globe-sphere.png') }}" alt="Global Logistics Network" 
                     class="w-full h-full object-cover rounded-full animate-[spin_32s_linear_infinite] drop-shadow-[0_0_25px_rgba(34,211,238,0.8)]" />
            </div>
        </div>

        <!-- Subtle Tech Grid Line Overlay -->
        <div class="absolute inset-0 opacity-15 pointer-events-none bg-[radial-gradient(#38bdf8_1px,transparent_1px)] [background-size:24px_24px]"></div>

        <!-- Foreground Content (High Contrast & Clear Readability) -->
        <div class="relative z-10">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 pb-4 border-b border-cyan-500/30">
                <div class="max-w-xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-500/15 border border-cyan-400/40 text-cyan-300 text-[11px] font-bold tracking-wide uppercase mb-2 backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                        <i class="fa-solid fa-earth-americas text-xs text-amber-400"></i>
                        <span>Global Cargo Telemetry &bull; Realtime</span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight flex items-center gap-2.5 drop-shadow-md">
                        <i class="fa-solid fa-chart-line text-cyan-400"></i>
                        <span>{{ __('cargo.dashboard_title') }}</span>
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-200 mt-1.5 font-medium leading-relaxed drop-shadow">
                        {{ __('cargo.dashboard_subtitle') }}
                    </p>
                </div>

                <!-- Action Buttons with High-Contrast Glassmorphism -->
                <div class="flex flex-wrap items-center gap-3">
                    @if (auth()->check() && auth()->user()->isCustomer())
                        <a href="{{ route('pickup.create') }}" class="inline-flex items-center space-x-2 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white font-black text-xs px-4 py-2.5 rounded-xl shadow-lg shadow-cyan-500/30 transition-all transform hover:-translate-y-0.5 border border-cyan-300/40">
                            <i class="fa-solid fa-truck-ramp-box"></i>
                            <span>{{ __('cargo.nav_pickup') }} (Rp 1.500/km)</span>
                        </a>
                    @endif
                    @if (!auth()->user()->isCustomer())
                        <a href="{{ route('operator.queue') }}" class="inline-flex items-center space-x-2 bg-amber-400 hover:bg-amber-300 text-slate-950 font-black text-xs px-4 py-2.5 rounded-xl shadow-lg shadow-amber-400/25 transition-all transform hover:-translate-y-0.5 border border-amber-300">
                            <i class="fa-solid fa-truck-fast"></i>
                            <span>{{ __('cargo.nav_operator_queue') }}</span>
                        </a>
                        <a href="{{ route('shipments.create') }}" class="inline-flex items-center space-x-2 bg-cyan-600 hover:bg-cyan-500 text-white font-black text-xs px-4 py-2.5 rounded-xl shadow-lg shadow-cyan-600/30 transition-all transform hover:-translate-y-0.5 border border-cyan-400/40 backdrop-blur-md">
                            <i class="fa-solid fa-plus"></i>
                            <span>{{ __('cargo.new_shipment') }}</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Quick Live Metric Badges (Ship, Truck, & Global Route) -->
            <div class="flex flex-wrap items-center gap-3 pt-3.5 text-xs text-slate-300 font-semibold">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-900/80 border border-slate-700/80 backdrop-blur-md">
                    <i class="fa-solid fa-ship text-cyan-400 text-sm"></i>
                    <span>Jalur Maritim Samudra</span>
                </div>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-900/80 border border-slate-700/80 backdrop-blur-md">
                    <i class="fa-solid fa-truck-moving text-amber-400 text-sm"></i>
                    <span>Armada Penjemputan Darat</span>
                </div>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-900/80 border border-slate-700/80 backdrop-blur-md">
                    <i class="fa-solid fa-satellite text-emerald-400 text-sm"></i>
                    <span>Orbit & Navigasi Terhubung</span>
                </div>
            </div>
        </div>
    </div>

    @if (!auth()->user()->isCustomer())
    <!-- Charts Row (Chart.js) - Admin & Operator Only -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Status Breakdown Chart -->
        <div class="bg-slate-900/80 backdrop-blur-xl p-5 rounded-2xl border-2 border-cyan-500/40 shadow-2xl hover:border-cyan-400/60 transition-colors">
            <div class="flex items-center justify-between pb-3 border-b border-slate-700/80 mb-4">
                <h3 class="text-sm font-black text-cyan-300 flex items-center gap-2">
                    <i class="fa-solid fa-chart-pie text-cyan-400"></i>
                    <span>{{ __('cargo.chart_status_title') }}</span>
                </h3>
                <span class="text-[11px] text-slate-300 font-semibold">{{ __('cargo.chart_status_subtitle') }}</span>
            </div>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Carrier Volume Share Chart -->
        <div class="bg-slate-900/80 backdrop-blur-xl p-5 rounded-2xl border-2 border-cyan-500/40 shadow-2xl hover:border-cyan-400/60 transition-colors">
            <div class="flex items-center justify-between pb-3 border-b border-slate-700/80 mb-4">
                <h3 class="text-sm font-black text-cyan-300 flex items-center gap-2">
                    <i class="fa-solid fa-chart-bar text-amber-400"></i>
                    <span>{{ __('cargo.chart_carrier_title') }}</span>
                </h3>
                <span class="text-[11px] text-slate-300 font-semibold">{{ __('cargo.chart_carrier_subtitle') }}</span>
            </div>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Shipments Table Card (Distinct background, border & row styling) -->
    <div class="bg-slate-900/80 backdrop-blur-xl rounded-2xl border-2 border-cyan-500/40 shadow-2xl overflow-hidden">
        <div class="px-5 py-3.5 bg-slate-950/70 border-b border-slate-700/80 flex items-center justify-between">
            <div>
                <h3 class="text-xs font-black text-cyan-300 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-boxes-stacked text-cyan-400"></i>
                    <span>{{ __('cargo.recent_shipments') }}</span>
                </h3>
                <p class="text-[11px] text-slate-300 font-medium mt-0.5">{{ __('cargo.recent_shipments_desc') }}</p>
            </div>
            <a href="{{ route('shipments.index') }}" class="text-xs font-extrabold text-cyan-200 hover:text-white bg-cyan-600/30 hover:bg-cyan-500/50 px-3.5 py-1.5 rounded-lg border border-cyan-400/50 shadow-md transition-colors">
                {{ __('cargo.view_all') }}
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-950/90 text-cyan-200 uppercase tracking-wider font-extrabold border-b border-slate-700/80">
                        <th class="py-3 px-4 border-r border-slate-700/60">{{ __('cargo.col_shipment_no') }}</th>
                        <th class="py-3 px-4 border-r border-slate-700/60">{{ __('cargo.col_customer') }}</th>
                        <th class="py-3 px-4 border-r border-slate-700/60">{{ __('cargo.col_route') }}</th>
                        <th class="py-3 px-4 border-r border-slate-700/60">{{ __('cargo.col_carrier') }}</th>
                        <th class="py-3 px-4 border-r border-slate-700/60">{{ __('cargo.col_status') }}</th>
                        <th class="py-3 px-4 border-r border-slate-700/60">{{ __('cargo.col_delay_state') }}</th>
                        <th class="py-3 px-4 text-right">{{ __('cargo.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="text-slate-100 divide-y divide-slate-800">
                    @forelse ($recentShipments as $shipment)
                        <tr class="odd:bg-slate-900/60 even:bg-slate-800/40 hover:bg-cyan-950/50 border-b border-slate-800/80 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-cyan-300 border-r border-slate-800/80">
                                <a href="{{ route('shipments.show', $shipment->id) }}" class="hover:underline hover:text-cyan-200 flex items-center gap-1.5">
                                    <i class="fa-solid fa-barcode text-slate-400 text-[10px]"></i>
                                    <span>{{ $shipment->shipment_number }}</span>
                                </a>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-white border-r border-slate-800/80">
                                <div class="font-bold text-white flex items-center gap-1.5">
                                    <i class="fa-solid fa-user-tag text-cyan-400 text-xs"></i>
                                    <span>{{ $shipment->sender_name ?: ($shipment->customer?->name ?? '-') }}</span>
                                </div>
                                @if ($shipment->sender_name && $shipment->customer?->name && $shipment->sender_name !== $shipment->customer->name)
                                    <div class="text-[10px] text-slate-400 font-medium mt-0.5">
                                        Akun: {{ $shipment->customer->name }}
                                    </div>
                                @endif
                                @if ($shipment->sender_city)
                                    <div class="text-[10px] text-amber-300/90 font-medium mt-0.5">
                                        <i class="fa-solid fa-location-dot text-[9px] mr-0.5"></i>{{ $shipment->sender_city }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 border-r border-slate-800/80">
                                <div class="flex items-center space-x-1.5 font-bold text-white">
                                    <span class="text-cyan-200">{{ $shipment->originLocation?->city }}</span>
                                    <i class="fa-solid fa-arrow-right text-[10px] text-cyan-400"></i>
                                    <span class="text-amber-300">{{ $shipment->destinationLocation?->city }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-200 font-semibold border-r border-slate-800/80">
                                {{ $shipment->carrier?->name }}
                            </td>
                            <td class="py-3.5 px-4 border-r border-slate-800/80 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'CREATED'    => 'bg-slate-800 text-slate-300 border-slate-600',
                                        'BOOKED'     => 'bg-blue-950/80 text-blue-300 border-blue-500/60',
                                        'PICKED_UP'  => 'bg-indigo-950/80 text-indigo-300 border-indigo-500/60',
                                        'IN_TRANSIT' => 'bg-amber-950/80 text-amber-300 border-amber-500/60',
                                        'DELIVERED'  => 'bg-emerald-950/80 text-emerald-300 border-emerald-500/60',
                                        'CANCELLED'  => 'bg-rose-950/80 text-rose-300 border-rose-500/60',
                                    ];
                                @endphp
                                <span class="inline-block whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-bold border tracking-wide shadow-sm {{ $statusColors[$shipment->current_status] ?? 'bg-slate-800 text-slate-300' }}">
                                    {{ __('cargo.status_' . $shipment->current_status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 border-r border-slate-800/80">
                                @if ($shipment->is_delayed)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold bg-rose-950/70 text-rose-300 border border-rose-500/60">
                                        <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                                        +{{ (float) $shipment->delay_hours }}h ({{ $shipment->delay_severity }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-950/70 text-emerald-300 border border-emerald-500/60">
                                        <i class="fa-solid fa-check text-[10px]"></i> {{ __('cargo.on_time') }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('shipments.show', $shipment->id) }}" class="inline-flex items-center space-x-1 bg-cyan-600/30 hover:bg-cyan-500/60 text-cyan-200 hover:text-white border border-cyan-400/50 px-3 py-1.5 rounded-lg text-xs font-bold transition-all shadow-sm">
                                    <span>{{ __('cargo.track') }}</span>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-cyan-300"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 bg-slate-900/50">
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
                        '#38bdf8', // BOOKED (Sky)
                        '#818cf8', // PICKED_UP (Indigo)
                        '#f59e0b', // IN_TRANSIT (Amber)
                        '#10b981', // DELIVERED (Emerald)
                        '#f43f5e'  // CANCELLED (Rose)
                    ],
                    borderWidth: 2,
                    borderColor: '#0f172a'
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
                            color: '#e2e8f0',
                            font: { size: 11, family: 'Inter', weight: '600' }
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
                    backgroundColor: '#06b6d4',
                    hoverBackgroundColor: '#22d3ee',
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
                        grid: {
                            color: 'rgba(51, 65, 85, 0.4)'
                        },
                        ticks: { stepSize: 1, color: '#94a3b8', font: { size: 10, family: 'Inter', weight: '600' } }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#cbd5e1',
                            font: { size: 10, family: 'Inter', weight: '600' },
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
