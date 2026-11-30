@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Hero Showcase Header Banner with Global Maritime & Overland Fleet Theme -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-950 via-[#0a192f] to-[#042848] border-2 border-cyan-500/40 shadow-2xl text-white">
        <!-- World Map & Grid Vector SVG Overlay -->
        <div class="absolute inset-0 opacity-20 pointer-events-none mix-blend-screen">
            <svg class="w-full h-full object-cover" viewBox="0 0 1000 360" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Lat/Long Grid Lines -->
                <defs>
                    <pattern id="grid-pattern" width="80" height="40" patternUnits="userSpaceOnUse">
                        <path d="M 80 0 L 0 0 0 40" fill="none" stroke="#38bdf8" stroke-width="0.5" stroke-opacity="0.3" stroke-dasharray="2 3"/>
                    </pattern>
                    <linearGradient id="glowGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#06b6d4" stop-opacity="0.1"/>
                        <stop offset="50%" stop-color="#38bdf8" stop-opacity="0.8"/>
                        <stop offset="100%" stop-color="#3b82f6" stop-opacity="0.1"/>
                    </linearGradient>
                </defs>
                <rect width="1000" height="360" fill="url(#grid-pattern)" />
                
                <!-- Stylized World Continents Outlines -->
                <!-- Eurasia / Southeast Asia -->
                <path d="M420,70 Q480,50 560,65 Q620,80 690,75 Q780,70 820,110 Q850,140 820,170 Q760,165 720,195 Q680,225 660,260 Q640,290 620,270 Q600,240 570,220 Q540,210 510,180 Q470,160 440,170 Q410,150 420,110 Z" fill="#0284c7" fill-opacity="0.15" stroke="#38bdf8" stroke-width="1"/>
                <!-- Indonesian Archipelago & Australia -->
                <path d="M680,240 Q710,235 730,245 M740,250 Q780,255 810,270 M830,280 Q870,290 850,330 Q800,350 780,310 Z" fill="#0284c7" fill-opacity="0.2" stroke="#00f2fe" stroke-width="1.2"/>
                <!-- Africa & Middle East -->
                <path d="M360,110 Q420,105 450,140 Q460,190 430,240 Q400,290 380,320 Q350,290 340,230 Q330,170 360,110 Z" fill="#0284c7" fill-opacity="0.15" stroke="#38bdf8" stroke-width="1"/>
                <!-- Europe -->
                <path d="M340,50 Q390,45 430,70 Q410,110 370,115 Q330,100 340,50 Z" fill="#0284c7" fill-opacity="0.15" stroke="#38bdf8" stroke-width="1"/>

                <!-- Glowing Shipping Arteries / Arcs (SE-Asia -> Europe Corridor) -->
                <path d="M720,245 C640,230 520,210 440,160 C380,120 360,90 350,75" fill="none" stroke="url(#glowGrad)" stroke-width="3" stroke-dasharray="6 4" class="animate-pulse"/>
                <path d="M680,250 C620,270 540,260 480,230" fill="none" stroke="#22d3ee" stroke-width="1.8" stroke-dasharray="4 4"/>
                
                <!-- Global Port Hotspot Coordinates Pulse -->
                <circle cx="720" cy="245" r="5" fill="#22c55e" />
                <circle cx="720" cy="245" r="11" fill="none" stroke="#22c55e" stroke-width="1" opacity="0.6"/>
                <circle cx="440" cy="160" r="4" fill="#38bdf8" />
                <circle cx="350" cy="75" r="5" fill="#f59e0b" />
            </svg>
        </div>

        <!-- Ambient Glow Circles -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-cyan-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-blue-600/15 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Main Banner Content -->
        <div class="relative z-10 p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 pb-6 border-b border-cyan-500/20">
                <!-- Left Title & Branding -->
                <div class="space-y-2 max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-500/10 border border-cyan-400/30 text-cyan-300 text-[11px] font-bold tracking-wide uppercase">
                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                        <i class="fa-solid fa-globe text-xs"></i>
                        <span>{{ __('cargo.app_badge_corridor') }} &bull; Live Telemetry</span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white flex flex-wrap items-center gap-3">
                        <span>{{ __('cargo.dashboard_title') }}</span>
                    </h1>

                    <p class="text-xs sm:text-sm text-slate-300 font-medium leading-relaxed">
                        @if (auth()->check() && auth()->user()->isCustomer())
                            Selamat datang di dasbor pelacakan kargo Anda. Pantau armada penjemputan darat dan kapal kontainer laut lintas negara secara terpadu.
                        @elseif (auth()->check() && auth()->user()->isOperator())
                            Pusat Komando Operasional Logistik: Manajemen penjemputan armada darat, jadwal sandar pelabuhan, dan pemantauan cuaca maritim waktu-nyata.
                        @else
                            Pusat Intelijen & Kendali Logistik Global: Pelacakan terpadu rantai pasok maritim & darat Asia Tenggara menuju Eropa.
                        @endif
                    </p>
                </div>

                <!-- Right Action Buttons -->
                <div class="flex flex-wrap items-center gap-3">
                    @if (auth()->check() && auth()->user()->isCustomer())
                        <a href="{{ route('pickup.create') }}" class="group inline-flex items-center space-x-2.5 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white font-extrabold text-xs px-5 py-3 rounded-xl shadow-lg shadow-cyan-500/25 transition-all transform hover:-translate-y-0.5 border border-cyan-300/30">
                            <i class="fa-solid fa-truck-ramp-box text-white text-sm group-hover:scale-110 transition-transform"></i>
                            <span>{{ __('cargo.nav_pickup') }} (Rp 1.500/km)</span>
                        </a>
                    @endif

                    @if (!auth()->user()->isCustomer())
                        <a href="{{ route('operator.queue') }}" class="group inline-flex items-center space-x-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 font-black text-xs px-4 py-3 rounded-xl shadow-lg shadow-amber-500/20 transition-all transform hover:-translate-y-0.5 border border-amber-300">
                            <i class="fa-solid fa-truck-fast text-slate-950 text-sm group-hover:scale-110 transition-transform"></i>
                            <span>{{ __('cargo.nav_operator_queue') }}</span>
                        </a>
                        <a href="{{ route('shipments.create') }}" class="group inline-flex items-center space-x-2.5 bg-cyan-600/80 hover:bg-cyan-500 text-white font-bold text-xs px-4 py-3 rounded-xl shadow-lg shadow-cyan-900/40 transition-all transform hover:-translate-y-0.5 border border-cyan-400/30 backdrop-blur-sm">
                            <i class="fa-solid fa-plus text-white text-xs group-hover:rotate-90 transition-transform"></i>
                            <span>{{ __('cargo.new_shipment') }}</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Global Logistics Visual Showcase Strip (Ship & Truck Vehicles) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-5">
                <!-- Card 1: Kapal Kargo Samudra -->
                <div class="flex items-center gap-3.5 p-3 rounded-xl bg-white/5 border border-white/10 backdrop-blur-md hover:bg-white/10 transition-colors">
                    <div class="w-11 h-11 rounded-lg bg-gradient-to-br from-blue-600 to-cyan-500 flex items-center justify-center text-white text-lg shadow-md shrink-0">
                        <i class="fa-solid fa-ship"></i>
                    </div>
                    <div>
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-cyan-300">Armada Samudra Global</div>
                        <div class="text-xs font-semibold text-slate-200 mt-0.5">Kapal Kontainer Internasional</div>
                        <div class="text-[10px] text-slate-400 flex items-center gap-1 mt-0.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Navigasi Koridor Selat Malaka & Suez
                        </div>
                    </div>
                </div>

                <!-- Card 2: Mobil Kurir & Truk Penjemput -->
                <div class="flex items-center gap-3.5 p-3 rounded-xl bg-white/5 border border-white/10 backdrop-blur-md hover:bg-white/10 transition-colors">
                    <div class="w-11 h-11 rounded-lg bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center text-slate-950 text-lg shadow-md shrink-0">
                        <i class="fa-solid fa-truck-moving"></i>
                    </div>
                    <div>
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-amber-300">Armada Mobil & Truk</div>
                        <div class="text-xs font-semibold text-slate-200 mt-0.5">Penjemputan Door-to-Port</div>
                        <div class="text-[10px] text-slate-400 flex items-center gap-1 mt-0.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Radius Jemput 500 km Aktif
                        </div>
                    </div>
                </div>

                <!-- Card 3: Jaringan Rute Global & Pelabuhan Hub -->
                <div class="flex items-center gap-3.5 p-3 rounded-xl bg-white/5 border border-white/10 backdrop-blur-md hover:bg-white/10 transition-colors">
                    <div class="w-11 h-11 rounded-lg bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white text-lg shadow-md shrink-0">
                        <i class="fa-solid fa-network-wired"></i>
                    </div>
                    <div>
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-300">Jalur Terkoneksi Multi-Hub</div>
                        <div class="text-xs font-semibold text-slate-200 mt-0.5">10 Negara ASEAN &bull; Hub Eropa</div>
                        <div class="text-[10px] text-slate-400 flex items-center gap-1 mt-0.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span> Integrasi Satelit & Cuaca Realtime
                        </div>
                    </div>
                </div>
            </div>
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
                                <div class="font-bold text-slate-900 flex items-center gap-1.5">
                                    <i class="fa-solid fa-user-tag text-cyan-600 text-xs"></i>
                                    <span>{{ $shipment->sender_name ?: ($shipment->customer?->name ?? '-') }}</span>
                                </div>
                                @if ($shipment->sender_name && $shipment->customer?->name && $shipment->sender_name !== $shipment->customer->name)
                                    <div class="text-[10px] text-slate-500 font-medium mt-0.5">
                                        Akun: {{ $shipment->customer->name }}
                                    </div>
                                @endif
                                @if ($shipment->sender_city)
                                    <div class="text-[10px] text-slate-400 font-medium">
                                        <i class="fa-solid fa-location-dot text-[9px] mr-0.5"></i>{{ $shipment->sender_city }}
                                    </div>
                                @endif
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
