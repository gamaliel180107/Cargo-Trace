@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Top Bar with Dark Glassmorphism -->
    <div class="bg-slate-900/80 backdrop-blur-xl p-5 sm:p-6 rounded-2xl border-2 border-cyan-500/40 shadow-2xl">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-cyan-500/30">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1.5 font-semibold">
                    <a href="{{ route('shipments.index') }}" class="hover:text-cyan-300 transition-colors">{{ __('cargo.nav_shipments') }}</a>
                    <span>&rarr;</span>
                    <span class="font-mono font-bold text-cyan-300">{{ $shipment->shipment_number }}</span>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight font-mono drop-shadow">
                        {{ $shipment->shipment_number }}
                    </h1>
                    <!-- Status Badge -->
                    @php
                        $statusColors = [
                            'CREATED'    => 'bg-slate-800 text-slate-300 border-slate-600',
                            'BOOKED'     => 'bg-blue-900/60 text-blue-300 border-blue-500/60',
                            'PICKED_UP'  => 'bg-indigo-900/60 text-indigo-300 border-indigo-500/60',
                            'IN_TRANSIT' => 'bg-amber-900/60 text-amber-300 border-amber-500/60',
                            'DELIVERED'  => 'bg-emerald-900/60 text-emerald-300 border-emerald-500/60',
                            'CANCELLED'  => 'bg-rose-900/60 text-rose-300 border-rose-500/60',
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusColors[$shipment->current_status] ?? 'bg-slate-800 text-slate-300' }}">
                        {{ __('cargo.status_' . $shipment->current_status) }} ({{ $shipment->current_status }})
                    </span>
                    <!-- Delay Badge -->
                    @if ($shipment->is_delayed)
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-950/70 text-rose-300 border border-rose-500/60 flex items-center gap-1.5">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>{{ __('cargo.delayed_badge') }} (+{{ (float) $shipment->delay_hours }}h &bull; {{ $shipment->delay_severity }})</span>
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-950/70 text-emerald-300 border border-emerald-500/60 flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>{{ __('cargo.ontime_badge') }}</span>
                        </span>
                    @endif
                </div>
            </div>

            <!-- Back to list, Payment shortcut & Cancel button -->
            <div class="flex items-center gap-2">
                @if (!$shipment->isTerminal() && (auth()->check() && (auth()->id() === $shipment->customer_id || auth()->user()->isOperator() || auth()->user()->isAdmin())))
                    <form method="POST" action="{{ route('shipments.cancel', $shipment->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengiriman #{{ $shipment->shipment_number }}? Tindakan ini bersifat permanen.');">
                        @csrf
                        <button type="submit" class="inline-flex items-center space-x-1.5 bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-md transition-colors border border-rose-500">
                            <i class="fa-solid fa-ban"></i>
                            <span>Batal Pengiriman</span>
                        </button>
                    </form>
                @endif
                @if ($shipment->phase1_cost > 0)
                    <a href="{{ route('pickup.payment', $shipment->id) }}" class="inline-flex items-center space-x-1.5 bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-md transition-colors border border-cyan-400/40">
                        <i class="fa-solid fa-receipt"></i>
                        <span>Status Bayar</span>
                    </a>
                @endif
                <a href="{{ route('shipments.index') }}" class="inline-flex items-center space-x-1.5 bg-slate-100 border border-slate-300 hover:bg-slate-200 text-slate-800 text-xs font-bold px-3.5 py-2 rounded-lg shadow-sm transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>{{ __('cargo.back_to_dir') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Delay Reason Alert (if delayed) -->
    @if ($shipment->is_delayed && $shipment->delay_reason)
        <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 shadow-sm flex items-start space-x-3 text-amber-800">
            <i class="fa-solid fa-clock-rotate-left text-amber-600 text-lg mt-0.5"></i>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider">{{ __('cargo.delay_advisory') }}</div>
                <div class="text-xs mt-0.5">{{ $shipment->delay_reason }}</div>
            </div>
        </div>
    @endif

    <!-- Interactive Vehicle & Ship Journey Animation -->
    @include('partials.journey_animations')

    <!-- Two Columns: Weather & Metrics -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Live Weather Snapshot Card (ExternalApiService) -->
        <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b-2 border-slate-300 pb-3">
                <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-cloud-sun text-cyan-500"></i>
                    <span>{{ __('cargo.weather_title') }}</span>
                </h3>
                @if ($weatherData['status'] === 'online')
                    <span class="text-[10px] bg-emerald-50 text-emerald-700 border border-emerald-300 px-2 py-0.5 rounded font-bold">{{ __('cargo.weather_live') }}</span>
                @else
                    <span class="text-[10px] bg-slate-100 text-slate-700 border border-slate-300 px-2 py-0.5 rounded font-semibold">{{ __('cargo.weather_offline') }}</span>
                @endif
            </div>

            <div class="text-xs text-slate-600 font-medium p-2.5 bg-slate-50 rounded-lg border border-slate-300">
                <span class="text-slate-500 font-bold">{{ __('cargo.weather_location') }}</span> 
                <span class="text-slate-900 font-bold block sm:inline mt-0.5 sm:mt-0">{{ $weatherData['location_name'] ?? 'Current Coordinate' }}</span>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-1">
                <div class="bg-slate-50 p-3 rounded-lg border border-slate-300 shadow-sm">
                    <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1 border-b border-slate-200 block mb-1.5">{{ __('cargo.weather_temp') }}</span>
                    <span class="text-xl font-extrabold text-slate-900">
                        {{ $weatherData['temperature'] !== null ? $weatherData['temperature'] . '°C' : 'N/A' }}
                    </span>
                </div>
                <div class="bg-slate-50 p-3 rounded-lg border border-slate-300 shadow-sm">
                    <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1 border-b border-slate-200 block mb-1.5">{{ __('cargo.weather_wind') }}</span>
                    <span class="text-xl font-extrabold text-slate-900">
                        {{ $weatherData['wind_speed'] !== null ? $weatherData['wind_speed'] . ' km/h' : 'N/A' }}
                    </span>
                </div>
            </div>

            <div class="text-xs text-slate-800 bg-cyan-50/70 border border-cyan-300 p-3 rounded-lg shadow-sm">
                <div class="font-bold text-cyan-900 mb-0.5">{{ __('cargo.weather_condition') }}</div>
                <div class="text-[11px] text-cyan-800">{{ $weatherData['condition'] }}</div>
            </div>

            <div class="pt-2 text-[10px] text-slate-500 border-t border-slate-200 flex items-center justify-between font-semibold">
                <span>{{ __('cargo.weather_source') }} {{ $weatherData['source'] }}</span>
                <span class="text-emerald-700 flex items-center gap-1">{{ __('cargo.weather_safe') }} <i class="fa-solid fa-circle-check text-emerald-500"></i></span>
            </div>
        </div>

        <!-- Shipment Overview Grid -->
        <div class="lg:col-span-2 bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm space-y-4">
            <h3 class="text-sm font-black text-slate-900 border-b-2 border-slate-300 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-marine-600"></i>
                <span>{{ __('cargo.specs_title') }}</span>
            </h3>

            <!-- Specifications Grid with Clear and Crisp Dividing Lines -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
                <!-- Pelanggan -->
                <div class="p-3.5 rounded-lg bg-slate-50/90 border border-slate-300 shadow-sm flex flex-col justify-between hover:border-slate-400 transition-colors">
                    <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1.5 border-b border-slate-200 block mb-2">{{ __('cargo.customer_label') }}</span>
                    <span class="font-bold text-slate-900 text-xs sm:text-sm">{{ $shipment->customer?->name }}</span>
                </div>

                <!-- Maskapai Angkut -->
                <div class="p-3.5 rounded-lg bg-slate-50/90 border border-slate-300 shadow-sm flex flex-col justify-between hover:border-slate-400 transition-colors">
                    <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1.5 border-b border-slate-200 block mb-2">{{ __('cargo.carrier_label') }}</span>
                    <span class="font-bold text-slate-900 text-xs sm:text-sm">{{ $shipment->carrier?->name }} ({{ $shipment->carrier?->code }})</span>
                </div>

                <!-- Jenis Muatan -->
                <div class="p-3.5 rounded-lg bg-slate-50/90 border border-slate-300 shadow-sm flex flex-col justify-between hover:border-slate-400 transition-colors">
                    <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1.5 border-b border-slate-200 block mb-2">{{ __('cargo.commodity_label') }}</span>
                    <span class="font-bold text-slate-900 text-xs sm:text-sm">{{ $shipment->cargo_type }}</span>
                </div>

                <!-- Muatan / Berat -->
                <div class="p-3.5 rounded-lg bg-slate-50/90 border border-slate-300 shadow-sm flex flex-col justify-between hover:border-slate-400 transition-colors">
                    <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1.5 border-b border-slate-200 block mb-2">{{ __('cargo.col_cargo_weight') }}</span>
                    <span class="font-bold text-slate-900 text-xs sm:text-sm">{{ number_format($shipment->weight_kg, 2) }} kg &bull; {{ $shipment->volume_cbm ?? '-' }} cbm</span>
                </div>

                <!-- Pelabuhan Asal -->
                <div class="p-3.5 rounded-lg bg-slate-50/90 border border-slate-300 shadow-sm flex flex-col justify-between hover:border-slate-400 transition-colors">
                    <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1.5 border-b border-slate-200 block mb-2">{{ __('cargo.origin_port') }}</span>
                    <span class="font-bold text-slate-900 text-xs sm:text-sm">{{ $shipment->originLocation?->name }}, {{ $shipment->originLocation?->city }}</span>
                </div>

                <!-- Pelabuhan Terdekat Sistem (Transit Hub) -->
                <div class="p-3.5 rounded-lg bg-cyan-50/90 border-2 border-cyan-300 shadow-sm flex flex-col justify-between hover:border-cyan-400 transition-colors">
                    <span class="text-[10px] uppercase font-black text-cyan-800 tracking-wider pb-1.5 border-b border-cyan-200 block mb-2">Pelabuhan Terdekat (Sistem)</span>
                    <span class="font-black text-cyan-950 text-xs sm:text-sm flex items-center gap-1">
                        <i class="fa-solid fa-anchor text-cyan-600"></i>
                        {{ $shipment->closest_port_name ?? ($shipment->originLocation?->name ?? 'Port of Tanjung Priok') }}
                    </span>
                </div>

                <!-- Kapal Kargo & Voyage -->
                <div class="p-3.5 rounded-lg {{ $shipment->vessel_name ? 'bg-indigo-50/90 border-2 border-indigo-300' : 'bg-slate-50/90 border border-slate-300' }} shadow-sm flex flex-col justify-between hover:border-slate-400 transition-colors">
                    <span class="text-[10px] uppercase font-bold {{ $shipment->vessel_name ? 'text-indigo-700' : 'text-slate-500' }} tracking-wider pb-1.5 border-b {{ $shipment->vessel_name ? 'border-indigo-200' : 'border-slate-200' }} block mb-2">Kapal Kargo & Voyage</span>
                    @if ($shipment->vessel_name)
                        <span class="font-black text-indigo-950 text-xs sm:text-sm flex items-center gap-1">
                            <i class="fa-solid fa-ship text-indigo-600"></i>
                            {{ $shipment->vessel_name }} ({{ $shipment->voyage_code ?? '-' }})
                        </span>
                    @else
                        <span class="font-semibold text-slate-400 text-xs italic">Belum diarahkan operator</span>
                    @endif
                </div>

                <!-- Pelabuhan Tujuan -->
                <div class="p-3.5 rounded-lg bg-slate-50/90 border border-slate-300 shadow-sm flex flex-col justify-between hover:border-slate-400 transition-colors">
                    <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1.5 border-b border-slate-200 block mb-2">{{ __('cargo.dest_port') }}</span>
                    <div>
                        <span class="font-bold text-slate-900 text-xs sm:text-sm">{{ $shipment->destinationLocation?->name }}, {{ $shipment->destinationLocation?->city }}</span>
                        @if ($shipment->receiver_name || $shipment->destination_address)
                            <div class="mt-2 pt-2 border-t border-slate-200 space-y-0.5 text-[11px]">
                                @if ($shipment->receiver_name)
                                    <div class="font-bold text-indigo-950 flex items-center gap-1">
                                        <i class="fa-solid fa-user-check text-indigo-600 text-[10px]"></i>
                                        <span>Penerima: {{ $shipment->receiver_name }}</span>
                                    </div>
                                @endif
                                @if ($shipment->destination_address)
                                    <div class="text-slate-600 text-[10px]">
                                        <i class="fa-solid fa-map-pin text-slate-400"></i>
                                        {{ $shipment->destination_address }}
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Rencana Keberangkatan -->
                <div class="p-3.5 rounded-lg bg-slate-50/90 border border-slate-300 shadow-sm flex flex-col justify-between hover:border-slate-400 transition-colors">
                    <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1.5 border-b border-slate-200 block mb-2">{{ __('cargo.departure_label') }}</span>
                    <span class="font-semibold text-slate-900 text-xs sm:text-sm">{{ $shipment->expected_departure?->format('d M Y H:i') }}</span>
                </div>

                <!-- Rencana Tiba -->
                <div class="p-3.5 rounded-lg bg-slate-50/90 border border-slate-300 shadow-sm flex flex-col justify-between hover:border-slate-400 transition-colors">
                    <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1.5 border-b border-slate-200 block mb-2">{{ __('cargo.arrival_label') }}</span>
                    <span class="font-semibold text-slate-900 text-xs sm:text-sm">{{ $shipment->expected_arrival?->format('d M Y H:i') }}</span>
                </div>

                <!-- Estimasi Tiba (ETA) -->
                <div class="p-3.5 rounded-lg bg-slate-50/90 border-2 {{ $shipment->is_delayed ? 'border-rose-400 bg-rose-50/40' : 'border-emerald-400 bg-emerald-50/40' }} shadow-sm flex flex-col justify-between">
                    <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1.5 border-b {{ $shipment->is_delayed ? 'border-rose-200' : 'border-emerald-200' }} block mb-2">{{ __('cargo.est_arrival') }}</span>
                    <span class="font-extrabold text-xs sm:text-sm {{ $shipment->is_delayed ? 'text-rose-700' : 'text-emerald-700' }}">
                        {{ $shipment->estimated_arrival?->format('d M Y H:i') ?? '-' }}
                    </span>
                </div>
            </div>

            <!-- Line Items Table with Crisp Border Lines -->
            @if ($shipment->items->isNotEmpty())
                <div class="mt-5 pt-4 border-t-2 border-slate-200">
                    <h4 class="text-xs font-bold text-slate-800 mb-3 flex items-center gap-1.5">
                        <i class="fa-solid fa-boxes-stacked text-cyan-600"></i>
                        <span>{{ __('cargo.col_pkg_contents') }}</span>
                    </h4>
                    <div class="border-2 border-slate-300 rounded-lg overflow-hidden shadow-sm">
                        <table class="w-full text-left text-xs divide-y divide-slate-300">
                            <thead class="bg-slate-100/90 text-slate-700 font-bold uppercase text-[10px] tracking-wider border-b-2 border-slate-300">
                                <tr>
                                    <th class="p-3 border-r border-slate-300">{{ __('cargo.col_desc') }}</th>
                                    <th class="p-3 text-right border-r border-slate-300">{{ __('cargo.col_qty') }}</th>
                                    <th class="p-3 border-r border-slate-300">{{ __('cargo.col_unit') }}</th>
                                    <th class="p-3 text-right">{{ __('cargo.col_weight') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                @foreach ($shipment->items as $item)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="p-3 font-semibold text-slate-900 border-r border-slate-300">{{ $item->description }}</td>
                                        <td class="p-3 text-right font-mono font-bold text-slate-800 border-r border-slate-300">{{ $item->quantity }}</td>
                                        <td class="p-3 text-slate-700 font-medium border-r border-slate-300">{{ $item->unit }}</td>
                                        <td class="p-3 text-right font-mono font-bold text-slate-800">{{ number_format($item->weight_kg, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Operator / Admin Action Panel (RBAC Protected) -->
    @if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isOperator()))
        <div class="bg-slate-900 text-white p-5 rounded-xl border border-slate-800 shadow-md space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-sm font-bold flex items-center gap-2 text-cyan-400">
                    <i class="fa-solid fa-sliders"></i>
                    <span>{{ __('cargo.ops_title') }}</span>
                </h3>
                <span class="text-[10px] text-slate-400 uppercase tracking-widest font-semibold">{{ __('cargo.ops_subtitle') }}</span>
            </div>

            <!-- Fleet & Courier Dispatch Card (Phase 1 & Phase 2 Management) -->
            <div class="p-4 rounded-xl bg-gradient-to-r from-marine-950 via-slate-800 to-cyan-950 border border-cyan-500/40 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-700/80 pb-2">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-truck-ramp-box text-cyan-400 text-sm"></i>
                        <h4 class="font-bold text-white text-xs uppercase tracking-wider">Manajemen Armada Penjemput & Fase Pengiriman</h4>
                    </div>
                    <span class="text-[11px] font-mono px-2 py-0.5 rounded bg-cyan-900/60 text-cyan-300 border border-cyan-600/40 font-bold">
                        Status Armada: {{ str_replace('_', ' ', $shipment->pickup_status) }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="text-slate-300">
                        @if (!$shipment->phase1_paid)
                            <span class="text-amber-400 font-semibold"><i class="fa-solid fa-clock"></i> Pelanggan belum melunasi biaya penjemputan (Fase 1: Rp {{ number_format($shipment->phase1_cost, 0, ',', '.') }}).</span>
                        @elseif ($shipment->pickup_status === 'PAID_WAITING_DISPATCH')
                            <span class="text-emerald-400 font-bold"><i class="fa-solid fa-circle-check"></i> Biaya penjemputan telah LUNAS! Siap gerakkan armada mobil penjemput.</span>
                        @elseif ($shipment->pickup_status === 'COURIER_DISPATCHED')
                            <span class="text-cyan-300 font-bold"><i class="fa-solid fa-truck-fast animate-bounce"></i> Mobil kurir sedang meluncur menjemput di alamat pelanggan ({{ $shipment->sender_city }}).</span>
                        @elseif ($shipment->pickup_status === 'WAITING_PHASE2_PAYMENT')
                            <span class="text-amber-300 font-bold"><i class="fa-solid fa-anchor"></i> Paket tiba di {{ $shipment->closest_port_name ?? 'Pelabuhan' }}. Menunggu customer melunasi Fase 2 (Rp {{ number_format($shipment->phase2_cost, 0, ',', '.') }}).</span>
                        @elseif ($shipment->pickup_status === 'PAID_PHASE2_WAITING_VESSEL')
                            <span class="text-indigo-300 font-black animate-pulse"><i class="fa-solid fa-anchor"></i> Fase 2 LUNAS! Silakan tentukan kapal kargo dan rute pelayaran internasional.</span>
                        @elseif ($shipment->phase2_paid || $shipment->pickup_status === 'INTERNATIONAL_IN_TRANSIT')
                            <span class="text-emerald-400 font-bold"><i class="fa-solid fa-ship"></i> Fase 2 LUNAS. Kapal kargo {{ $shipment->vessel_name ? "({$shipment->vessel_name})" : '' }} sedang berlayar di samudra internasional.</span>
                        @else
                            <span class="text-slate-300 font-medium"><i class="fa-solid fa-circle-check"></i> Paket telah berada di Hub Logistik.</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        @if ($shipment->phase1_paid && $shipment->pickup_status === 'PAID_WAITING_DISPATCH')
                            <form action="{{ route('pickup.dispatchCourier', $shipment->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-500 text-white font-bold text-xs shadow-lg hover:shadow-cyan-500/30 transition-all flex items-center gap-2">
                                    <i class="fa-solid fa-truck-fast"></i>
                                    <span>{{ __('cargo.operator_action_dispatch') }}</span>
                                </button>
                            </form>
                        @elseif ($shipment->pickup_status === 'COURIER_DISPATCHED')
                            <form action="{{ route('pickup.confirmArrivedHub', $shipment->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-lg hover:shadow-emerald-500/30 transition-all flex items-center gap-2">
                                    <i class="fa-solid fa-warehouse"></i>
                                    <span>{{ __('cargo.operator_action_hub') }}</span>
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('operator.queue') }}" class="px-3 py-2 rounded-lg bg-amber-600 hover:bg-amber-500 text-white font-semibold text-xs transition-colors flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-truck-ramp-box"></i>
                            <span>Buka Antrean Jemput</span>
                        </a>

                        <a href="{{ route('pickup.payment', $shipment->id) }}" class="px-3 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-white font-semibold text-xs transition-colors flex items-center gap-1.5 border border-slate-600">
                            <i class="fa-solid fa-receipt"></i>
                            <span>Rincian Pembayaran</span>
                        </a>
                    </div>
                </div>

                <!-- Special Vessel Assignment Form when Phase 2 is paid and vessel not yet assigned -->
                @if ($shipment->pickup_status === 'PAID_PHASE2_WAITING_VESSEL' || ($shipment->phase2_paid && empty($shipment->vessel_name)))
                    <div class="mt-4 p-4 rounded-xl bg-gradient-to-r from-indigo-950 via-slate-900 to-indigo-950 border-2 border-indigo-400 shadow-lg">
                        <div class="flex items-center gap-2 mb-3 pb-2 border-b border-indigo-700/60">
                            <div class="w-7 h-7 rounded-lg bg-indigo-500/20 text-indigo-400 border border-indigo-500/40 flex items-center justify-center text-xs">
                                <i class="fa-solid fa-ship"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-black text-white uppercase tracking-wider">Arahkan Kapal Kargo & Rute Pelayaran Samudra</h4>
                                <p class="text-[10px] text-indigo-300">Customer telah melunasi Fase 2. Silakan tetapkan armada kapal kargo untuk diberangkatkan dari {{ $shipment->closest_port_name ?? 'Pelabuhan Asal' }} menuju {{ $shipment->destinationLocation?->name ?? 'Pelabuhan Tujuan' }}.</p>
                            </div>
                        </div>

                        <form action="{{ route('pickup.assignVessel', $shipment->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
                            @csrf
                            <div>
                                <label class="block text-slate-300 font-bold mb-1">Ekspedisi Pelayaran (Carrier):</label>
                                <select name="carrier_id" required class="w-full bg-slate-900 border border-slate-700 text-white rounded p-2 text-xs">
                                    @foreach ($carriers as $c)
                                        <option value="{{ $c->id }}" {{ $shipment->carrier_id == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->code }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-slate-300 font-bold mb-1">Nama Kapal Kargo (Vessel):</label>
                                <input type="text" name="vessel_name" required value="{{ $shipment->vessel_name ?? 'MV Maersk Mc-Kinney Moller' }}" placeholder="Nama Kapal..." class="w-full bg-slate-900 border border-slate-700 text-white rounded p-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-slate-300 font-bold mb-1">Kode Pelayaran (Voyage):</label>
                                <input type="text" name="voyage_code" required value="{{ $shipment->voyage_code ?? 'VOY-2026-EU01' }}" placeholder="Voyage Code..." class="w-full bg-slate-900 border border-slate-700 text-white rounded p-2 text-xs font-mono font-bold">
                            </div>
                            <div class="flex items-end">
                                <button type="submit" class="w-full py-2 px-4 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold text-xs shadow-lg hover:shadow-indigo-500/30 transition-all flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-anchor"></i>
                                    <span>Berangkatkan Kapal</span>
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <!-- 1. Advance Status Form -->
                <div class="bg-slate-800/80 p-3.5 rounded-lg border border-slate-700 flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-slate-200 mb-1 flex items-center gap-1.5">
                            <i class="fa-solid fa-forward text-cyan-400"></i> {{ __('cargo.ops_transition') }}
                        </h4>
                        <p class="text-[11px] text-slate-400 mb-3">{{ __('cargo.ops_transition_desc') }}</p>
                        <form method="POST" action="{{ route('shipments.updateStatus', $shipment->id) }}" class="space-y-2">
                            @csrf
                            <div>
                                <select name="current_status" required class="w-full bg-slate-900 border border-slate-700 text-white rounded p-1.5 text-xs">
                                    <option value="">{{ __('cargo.ops_select_legal') }}</option>
                                    @foreach ($allowedTransitions as $nextSt)
                                        <option value="{{ $nextSt }}">{{ __('cargo.status_' . $nextSt) }} ({{ $nextSt }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <input type="text" name="description" placeholder="{{ __('cargo.ops_comment_ph') }}" class="w-full bg-slate-900 border border-slate-700 text-white rounded p-1.5 text-xs">
                            <button type="submit" class="w-full mt-2 bg-marine-600 hover:bg-marine-500 text-white py-1.5 px-3 rounded text-xs font-semibold">
                                {{ __('cargo.ops_btn_transition') }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- 2. Add Tracking Checkpoint Form -->
                <div class="bg-slate-800/80 p-3.5 rounded-lg border border-slate-700 flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-slate-200 mb-1 flex items-center gap-1.5">
                            <i class="fa-solid fa-location-dot text-emerald-400"></i> {{ __('cargo.ops_add_event') }}
                        </h4>
                        <p class="text-[11px] text-slate-400 mb-3">{{ __('cargo.ops_add_event_desc') }}</p>
                        <form method="POST" action="{{ route('shipments.addTracking', $shipment->id) }}" class="space-y-2">
                            @csrf
                            <input type="hidden" name="status" value="{{ $shipment->current_status }}">
                            <div>
                                <select name="location_id" class="w-full bg-slate-900 border border-slate-700 text-white rounded p-1.5 text-xs">
                                    <option value="">{{ __('cargo.ops_choose_hub') }}</option>
                                    @foreach ($locations as $l)
                                        <option value="{{ $l->id }}">{{ $l->city }} - {{ $l->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <input type="text" name="description" required placeholder="{{ __('cargo.ops_checkpoint_ph') }}" class="w-full bg-slate-900 border border-slate-700 text-white rounded p-1.5 text-xs">
                            <button type="submit" class="w-full mt-2 bg-emerald-600 hover:bg-emerald-500 text-white py-1.5 px-3 rounded text-xs font-semibold">
                                {{ __('cargo.ops_record_btn') }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- 3. Report Exception Form -->
                <div class="bg-slate-800/80 p-3.5 rounded-lg border border-slate-700 flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-slate-200 mb-1 flex items-center gap-1.5">
                            <i class="fa-solid fa-triangle-exclamation text-rose-400"></i> {{ __('cargo.ops_raise_exception') }}
                        </h4>
                        <p class="text-[11px] text-slate-400 mb-3">{{ __('cargo.ops_raise_desc') }}</p>
                        <form method="POST" action="{{ route('shipments.addException', $shipment->id) }}" class="space-y-2">
                            @csrf
                            <div class="grid grid-cols-2 gap-1.5">
                                <select name="exception_type" required class="bg-slate-900 border border-slate-700 text-white rounded p-1.5 text-xs">
                                    <option value="WEATHER_DELAY">⛈️ Cuaca Buruk (Badai/Gelombang)</option>
                                    <option value="CUSTOMS_HOLD">🛃 Tertahan di Bea Cukai</option>
                                    <option value="PORT_CONGESTION">⚓ Pelabuhan Macet / Antre Sandar</option>
                                    <option value="DOCUMENTATION_ISSUE">📄 Masalah Dokumen / Surat Izin</option>
                                    <option value="DAMAGED">📦 Paket / Kemasan Rusak</option>
                                    <option value="MISROUTED">🧭 Salah Arah Rute Pengiriman</option>
                                </select>
                                <select name="severity" required class="bg-slate-900 border border-slate-700 text-white rounded p-1.5 text-xs">
                                    <option value="LOW">Tingkat Rendah (Ringan)</option>
                                    <option value="MEDIUM" selected>Tingkat Sedang</option>
                                    <option value="HIGH">Tingkat Tinggi (Kritis)</option>
                                </select>
                            </div>
                            <input type="text" name="description" required placeholder="{{ __('cargo.ops_notes_ph') }}" class="w-full bg-slate-900 border border-slate-700 text-white rounded p-1.5 text-xs">
                            <button type="submit" class="w-full mt-2 bg-rose-600 hover:bg-rose-500 text-white py-1.5 px-3 rounded text-xs font-semibold">
                                {{ __('cargo.ops_report_btn') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Operational Exceptions List -->
    @if ($shipment->exceptions->isNotEmpty())
        <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm space-y-4">
            <h3 class="text-sm font-black text-slate-900 flex items-center gap-2 border-b-2 border-slate-300 pb-3">
                <i class="fa-solid fa-triangle-exclamation text-rose-500"></i>
                <span>{{ __('cargo.exceptions_reported') }} ({{ $shipment->exceptions->count() }})</span>
            </h3>

            <div class="space-y-3">
                @foreach ($shipment->exceptions as $exc)
                    <div class="border-2 rounded-xl p-4 {{ $exc->status === 'RESOLVED' ? 'bg-slate-50 border-slate-300' : 'bg-rose-50/60 border-rose-300' }} text-xs shadow-sm">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-2 border-b border-slate-200/80">
                            <div class="flex items-center space-x-2">
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold {{ $exc->status === 'RESOLVED' ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-rose-100 text-rose-800 border border-rose-300' }}">
                                    {{ $exc->status === 'RESOLVED' ? 'SUDAH DISELESAIKAN' : 'KENDALA AKTIF' }}
                                </span>
                                @php
                                    $excTypeLabels = [
                                        'WEATHER_DELAY' => '⛈️ Cuaca Buruk (Badai/Gelombang)',
                                        'CUSTOMS_HOLD' => '🛃 Tertahan di Bea Cukai',
                                        'PORT_CONGESTION' => '⚓ Pelabuhan Macet / Antre Sandar',
                                        'DOCUMENTATION_ISSUE' => '📄 Masalah Dokumen / Perizinan',
                                        'DAMAGED' => '📦 Paket / Muatan Rusak',
                                        'MISROUTED' => '🧭 Salah Jalur / Rute',
                                    ];
                                    $severityLabels = [
                                        'LOW' => 'Ringan',
                                        'MEDIUM' => 'Sedang',
                                        'HIGH' => 'Tinggi / Kritis',
                                    ];
                                @endphp
                                <span class="font-bold text-slate-900">{{ $excTypeLabels[$exc->exception_type] ?? $exc->exception_type }}</span>
                                <span class="text-slate-400">&bull;</span>
                                <span class="font-semibold text-rose-700">{{ __('cargo.col_severity') }} {{ $severityLabels[$exc->severity] ?? $exc->severity }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500 font-medium">
                                {{ __('cargo.col_detected') }} {{ $exc->detected_at?->format('d M Y H:i') }}
                            </div>
                        </div>

                        <p class="text-slate-800 mt-2.5 whitespace-pre-line leading-relaxed">{{ $exc->description }}</p>

                        @if ($exc->status !== 'RESOLVED' && auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isOperator()))
                            <div class="mt-3 pt-3 border-t-2 border-rose-200 flex items-center justify-end">
                                <form method="POST" action="{{ route('exceptions.resolve', $exc->id) }}" class="flex items-center space-x-2">
                                    @csrf
                                    <input type="text" name="resolution_notes" required placeholder="{{ __('cargo.res_action_ph') }}" class="text-xs bg-white border border-slate-300 rounded px-2.5 py-1 w-64 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-3 py-1 rounded text-xs shadow-sm">
                                        {{ __('cargo.resolve_btn') }}
                                    </button>
                                </form>
                            </div>
                        @elseif ($exc->resolved_at)
                            <div class="mt-2.5 pt-2 border-t border-slate-200 text-[11px] text-emerald-700 font-medium flex items-center gap-1.5">
                                <i class="fa-solid fa-check-double text-emerald-600"></i>
                                <span>{{ __('cargo.resolved_on') }} {{ $exc->resolved_at?->format('d M Y H:i') }} {{ __('cargo.by_user') }} {{ $exc->resolver?->name ?? 'Operator' }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Chronological Tracking Timeline -->
    <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm space-y-4">
        <h3 class="text-sm font-black text-slate-900 flex items-center gap-2 border-b-2 border-slate-300 pb-3">
            <i class="fa-solid fa-timeline text-marine-600"></i>
            <span>{{ __('cargo.timeline_heading') }}</span>
        </h3>

        <div class="relative pl-7 space-y-5 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-1 before:bg-slate-300">
            @forelse ($shipment->trackingEvents as $event)
                <div class="relative">
                    <!-- Icon Marker -->
                    <div class="absolute -left-7 top-0 w-5 h-5 rounded-full border-2 border-white {{ $event->is_exception ? 'bg-rose-500 ring-4 ring-rose-200' : 'bg-marine-600 ring-4 ring-marine-200' }} shadow-sm"></div>

                    <div class="bg-slate-50 border border-slate-300 p-4 rounded-xl text-xs space-y-2 shadow-sm hover:border-slate-400 transition-colors">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 pb-1.5 border-b border-slate-200">
                            <span class="font-bold text-slate-900 flex items-center gap-2">
                                <span class="text-xs sm:text-sm">{{ $event->location_name }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $event->is_exception ? 'bg-rose-100 text-rose-800 border-rose-300' : 'bg-blue-100 text-blue-800 border-blue-300' }}">
                                    {{ __('cargo.status_' . $event->status) }} ({{ $event->status }})
                                </span>
                            </span>
                            <span class="text-[11px] font-semibold text-slate-500">
                                {{ $event->event_time?->format('d M Y H:i') }}
                            </span>
                        </div>
                        <p class="text-slate-700 leading-relaxed">{{ $event->description }}</p>
                        <div class="text-[10px] text-slate-500 pt-1.5 border-t border-slate-200 flex items-center gap-2">
                            <span>{{ __('cargo.logged_by') }} <strong class="text-slate-700">{{ $event->creator?->name ?? 'System' }}</strong></span>
                            @if ($event->latitude && $event->longitude)
                                <span>&bull;</span>
                                <span>{{ __('cargo.coords') }} <strong class="text-slate-700 font-mono">{{ number_format($event->latitude, 4) }}, {{ number_format($event->longitude, 4) }}</strong></span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-xs text-slate-500 py-4">{{ __('cargo.no_checkpoints') }}</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
