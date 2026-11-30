@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header & Search Banner -->
    <div class="bg-gradient-to-r from-marine-900 via-marine-800 to-slate-900 rounded-2xl p-6 sm:p-8 text-white shadow-lg border border-marine-700/60">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 text-[11px] font-semibold px-2.5 py-1 rounded-full mb-3 uppercase tracking-wider">
                <i class="fa-solid fa-satellite-dish"></i>
                <span>Live Corridor Tracking</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                {{ __('cargo.tracking_page_title') }}
            </h1>
            <p class="text-slate-300 text-xs sm:text-sm mt-1">
                {{ __('cargo.tracking_page_sub') }}
            </p>

            <!-- Search Bar Form -->
            <form method="GET" action="{{ route('tracking.index') }}" class="mt-6 flex flex-col sm:flex-row gap-2">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </span>
                    <input type="text" name="number" value="{{ $trackingNumber }}" required
                        placeholder="{{ __('cargo.tracking_search_ph') }}"
                        class="w-full pl-10 pr-4 py-3 bg-white/10 hover:bg-white/15 focus:bg-white text-white focus:text-slate-900 border border-white/20 focus:border-cyan-400 rounded-xl text-sm font-mono placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all shadow-inner">
                </div>
                <button type="submit" class="bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white font-bold text-sm px-6 py-3 rounded-xl shadow-lg shadow-cyan-500/20 transition-all flex items-center justify-center gap-2 shrink-0">
                    <i class="fa-solid fa-location-crosshairs"></i>
                    <span>{{ __('cargo.track_now_btn') }}</span>
                </button>
            </form>

            <!-- Quick Shipments Pills -->
            @if ($quickShipments->isNotEmpty())
                <div class="mt-4 pt-4 border-t border-marine-700/60 flex flex-wrap items-center gap-2 text-xs">
                    <span class="text-slate-400 text-[11px] font-medium">{{ __('cargo.quick_track') }}</span>
                    @foreach ($quickShipments as $qs)
                        <a href="{{ route('tracking.index', ['number' => $qs->shipment_number]) }}" 
                           class="bg-white/10 hover:bg-cyan-500/30 border border-white/10 hover:border-cyan-400/50 text-slate-200 hover:text-white px-2.5 py-1 rounded-lg font-mono text-[11px] transition-colors">
                            {{ $qs->shipment_number }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Error Message Alert -->
    @if ($errorMessage)
        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-xl flex items-center gap-3 text-xs shadow-sm">
            <i class="fa-solid fa-triangle-exclamation text-lg text-rose-600"></i>
            <div>
                <span class="font-bold">{{ $errorMessage }}</span>
            </div>
        </div>
    @endif

    <!-- Shipment Tracking Result -->
    @if ($shipment)
        <!-- Visual Stepper Progress Bar -->
        @php
            $statuses = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'];
            $currentIndex = array_search($shipment->current_status, $statuses);
            if ($shipment->current_status === 'CANCELLED') {
                $currentIndex = -1;
            }
        @endphp

        <div class="bg-white p-6 rounded-xl border-2 border-slate-300 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b-2 border-slate-300 pb-3">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-route text-cyan-600 text-base"></i>
                    <h3 class="text-sm font-black text-slate-900">{{ __('cargo.current_progress') }}</h3>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-500 font-semibold">Resi / Consignment:</span>
                    <span class="font-mono font-black text-xs bg-cyan-50 px-2.5 py-1 rounded text-cyan-800 border border-cyan-300">{{ $shipment->shipment_number }}</span>
                </div>
            </div>

            <!-- Stepper Items Grid -->
            @if ($shipment->current_status === 'CANCELLED')
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-lg text-rose-700 text-xs font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-ban text-base"></i>
                    <span>{{ __('cargo.status_CANCELLED') }} &bull; Pengiriman ini telah dibatalkan.</span>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 pt-2">
                    @foreach ($statuses as $idx => $st)
                        @php
                            $isDone = $currentIndex !== false && $idx <= $currentIndex;
                            $isCurrent = $currentIndex !== false && $idx === $currentIndex;
                        @endphp
                        <div class="relative flex flex-col items-center text-center p-3 rounded-lg border {{ $isCurrent ? 'bg-cyan-50/80 border-cyan-300 ring-2 ring-cyan-200 shadow-sm' : ($isDone ? 'bg-slate-50 border-slate-200' : 'bg-slate-50/40 border-dashed border-slate-200 opacity-60') }}">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs mb-2 {{ $isCurrent ? 'bg-cyan-500 text-white animate-pulse' : ($isDone ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-500') }}">
                                @if ($isDone && !$isCurrent)
                                    <i class="fa-solid fa-check text-xs"></i>
                                @else
                                    {{ $idx + 1 }}
                                @endif
                            </div>
                            <span class="text-xs font-bold {{ $isCurrent ? 'text-cyan-900 font-extrabold' : ($isDone ? 'text-slate-800' : 'text-slate-400') }}">
                                {{ __('cargo.status_' . $st) }}
                            </span>
                            @if ($isCurrent)
                                <span class="mt-1 text-[9px] uppercase tracking-wider font-bold bg-cyan-200/60 text-cyan-800 px-1.5 py-0.2 rounded">Aktif</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Interactive Vehicle & Ship Journey Animation -->
        @include('partials.journey_animations')

        <!-- Two Columns: Summary Card + Weather & Specs -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left: Quick Shipment Info -->
            <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm space-y-4">
                <div class="border-b-2 border-slate-300 pb-3 flex items-center justify-between">
                    <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-box text-marine-600"></i>
                        <span>{{ __('cargo.tracking_summary') }}</span>
                    </h3>
                    @if ($shipment->is_delayed)
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 flex items-center gap-1">
                            <i class="fa-solid fa-clock"></i> +{{ (float) $shipment->delay_hours }}h ({{ $shipment->delay_severity }})
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1">
                            <i class="fa-solid fa-circle-check"></i> {{ __('cargo.on_time') }}
                        </span>
                    @endif
                </div>

                <div class="space-y-2.5 text-xs">
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-300 shadow-sm">
                        <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1 border-b border-slate-200 block mb-1.5">{{ __('cargo.origin_to_dest') }}</span>
                        <div class="flex items-center space-x-2 font-bold text-slate-900 mt-1">
                            <span>{{ $shipment->originLocation?->city }} ({{ $shipment->originLocation?->code }})</span>
                            <i class="fa-solid fa-arrow-right text-[11px] text-cyan-600"></i>
                            <span>{{ $shipment->destinationLocation?->city }} ({{ $shipment->destinationLocation?->code }})</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-300 shadow-sm flex flex-col justify-between">
                            <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1 border-b border-slate-200 block mb-1.5">{{ __('cargo.col_carrier') }}</span>
                            <span class="font-bold text-slate-900 block truncate">{{ $shipment->carrier?->name }}</span>
                        </div>
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-300 shadow-sm flex flex-col justify-between">
                            <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1 border-b border-slate-200 block mb-1.5">{{ __('cargo.commodity_label') }}</span>
                            <span class="font-bold text-slate-900 truncate block">{{ $shipment->cargo_type }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-300 shadow-sm flex flex-col justify-between">
                            <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1 border-b border-slate-200 block mb-1.5">{{ __('cargo.weight_label') }}</span>
                            <span class="font-bold text-slate-900">{{ number_format($shipment->weight_kg, 1) }} kg</span>
                        </div>
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-300 shadow-sm flex flex-col justify-between">
                            <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider pb-1 border-b border-slate-200 block mb-1.5">{{ __('cargo.est_arrival') }}</span>
                            <span class="font-bold {{ $shipment->is_delayed ? 'text-rose-600' : 'text-emerald-600' }}">
                                {{ $shipment->estimated_arrival?->format('d M Y H:i') ?? '-' }}
                            </span>
                        </div>
                    </div>

                    @if ($shipment->delay_reason)
                        <div class="p-3 rounded-lg bg-amber-50 border border-amber-300 text-amber-900 text-[11px] shadow-sm">
                            <span class="font-bold block mb-1 pb-1 border-b border-amber-200"><i class="fa-solid fa-circle-exclamation text-amber-600"></i> {{ __('cargo.delay_reason') }}:</span>
                            {{ $shipment->delay_reason }}
                        </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <a href="{{ route('shipments.show', $shipment->id) }}" class="w-full inline-flex items-center justify-center gap-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs py-2 px-3 rounded-lg transition-colors">
                        <span>Lihat Rincian Lengkap Paket</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <!-- Right: Weather Telemetry Card -->
            <div class="lg:col-span-2 bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b-2 border-slate-300 pb-3">
                    <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-cloud-sun text-cyan-500"></i>
                        <span>{{ __('cargo.weather_title') }}</span>
                    </h3>
                    @if ($weatherData && $weatherData['status'] === 'online')
                        <span class="text-[10px] bg-emerald-50 text-emerald-700 border border-emerald-300 px-2 py-0.5 rounded font-bold">{{ __('cargo.weather_live') }}</span>
                    @else
                        <span class="text-[10px] bg-slate-100 text-slate-700 border border-slate-300 px-2 py-0.5 rounded font-semibold">{{ __('cargo.weather_offline') }}</span>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div class="bg-slate-50 p-3 rounded-lg border border-slate-300">
                        <span class="text-[10px] uppercase font-bold text-slate-500 block">{{ __('cargo.weather_location') }}</span>
                        <span class="font-bold text-slate-900 text-sm mt-0.5 block truncate">{{ $weatherData['location_name'] ?? 'Coordinate' }}</span>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-lg border border-slate-300">
                        <span class="text-[10px] uppercase font-bold text-slate-500 block">{{ __('cargo.weather_temp') }}</span>
                        <span class="text-xl font-black text-slate-900">{{ $weatherData['temperature'] !== null ? $weatherData['temperature'] . '°C' : 'N/A' }}</span>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-lg border border-slate-300">
                        <span class="text-[10px] uppercase font-bold text-slate-500 block">{{ __('cargo.weather_wind') }}</span>
                        <span class="text-xl font-black text-slate-900">{{ $weatherData['wind_speed'] !== null ? $weatherData['wind_speed'] . ' km/h' : 'N/A' }}</span>
                    </div>
                </div>

                <div class="text-xs text-slate-700 bg-cyan-50/80 border border-cyan-200 p-3 rounded-lg flex items-center justify-between">
                    <div>
                        <span class="font-bold text-cyan-950">{{ __('cargo.weather_condition') }}</span>
                        <span class="text-cyan-800 ml-1.5 font-medium">{{ $weatherData['condition'] ?? 'Clear / Fair' }}</span>
                    </div>
                    <span class="text-[11px] text-emerald-700 font-bold flex items-center gap-1">
                        <i class="fa-solid fa-circle-check"></i> {{ __('cargo.weather_safe') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Chronological Tracking Timeline -->
        <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm space-y-4">
            <h3 class="text-sm font-black text-slate-900 flex items-center gap-2 border-b-2 border-slate-300 pb-3">
                <i class="fa-solid fa-timeline text-marine-600"></i>
                <span>{{ __('cargo.complete_timeline') }}</span>
            </h3>

            <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                @forelse ($shipment->trackingEvents as $event)
                    <div class="relative">
                        <!-- Icon Marker -->
                        <div class="absolute -left-6 top-0 w-4 h-4 rounded-full border-2 border-white {{ $event->is_exception ? 'bg-rose-500 ring-4 ring-rose-100' : 'bg-marine-600 ring-4 ring-marine-100' }}"></div>

                        <div class="bg-slate-50 border border-slate-200/70 p-3.5 rounded-lg text-xs space-y-1">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                <span class="font-bold text-slate-900 flex items-center gap-1.5">
                                    <span>{{ $event->location_name }}</span>
                                    <span class="px-1.5 py-0.2 rounded text-[10px] font-bold {{ $event->is_exception ? 'bg-rose-100 text-rose-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ __('cargo.status_' . $event->status) }} ({{ $event->status }})
                                    </span>
                                </span>
                                <span class="text-[11px] text-slate-400">
                                    {{ $event->event_time?->format('d M Y H:i') }}
                                </span>
                            </div>
                            <p class="text-slate-600">{{ $event->description }}</p>
                            <div class="text-[10px] text-slate-400 pt-1 flex items-center gap-2">
                                <span>{{ __('cargo.logged_by') }} {{ $event->creator?->name ?? 'System' }}</span>
                                @if ($event->latitude && $event->longitude)
                                    <span>&bull;</span>
                                    <span>{{ __('cargo.coords') }} {{ number_format($event->latitude, 4) }}, {{ number_format($event->longitude, 4) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-xs text-slate-400 py-4">{{ __('cargo.no_checkpoints') }}</div>
                @endforelse
            </div>
        </div>
    @elseif (!$errorMessage)
        <!-- Empty State Prompt -->
        <div class="bg-white p-12 rounded-xl border border-slate-200/80 shadow-sm text-center max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-full bg-cyan-50 text-cyan-600 flex items-center justify-center mx-auto mb-4 text-2xl">
                <i class="fa-solid fa-boxes-packing"></i>
            </div>
            <h3 class="text-base font-bold text-slate-900 mb-1">Cari Riwayat Perjalanan Paket</h3>
            <p class="text-xs text-slate-500 mb-6">
                Ketikkan nomor resi (contoh: <span class="font-mono font-semibold text-marine-700">CT-SEAEU-2026-0001</span>) pada kolom pencarian di atas untuk melacak kargo secara real-time.
            </p>

            @if ($quickShipments->isNotEmpty())
                <div class="text-left border-t border-slate-100 pt-4">
                    <span class="text-xs font-bold text-slate-700 block mb-2">{{ __('cargo.quick_track') }}</span>
                    <div class="space-y-2">
                        @foreach ($quickShipments as $qs)
                            <a href="{{ route('tracking.index', ['number' => $qs->shipment_number]) }}" class="flex items-center justify-between p-2.5 rounded-lg border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50/40 text-xs transition-all group">
                                <span class="font-mono font-bold text-marine-700 group-hover:text-cyan-600">{{ $qs->shipment_number }}</span>
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-500">{{ $qs->originLocation?->city }} &rarr; {{ $qs->destinationLocation?->city }}</span>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:translate-x-0.5 transition-transform"></i>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
