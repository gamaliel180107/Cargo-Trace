@php
    $animSenderCity = $shipment->sender_city ?? 'Jakarta';
    $animClosestPort = $shipment->closest_port_name ?? 'Port of Tanjung Priok (Jakarta, IDTPP)';
    $animDestPort = $shipment->destinationLocation->name ?? 'Port of Singapore (Pasir Panjang Terminal)';
    $animDestCity = $shipment->destinationLocation->city ?? 'Singapore';
    $animDestCountry = $shipment->destinationLocation->country ?? 'Singapore';
    $animVesselName = $shipment->vessel_name ?? 'MV Nusantara Global Express';
    $animVoyageCode = $shipment->voyage_code ?? 'VOY-2026-ASEAN01';
    $animDistanceKm = (float) ($shipment->distance_km ?? 25.0);
    $animRatePerKm = (float) ($shipment->rate_per_km ?? 1500.0);
    $animCostPhase1 = (float) ($shipment->phase1_cost ?? ($animDistanceKm * $animRatePerKm));
    $animCostPhase2 = (float) ($shipment->phase2_cost ?? 2500000.0);
    $animResi = $shipment->shipment_number ?? 'CT-ASEAN-2026-DEMO';
    $animPickupStatus = $shipment->pickup_status ?? 'PAID_WAITING_DISPATCH';
    $animIsInternational = (bool) ($shipment->is_international ?? true);
    $animPhase2Paid = (bool) ($shipment->phase2_paid ?? false);

    // Check if this shipment has any active weather exception in DB
    $hasWeatherDelay = false;
    if (isset($shipment) && $shipment->relationLoaded('exceptions')) {
        $hasWeatherDelay = $shipment->exceptions->contains(function ($e) {
            return $e->exception_type === 'WEATHER_DELAY' && !$e->resolved_at;
        });
    }

    // Collect queue shipments if passed from operator queue
    $shipmentsList = isset($queueShipments) && count($queueShipments) > 0 ? $queueShipments : (isset($shipment) ? [$shipment] : []);

    // Format serialized shipments list for dynamic client-side switching
    $serializedShipments = [];
    foreach ($shipmentsList as $sItem) {
        if (!$sItem) continue;
        $origPortName = $sItem->closest_port_name ?? ($sItem->originLocation?->name ?? 'Port of Tanjung Priok (Jakarta, IDTPP)');
        $destName = $sItem->destinationLocation?->name ?? ($sItem->is_international ? 'Port of Singapore' : 'Pelabuhan Domestik');
        $destCity = $sItem->destinationLocation?->city ?? ($sItem->is_international ? 'Singapore' : 'Surabaya');
        $destCountry = $sItem->destinationLocation?->country ?? ($sItem->is_international ? 'Singapore' : 'Indonesia');
        $destLat = (float) ($sItem->destinationLocation?->latitude ?? 1.2842);
        $destLng = (float) ($sItem->destinationLocation?->longitude ?? 103.8010);
        $destCode = $sItem->destinationLocation?->code ?? 'SGSIN';

        $hasException = false;
        if ($sItem->relationLoaded('exceptions')) {
            $hasException = $sItem->exceptions->contains(function ($e) {
                return $e->exception_type === 'WEATHER_DELAY' && !$e->resolved_at;
            });
        }

        $serializedShipments[] = [
            'id' => $sItem->id,
            'shipment_number' => $sItem->shipment_number,
            'sender_city' => $sItem->sender_city ?? ($sItem->originLocation?->city ?? 'Jakarta'),
            'sender_name' => $sItem->sender_name ?? ($sItem->customer?->name ?? 'Customer'),
            'closest_port_name' => $origPortName,
            'destination_name' => $destName,
            'destination_city' => $destCity,
            'destination_country' => $destCountry,
            'destination_code' => $destCode,
            'destination_lat' => $destLat,
            'destination_lng' => $destLng,
            'destination_address' => $sItem->destination_address ?? null,
            'receiver_name' => $sItem->receiver_name ?? null,
            'vessel_name' => $sItem->vessel_name ?? 'MV Nusantara Global Express',
            'voyage_code' => $sItem->voyage_code ?? 'VOY-2026-ASEAN',
            'is_international' => (bool) $sItem->is_international,
            'phase1_paid' => (bool) ($sItem->phase1_paid ?? false),
            'phase2_paid' => (bool) ($sItem->phase2_paid ?? false),
            'pickup_status' => $sItem->pickup_status ?? 'WAITING_DISPATCH',
            'current_status' => $sItem->current_status ?? 'CREATED',
            'has_weather_delay' => $hasException,
            'distance_km' => (float) ($sItem->distance_km ?? 15.0),
            'cargo_type' => $sItem->cargo_type ?? 'Kargo Umum',
        ];
    }
@endphp

<div class="bg-white rounded-xl shadow-sm border-2 border-slate-300 overflow-hidden space-y-0" id="cargoGlobalAnimationContainer">
    <!-- Top Header Bar with 3-Mode View Switcher & Shipment Selector -->
    <div class="px-5 py-3.5 bg-gradient-to-r from-slate-900 via-marine-900 to-indigo-950 text-white flex flex-wrap items-center justify-between gap-3 border-b-2 border-slate-700">
        <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-lg bg-cyan-500/20 text-cyan-400 border border-cyan-500/30 flex items-center justify-center text-base shadow-inner">
                <i class="fa-solid fa-earth-asia animate-spin" style="animation-duration: 30s;"></i>
            </div>
            <div>
                <h3 class="text-sm font-black tracking-tight text-white flex items-center gap-2">
                    Simulator Perjalanan Paket Real-Time (Mobil & Kapal ASEAN)
                    <span id="badgeShipmentMode" class="text-[10px] font-bold bg-cyan-500/30 text-cyan-300 border border-cyan-500/40 px-2 py-0.5 rounded-full uppercase tracking-wider">
                        {{ $animIsInternational ? 'ASEAN Kargo' : 'Domestik' }}
                    </span>
                    <span id="badgeWeatherAlert" class="{{ $hasWeatherDelay ? '' : 'hidden' }} text-[10px] font-black bg-rose-600/90 text-white border border-rose-400 px-2 py-0.5 rounded-full flex items-center gap-1 animate-pulse">
                        <i class="fa-solid fa-cloud-bolt"></i> Cuaca Ekstrem
                    </span>
                </h3>
                <p class="text-[11px] text-slate-300 flex items-center gap-1 flex-wrap">
                    Resi: <strong id="headerResiDisplay" class="text-cyan-300 font-mono">{{ $animResi }}</strong> &bull; 
                    <span id="headerRouteDisplay">Rute: {{ $animSenderCity }} &rarr; {{ $animClosestPort }} &rarr; {{ $animDestCity }} ({{ $animDestCountry }})</span>
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <!-- Dynamic Shipment Selector Dropdown if multiple shipments exist -->
            @if (count($serializedShipments) > 1)
                <div class="flex items-center gap-1.5 bg-slate-800/90 px-2 py-1 rounded-lg border border-slate-700 text-xs">
                    <span class="text-slate-400 font-bold text-[11px]"><i class="fa-solid fa-box text-cyan-400"></i> Lacak:</span>
                    <select id="simulatorShipmentSelector" onchange="onSwitchShipmentDropdown(this.value)" class="bg-slate-900 text-cyan-200 border border-slate-600 rounded px-2 py-1 text-xs font-mono font-bold focus:outline-none focus:border-cyan-400">
                        @foreach ($serializedShipments as $idx => $sObj)
                            <option value="{{ $sObj['shipment_number'] }}" {{ $sObj['shipment_number'] === $animResi ? 'selected' : '' }}>
                                {{ $sObj['shipment_number'] }} ({{ $sObj['sender_city'] }} &rarr; {{ $sObj['destination_city'] }})
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <!-- 3 Mode Buttons -->
            <div class="flex items-center bg-slate-800/95 rounded-lg p-1 border border-slate-700 text-xs font-semibold gap-1">
                <button type="button" id="tabGlobalBtn" onclick="switchJourneyMode('global')" 
                    class="px-3 py-1.5 rounded-md bg-gradient-to-r from-cyan-600 to-blue-600 text-white font-bold shadow-sm transition-all flex items-center gap-1.5">
                    <i class="fa-solid fa-globe"></i>
                    <span>🌐 Peta Rute</span>
                </button>
                <button type="button" id="tabCarBtn" onclick="switchJourneyMode('car')" 
                    class="px-3 py-1.5 rounded-md text-slate-300 hover:text-white transition-all flex items-center gap-1.5">
                    <i class="fa-solid fa-truck-fast"></i>
                    <span>🚚 Mobil</span>
                </button>
                <button type="button" id="tabShipBtn" onclick="switchJourneyMode('ship')" 
                    class="px-3 py-1.5 rounded-md text-slate-300 hover:text-white transition-all flex items-center gap-1.5">
                    <i class="fa-solid fa-ship"></i>
                    <span>🚢 Kapal</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Route & Status Info Strip with Realtime Weather Warning -->
    <div class="bg-slate-100/90 px-5 py-2.5 border-b-2 border-slate-300 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-3">
            <!-- Stage 1 (Darat) -->
            <div class="flex items-center gap-1.5">
                <span class="w-5 h-5 rounded-full bg-cyan-600 text-white font-bold text-[10px] flex items-center justify-center">1</span>
                <span class="font-bold text-slate-800">Jemput:</span>
                <span id="stripStage1Display" class="text-slate-600">{{ $animSenderCity }} &rarr; {{ $animClosestPort }}</span>
                <span id="stripDistanceDisplay" class="text-[10px] bg-cyan-100 text-cyan-800 font-bold px-1.5 py-0.2 rounded border border-cyan-300">{{ number_format($animDistanceKm, 1) }} KM</span>
            </div>

            <i class="fa-solid fa-arrow-right text-slate-400 text-[10px] hidden sm:inline"></i>

            <!-- Stage 2 (Laut Nusantara / ASEAN) -->
            <div class="flex items-center gap-1.5">
                <span class="w-5 h-5 rounded-full bg-indigo-600 text-white font-bold text-[10px] flex items-center justify-center">2</span>
                <span class="font-bold text-slate-800">Pelayaran:</span>
                <span id="stripStage2Display" class="text-slate-600">{{ $animClosestPort }} &rarr; {{ $animDestPort }}</span>
            </div>
        </div>

        <!-- Telemetry Indicators & Weather Status -->
        <div class="flex items-center gap-2.5 font-semibold text-[11px] flex-wrap">
            <span id="weatherStatusBadge" class="px-2 py-0.5 rounded bg-emerald-100 border border-emerald-300 text-emerald-800 flex items-center gap-1 shadow-sm font-bold">
                <i class="fa-solid fa-sun text-amber-500" id="weatherIconDisplay"></i>
                <span id="weatherTextDisplay">Cuaca: Cerah / Tenang</span>
            </span>
            <span class="px-2 py-0.5 rounded bg-white border border-slate-300 text-slate-700 flex items-center gap-1 shadow-sm">
                <i class="fa-solid fa-gauge-high text-cyan-600"></i>
                <span id="activeSpeedDisplay">Speed: 45 km/h</span>
            </span>
            <span class="px-2 py-0.5 rounded bg-white border border-slate-300 text-slate-700 flex items-center gap-1 shadow-sm">
                <i class="fa-solid fa-location-crosshairs text-indigo-600"></i>
                <span id="activeCoordsDisplay">Lat: -6.20 &bull; Lng: 106.82</span>
            </span>
            <span class="px-2 py-0.5 rounded bg-emerald-100 border border-emerald-300 text-emerald-800 font-bold flex items-center gap-1 shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span id="activeProgressDisplay">0% Selesai</span>
            </span>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 1. VIEW MODE: PETA RUTE DINAMIS (LEAFLET REAL-TIME)     -->
    <!-- ======================================================== -->
    <div id="panelGlobalView" class="p-4 space-y-3">
        <!-- Interactive Leaflet Map Container -->
        <div class="relative w-full h-[520px] rounded-xl overflow-hidden border-2 border-slate-300 shadow-inner bg-slate-900">
            <!-- Leaflet Map Mount Point -->
            <div id="leafletGlobalMap" class="w-full h-full z-0"></div>

            <!-- Floating Status HUD (Top Left) -->
            <div class="absolute top-4 left-4 z-10 max-w-sm bg-slate-900/90 backdrop-blur-md text-white p-3.5 rounded-xl border border-slate-700 shadow-2xl">
                <div class="flex items-center justify-between gap-2 mb-1.5">
                    <span id="hudCorridorBadge" class="text-[10px] font-black uppercase tracking-wider text-cyan-400 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                        KORIDOR PENGIRIMAN AKTIF
                    </span>
                    <span id="hudCountryTag" class="text-[9px] font-bold px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700 uppercase">
                        {{ $animDestCountry }}
                    </span>
                </div>
                <h4 id="hudCurrentSegmentTitle" class="text-xs font-black text-white">
                    Tahap 1: Armada Mobil Kurir Menjemput Kargo
                </h4>
                <p id="hudCurrentSegmentDesc" class="text-[11px] text-slate-300 mt-0.5 leading-snug">
                    Menuju: Pelabuhan Transit (45 km/h)
                </p>

                <!-- Weather Hazard HUD Warning Box (shown when bad weather active) -->
                <div id="hudWeatherWarningBox" class="hidden mt-2 p-2 rounded-lg bg-rose-950/80 border border-rose-500/80 text-rose-200 text-[10px] flex items-start gap-2 shadow-inner">
                    <i class="fa-solid fa-triangle-exclamation text-amber-400 text-sm mt-0.5 animate-bounce"></i>
                    <div>
                        <strong class="font-extrabold text-white block">⚠️ KENDALA CUACA BURUK</strong>
                        <span>Gelombang tinggi & badai tropis di perairan. Kecepatan kapal diturunkan demi keselamatan kargo.</span>
                    </div>
                </div>

                <!-- Phase 2 Waiting Payment HUD Alert Box (shown when ship is staying at port) -->
                <div id="hudPhase2WaitingBox" class="hidden mt-2 p-2 rounded-lg bg-amber-950/90 border border-amber-500 text-amber-200 text-[10px] flex items-start gap-2 shadow-inner">
                    <i class="fa-solid fa-hourglass-half text-amber-400 text-sm mt-0.5 animate-spin" style="animation-duration: 4s;"></i>
                    <div>
                        <strong class="font-extrabold text-white block">⚓ KAPAL STANDBY DI PELABUHAN TRANSIT</strong>
                        <span>Paket telah tiba di pelabuhan hub. Kapal kargo tetap stay/bersandar di dermaga menunggu konfirmasi pembayaran Fase 2 dari customer.</span>
                    </div>
                </div>

                <div class="mt-2.5 pt-2 border-t border-slate-700/80">
                    <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden border border-slate-700">
                        <div id="hudProgressBar" class="h-full bg-gradient-to-r from-cyan-400 to-indigo-500 rounded-full transition-all duration-300" style="width: 0%"></div>
                    </div>
                </div>
            </div>

            <!-- Floating Map Layer Selector (Top Right) -->
            <div class="absolute top-4 right-4 z-10 bg-slate-900/90 backdrop-blur-md p-1.5 rounded-lg border border-slate-700 shadow-xl flex items-center gap-1 text-[11px]">
                <span class="text-slate-400 font-bold px-1.5 hidden sm:inline text-[10px] uppercase">Tampilan Peta:</span>
                <button type="button" onclick="switchMapLayer('osm')" id="btnLayerOsm" class="px-2 py-1 rounded bg-cyan-600 text-white font-bold transition-all shadow-sm">
                    <i class="fa-solid fa-map"></i> Navigasi
                </button>
                <button type="button" onclick="switchMapLayer('satellite')" id="btnLayerSat" class="px-2 py-1 rounded text-slate-300 hover:text-white transition-all">
                    <i class="fa-solid fa-satellite"></i> Satelit
                </button>
                <button type="button" onclick="switchMapLayer('ocean')" id="btnLayerOcean" class="px-2 py-1 rounded text-slate-300 hover:text-white transition-all">
                    <i class="fa-solid fa-water"></i> Samudra
                </button>
            </div>

            <!-- Bottom Map Legend Overlay -->
            <div class="absolute bottom-4 left-4 z-10 bg-slate-950/85 backdrop-blur-md text-white px-3 py-1.5 rounded-lg border border-slate-700 text-[10px] flex items-center gap-3 shadow-lg flex-wrap">
                <span class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    <span class="text-slate-300">Alamat Customer</span>
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-cyan-500"></span>
                    <span class="text-slate-300">Pelabuhan Transit</span>
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                    <span class="text-slate-300">Jalur Maritim ASEAN</span>
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <span class="text-slate-300">Pelabuhan Tujuan</span>
                </span>
                <span id="legendStormIcon" class="hidden flex items-center gap-1.5 text-rose-300 font-bold">
                    <i class="fa-solid fa-cloud-bolt text-amber-400"></i> Area Badai Cuaca
                </span>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 2. VIEW MODE: DETAIL GERAK MOBIL PENJEMPUT (ZOOM VIEW)  -->
    <!-- ======================================================== -->
    <div id="panelCarView" class="p-5 space-y-4 hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b-2 border-slate-300">
            <div>
                <div class="text-xs font-bold text-slate-800 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-cyan-500 animate-ping"></span>
                    Detail Visual Mobil Kurir Penjemput (Fase 1: Penjemputan Darat)
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">
                    Rute Darat: <strong id="carDetailOriginText" class="text-slate-800">{{ $animSenderCity }}</strong> &rarr; <strong id="carDetailHubText" class="text-slate-800">{{ $animClosestPort }}</strong> (Tarif Flat Rp 1.500/KM)
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-cyan-100 text-cyan-800 border border-cyan-300 flex items-center gap-1">
                    <i class="fa-solid fa-van-shuttle text-cyan-600"></i> Armada Bergerak
                </span>
            </div>
        </div>

        <!-- High Detail Street Canvas Visualizer with Weather Filter -->
        <div id="carCanvasBox" class="relative w-full h-52 rounded-xl overflow-hidden bg-gradient-to-b from-sky-400 via-sky-200 to-slate-200 border-2 border-slate-300 shadow-inner select-none transition-colors duration-500">
            <!-- Bad Weather Rain Overlay on Road View (toggled on storm) -->
            <div id="carRainOverlay" class="absolute inset-0 pointer-events-none z-15 hidden bg-slate-900/40">
                <div class="w-full h-full opacity-60 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px] animate-pulse"></div>
            </div>

            <!-- Skyline Cityscape in Background -->
            <div id="carSkylineBg" class="absolute bottom-20 left-0 right-0 flex items-end justify-around text-slate-400/40 pointer-events-none">
                <i class="fa-solid fa-building text-6xl"></i>
                <i class="fa-solid fa-city text-5xl"></i>
                <i class="fa-solid fa-industry text-3xl"></i>
                <i class="fa-solid fa-warehouse text-3xl"></i>
            </div>

            <!-- Road Surface -->
            <div class="absolute bottom-0 left-0 right-0 h-20 bg-slate-900 border-t-4 border-slate-950 flex flex-col justify-center">
                <div class="w-full h-1.5 border-t-2 border-dashed border-amber-300 opacity-90" id="roadLineDetail"></div>
            </div>

            <!-- Origin Marker (Customer House) -->
            <div class="absolute bottom-20 left-4 text-center z-10">
                <div class="text-[10px] font-black bg-white/95 px-2 py-0.5 rounded shadow text-slate-900 border border-slate-300 mb-0.5">
                    📍 Rumah Customer (<span id="carViewCityText">{{ $animSenderCity }}</span>)
                </div>
                <div class="text-rose-600 text-2xl">
                    <i class="fa-solid fa-house-chimney-user"></i>
                </div>
            </div>

            <!-- Destination Marker (Seaport Hub) -->
            <div class="absolute bottom-20 right-4 text-center z-10">
                <div class="text-[10px] font-black bg-cyan-600 px-2 py-0.5 rounded shadow text-white border border-cyan-700 mb-0.5">
                    ⚓ <span id="carViewHubText">{{ $animClosestPort }}</span>
                </div>
                <div class="text-cyan-700 text-2xl">
                    <i class="fa-solid fa-anchor"></i>
                </div>
            </div>

            <!-- Moving Courier Van Graphic -->
            <div id="vanMoverDetail" class="absolute bottom-5 left-10 z-20 transition-all duration-300 flex items-center">
                <div class="relative">
                    <div class="absolute -right-20 top-2 w-20 h-10 bg-gradient-to-r from-amber-200/50 to-transparent clip-path-beam pointer-events-none"></div>

                    <div class="absolute -left-4 bottom-2 flex gap-1 animate-ping">
                        <span class="w-2 h-2 rounded-full bg-slate-400 opacity-70"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300 opacity-50"></span>
                    </div>

                    <!-- Van Main Body -->
                    <div class="bg-gradient-to-r from-cyan-700 via-cyan-500 to-blue-600 text-white rounded-t-xl rounded-br-md shadow-2xl border-2 border-cyan-300 px-3 py-2 flex items-center gap-2.5">
                        <div class="w-5 h-5 rounded-md bg-cyan-950/70 border border-cyan-400 flex items-center justify-center text-[10px] font-black text-cyan-200 shadow-inner">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <div class="leading-none">
                            <div class="text-[10px] font-black tracking-widest text-white drop-shadow">CARGOTRACE</div>
                            <div class="text-[8px] font-bold text-cyan-100 tracking-wider">EXPRESS ARMADA JEMPUT</div>
                        </div>
                        <div class="w-4 h-5 bg-sky-200/90 rounded-tr border-r-2 border-sky-400 flex items-center justify-center">
                            <i class="fa-solid fa-user text-[8px] text-slate-700"></i>
                        </div>
                        <div class="w-2 h-3 bg-amber-300 rounded-r shadow-md animate-pulse"></div>
                    </div>

                    <!-- Spinning Alloy Wheels -->
                    <div class="flex justify-between px-3 -mt-2.5 relative z-30">
                        <div class="w-5 h-5 rounded-full bg-slate-950 border-2 border-slate-300 flex items-center justify-center shadow-lg animate-spin" style="animation-duration: 0.5s;">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                        </div>
                        <div class="w-5 h-5 rounded-full bg-slate-950 border-2 border-slate-300 flex items-center justify-center shadow-lg animate-spin" style="animation-duration: 0.5s;">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 3. VIEW MODE: DETAIL GERAK KAPAL SAMUDRA (VESSEL ZOOM)  -->
    <!-- ======================================================== -->
    <div id="panelShipView" class="p-5 space-y-4 hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b-2 border-slate-300">
            <div>
                <div class="text-xs font-bold text-slate-800 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-500 animate-ping"></span>
                    Detail Visual Kapal Kargo Maritim (Fase 2: Koridor Laut ASEAN)
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">
                    Kapal: <strong id="shipVesselNameText" class="text-slate-800">{{ $animVesselName }}</strong> (Voyage: <span id="shipVoyageCodeText">{{ $animVoyageCode }}</span>) &bull; Rute: <span id="shipOriginText">{{ $animClosestPort }}</span> &rarr; <span id="shipDestText">{{ $animDestPort }} ({{ $animDestCountry }})</span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-100 text-indigo-800 border border-indigo-300 flex items-center gap-1">
                    <i class="fa-solid fa-anchor text-indigo-600"></i> Kapal Berlayar
                </span>
            </div>
        </div>

        <!-- High Detail Ocean Canvas Visualizer with Storm / Bad Weather Effects -->
        <div id="shipCanvasBox" class="relative w-full h-52 rounded-xl overflow-hidden bg-gradient-to-b from-sky-400 via-sky-300 to-indigo-950 border-2 border-slate-300 shadow-inner select-none transition-all duration-700">
            <!-- Bad Weather Heavy Storm Clouds & Rain / Lightning (Shown when weather hazard is active) -->
            <div id="shipStormOverlay" class="absolute inset-0 pointer-events-none z-15 hidden bg-gradient-to-b from-slate-950/80 via-slate-900/60 to-indigo-950/80">
                <!-- Lightning flash simulation -->
                <div id="lightningFlash" class="absolute inset-0 bg-white/20 opacity-0 transition-opacity duration-100"></div>
                <!-- Heavy rain streaks -->
                <div class="absolute inset-0 opacity-70 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:12px_12px] animate-pulse"></div>
                <!-- Storm Clouds & Thunder icon -->
                <div class="absolute top-2 left-1/3 text-amber-400 text-2xl animate-bounce">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <div class="absolute top-3 left-1/2 text-slate-300 text-3xl animate-pulse">
                    <i class="fa-solid fa-cloud-showers-heavy"></i>
                </div>
            </div>

            <!-- Normal Sky Elements: Maritime Birds & Clouds -->
            <div id="shipNormalSky" class="absolute top-3 left-12 text-white/80 text-2xl animate-pulse">
                <i class="fa-solid fa-cloud"></i>
            </div>
            <div id="shipNormalBirds" class="absolute top-4 right-20 flex items-center gap-2 text-slate-700/60 text-xs">
                <i class="fa-solid fa-dove"></i>
                <i class="fa-solid fa-dove text-[10px]"></i>
            </div>

            <!-- Destination Port & Lighthouse -->
            <div class="absolute bottom-20 right-4 text-center z-10">
                <div id="shipDestBadgeDetail" class="text-[9px] font-extrabold bg-white/95 px-2 py-0.5 rounded shadow text-indigo-900 border border-indigo-200 mb-0.5">
                    🏰 {{ $animDestPort }}
                </div>
                <div class="text-amber-300 text-2xl animate-pulse">
                    <i class="fa-solid fa-tower-observation"></i>
                </div>
            </div>

            <!-- Origin Seaport Marker -->
            <div class="absolute bottom-20 left-4 text-center z-10">
                <div id="shipOriginBadgeDetail" class="text-[9px] font-extrabold bg-white/95 px-2 py-0.5 rounded shadow text-slate-800 border border-slate-200 mb-0.5">
                    ⚓ {{ $animClosestPort }}
                </div>
                <div class="text-cyan-700 text-2xl">
                    <i class="fa-solid fa-anchor"></i>
                </div>
            </div>

            <!-- Dynamic Ocean Waves -->
            <div id="shipWaveBase" class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-marine-950 via-blue-900 to-blue-800 overflow-hidden transition-all duration-500">
                <div class="w-full h-2 border-b-2 border-dashed border-sky-300/40 opacity-70 animate-pulse"></div>
                <div class="w-full h-2 border-b border-white/20 mt-2"></div>
                <div class="w-full h-2 border-b border-white/10 mt-3"></div>
            </div>

            <!-- Ultra-Detailed Moving Ocean Container Vessel -->
            <div id="shipMoverDetail" class="absolute bottom-9 left-12 z-20 transition-all duration-300 flex items-center">
                <div class="relative">
                    <!-- Smokestack Exhaust Smoke -->
                    <div class="absolute left-6 -top-4 flex flex-col gap-1 items-center animate-bounce">
                        <span class="w-2 h-2 rounded-full bg-slate-300 opacity-60"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 opacity-40"></span>
                    </div>

                    <!-- Multi-Tier Container Stacks -->
                    <div class="flex gap-1 pl-10 -mb-1 relative z-20">
                        <div class="flex flex-col gap-0.5">
                            <div class="w-4 h-2.5 bg-cyan-600 rounded-t-sm border border-cyan-400"></div>
                            <div class="w-4 h-2.5 bg-rose-600 border border-rose-400"></div>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <div class="w-4 h-2.5 bg-amber-500 rounded-t-sm border border-amber-300"></div>
                            <div class="w-4 h-2.5 bg-emerald-600 border border-emerald-400"></div>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <div class="w-4 h-2.5 bg-blue-600 rounded-t-sm border border-blue-400"></div>
                            <div class="w-4 h-2.5 bg-amber-600 border border-amber-400"></div>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <div class="w-4 h-2.5 bg-rose-700 rounded-t-sm border border-rose-500"></div>
                            <div class="w-4 h-2.5 bg-cyan-700 border border-cyan-500"></div>
                        </div>
                    </div>

                    <!-- Ship Bridge & Radar Structure -->
                    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white rounded-b-2xl border-t-2 border-rose-600 px-5 py-2 shadow-2xl flex items-center gap-2.5">
                        <div class="w-5 h-6 bg-white/95 rounded-t border border-slate-400 flex flex-col items-center justify-between p-0.5">
                            <div class="w-2.5 h-1 bg-amber-400 rounded-full animate-spin"></div>
                            <div class="w-full h-1.5 bg-cyan-700 rounded-sm"></div>
                        </div>
                        <div>
                            <div id="shipHullVesselName" class="text-[10px] font-black tracking-widest text-amber-300 uppercase drop-shadow">
                                {{ strtoupper($animVesselName) }}
                            </div>
                            <div id="shipHullVoyageName" class="text-[7px] text-slate-300 tracking-wider">
                                VOYAGE: {{ $animVoyageCode }} &bull; ASEAN CORRIDOR
                            </div>
                        </div>
                    </div>

                    <!-- Water Foam Wake Splashes -->
                    <div class="absolute -bottom-2 -left-6 w-10 h-2 bg-white/40 rounded-full blur-xs animate-pulse"></div>
                    <div class="absolute -bottom-1 -right-4 w-6 h-1.5 bg-white/60 rounded-full animate-ping"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Common Interactive Controls Bar with Real-Time Weather Simulator Toggle -->
    <div class="px-5 py-3.5 bg-slate-50 border-t-2 border-slate-300 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" onclick="playGlobalJourney()" class="px-4 py-2 rounded-lg bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-xs font-black shadow-md hover:shadow-cyan-500/30 transition-all flex items-center gap-1.5">
                <i class="fa-solid fa-play"></i>
                <span>Putar Simulasi</span>
            </button>
            <button type="button" onclick="pauseGlobalJourney()" class="px-3.5 py-2 rounded-lg bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold border border-slate-300 transition-colors flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-pause"></i>
                <span>Jeda</span>
            </button>
            <button type="button" onclick="resetGlobalJourney()" class="px-3.5 py-2 rounded-lg bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold border border-slate-300 transition-colors flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-rotate-left"></i>
                <span>Reset Awal</span>
            </button>

            <!-- Real-Time Weather Hazard Toggle Button -->
            <button type="button" id="btnToggleWeather" onclick="toggleWeatherHazard()" class="px-3.5 py-2 rounded-lg text-xs font-bold border transition-all flex items-center gap-1.5 shadow-sm {{ $hasWeatherDelay ? 'bg-rose-600 hover:bg-rose-500 text-white border-rose-700' : 'bg-slate-200 hover:bg-slate-300 text-slate-800 border-slate-300' }}">
                <i class="fa-solid fa-cloud-bolt text-amber-400"></i>
                <span id="btnToggleWeatherText">{{ $hasWeatherDelay ? 'Matikan Simulasi Badai (Normal)' : '⛈️ Simulasi Cuaca Buruk (Badai/Gelombang)' }}</span>
            </button>
        </div>

        <!-- Speed Selector Controls (Real-time Realistic Pace & Fast Forward) -->
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-slate-600"><i class="fa-solid fa-gauge-high text-cyan-600 mr-1"></i> Kecepatan:</span>
            <div class="inline-flex rounded-lg p-0.5 bg-slate-200 border border-slate-300 text-xs font-bold">
                <button type="button" onclick="setJourneySpeed(1)" id="spd1Btn" class="px-2.5 py-1 rounded bg-white text-slate-800 shadow-sm transition-all" title="Kecepatan Alami / Realistis">1x (Normal)</button>
                <button type="button" onclick="setJourneySpeed(2)" id="spd2Btn" class="px-2.5 py-1 rounded text-slate-600 hover:text-slate-800 transition-all" title="Percepat 2x">2x</button>
                <button type="button" onclick="setJourneySpeed(4)" id="spd4Btn" class="px-2.5 py-1 rounded text-slate-600 hover:text-slate-800 transition-all" title="Percepat 4x">4x</button>
                <button type="button" onclick="setJourneySpeed(8)" id="spd8Btn" class="px-2.5 py-1 rounded text-slate-600 hover:text-slate-800 transition-all" title="Percepat Cepat 8x">8x ⚡</button>
            </div>
        </div>
    </div>
</div>

<script>
    // All available shipments serialized from backend
    const clientShipmentsData = @json($serializedShipments);

    // Coordinate Dictionary for Indonesian Origin Ports & ASEAN Target Ports
    const PORT_COORDINATES = {
        // Indonesian Domestic Hub Ports
        'IDTPP': { name: 'Port of Tanjung Priok', city: 'Jakarta', lat: -6.1033, lng: 106.8827 },
        'IDSUB': { name: 'Port of Tanjung Perak', city: 'Surabaya', lat: -7.1995, lng: 112.7303 },
        'IDBLW': { name: 'Port of Belawan', city: 'Medan', lat: 3.7842, lng: 98.6833 },
        'IDSRG': { name: 'Port of Tanjung Emas', city: 'Semarang', lat: -6.9536, lng: 110.4208 },
        'IDMAK': { name: 'Port of Makassar', city: 'Makassar', lat: -5.1213, lng: 119.4116 },
        'IDBTM': { name: 'Port of Batu Ampar', city: 'Batam', lat: 1.1578, lng: 103.9961 },

        // 10 ASEAN Destination Countries Ports
        'SGSIN': { name: 'Port of Singapore', city: 'Singapore', country: 'Singapore', lat: 1.2842, lng: 103.8010 },
        'SGSIN-AIR': { name: 'Singapore Changi Air Logistics', city: 'Singapore', country: 'Singapore', lat: 1.3644, lng: 103.9915 },
        'MYPKG': { name: 'Port Klang Northport', city: 'Port Klang', country: 'Malaysia', lat: 3.0031, lng: 101.3934 },
        'THLCH': { name: 'Laem Chabang Port', city: 'Chonburi', country: 'Thailand', lat: 13.0827, lng: 100.8837 },
        'VNSGN': { name: 'Cat Lai Port (Saigon Port)', city: 'Ho Chi Minh City', country: 'Vietnam', lat: 10.7578, lng: 106.7925 },
        'PHMNL': { name: 'Port of Manila (South Harbor)', city: 'Manila', country: 'Philippines', lat: 14.5833, lng: 120.9667 },
        'BNMUA': { name: 'Muara Port', city: 'Bandar Seri Begawan', country: 'Brunei Darussalam', lat: 5.0250, lng: 115.0667 },
        'KHPNH': { name: 'Phnom Penh Autonomous Port', city: 'Phnom Penh', country: 'Cambodia', lat: 11.5760, lng: 104.9280 },
        'MMRGN': { name: 'Yangon Port', city: 'Yangon', country: 'Myanmar', lat: 16.7730, lng: 96.1600 },
        'TLDIL': { name: 'Port of Dili', city: 'Dili', country: 'Timor Leste', lat: -8.5530, lng: 125.5730 },
        'LAVTE': { name: 'Vientiane Logistics Park', city: 'Vientiane', country: 'Laos', lat: 17.8830, lng: 102.7330 }
    };

    // Comprehensive Coordinate Dictionary for Indonesian Cities & Districts
    const INDONESIA_CITIES_COORDS = {
        // Aceh & Sumatera
        'Lhokseumawe': [5.1801, 97.1507],
        'Banda Aceh': [5.5483, 95.3238],
        'Langsa': [4.4714, 97.9683],
        'Sabang': [5.8933, 95.3167],
        'Meulaboh': [4.1450, 96.1285],
        'Medan': [3.5952, 98.6722],
        'Binjai': [3.6000, 98.4833],
        'Tebing Tinggi': [3.3285, 99.1625],
        'Pematangsiantar': [2.9600, 99.0600],
        'Sibolga': [1.7428, 98.7792],
        'Padang': [-0.9471, 100.4172],
        'Bukittinggi': [-0.3056, 100.3692],
        'Pekanbaru': [0.5071, 101.4478],
        'Dumai': [1.6667, 101.4500],
        'Batam': [1.1301, 104.0529],
        'Tanjungpinang': [0.9167, 104.4500],
        'Jambi': [-1.6101, 103.6131],
        'Palembang': [-2.9909, 104.7566],
        'Bengkulu': [-3.8004, 102.2655],
        'Bandar Lampung': [-5.4500, 105.2667],
        'Pangkalpinang': [-2.1333, 106.1167],

        // Jawa & Banten
        'Jakarta': [-6.2088, 106.8456],
        'Jakarta Utara': [-6.1214, 106.7741],
        'Jakarta Barat': [-6.1683, 106.7589],
        'Jakarta Selatan': [-6.2615, 106.8106],
        'Jakarta Timur': [-6.2250, 106.9004],
        'Jakarta Pusat': [-6.1805, 106.8284],
        'Tangerang': [-6.1783, 106.6319],
        'Serang': [-6.1200, 106.1500],
        'Cilegon': [-6.0167, 106.0500],
        'Bandung': [-6.9175, 107.6191],
        'Bekasi': [-6.2383, 106.9756],
        'Depok': [-6.4025, 106.7942],
        'Bogor': [-6.5950, 106.8167],
        'Cirebon': [-6.7320, 108.5523],
        'Semarang': [-6.9667, 110.4167],
        'Surakarta': [-7.5700, 110.8297],
        'Solo': [-7.5700, 110.8297],
        'Yogyakarta': [-7.7956, 110.3695],
        'Magelang': [-7.4706, 110.2178],
        'Tegal': [-6.8694, 109.1402],
        'Pekalongan': [-6.8886, 109.6753],
        'Purwokerto': [-7.4244, 109.2302],
        'Surabaya': [-7.2575, 112.7521],
        'Sidoarjo': [-7.4478, 112.7183],
        'Gresik': [-7.1567, 112.6556],
        'Malang': [-7.9667, 112.6326],
        'Batu': [-7.8711, 112.5270],
        'Pasuruan': [-7.6469, 112.9078],
        'Probolinggo': [-7.7547, 113.2159],
        'Kediri': [-7.8480, 112.0178],
        'Madiun': [-7.6298, 111.5239],
        'Jember': [-8.1724, 113.7007],
        'Banyuwangi': [-8.2192, 114.3692],

        // Kalimantan
        'Pontianak': [-0.0263, 109.3425],
        'Singkawang': [0.9071, 108.9872],
        'Palangka Raya': [-2.2077, 113.9165],
        'Banjarmasin': [-3.3167, 114.5901],
        'Banjarbaru': [-3.4400, 114.8300],
        'Balikpapan': [-1.2379, 116.8289],
        'Samarinda': [-0.5022, 117.1536],
        'Bontang': [0.1333, 117.5000],
        'Tarakan': [3.3000, 117.6333],

        // Sulawesi
        'Makassar': [-5.1477, 119.4327],
        'Parepare': [-4.0133, 119.6253],
        'Palopo': [-2.9944, 120.1969],
        'Manado': [1.4748, 124.8421],
        'Bitung': [1.4451, 125.1824],
        'Palu': [-0.9000, 119.8333],
        'Kendari': [-3.9985, 122.5126],
        'Gorontalo': [0.5435, 123.0568],
        'Mamuju': [-2.6775, 118.8875],

        // Bali & Nusa Tenggara
        'Denpasar': [-8.6705, 115.2126],
        'Mataram': [-8.5833, 116.1167],
        'Kupang': [-10.1772, 123.6070],
        'Labuan Bajo': [-8.4964, 119.8877],
        'Dili': [-8.5530, 125.5730],

        // Maluku & Papua
        'Ambon': [-3.6954, 128.1814],
        'Ternate': [0.7833, 127.3667],
        'Jayapura': [-2.5337, 140.7181],
        'Sorong': [-0.8833, 131.2500],
        'Manokwari': [-0.8615, 134.0620],
        'Timika': [-4.5467, 136.8837],
        'Merauke': [-8.4991, 140.4011]
    };

    /**
     * Helper to find exact or fuzzy coordinates of city string
     */
    function findCityCoordinates(cityName) {
        if (!cityName) return [-6.2088, 106.8456]; // default Jakarta
        const trimmed = cityName.trim();
        if (INDONESIA_CITIES_COORDS[trimmed]) {
            return INDONESIA_CITIES_COORDS[trimmed];
        }

        const lower = trimmed.toLowerCase();
        for (const [key, coords] of Object.entries(INDONESIA_CITIES_COORDS)) {
            const keyLower = key.toLowerCase();
            if (lower.includes(keyLower) || keyLower.includes(lower)) {
                return coords;
            }
        }

        // If from Aceh / North Sumatra
        if (lower.includes('aceh')) return [5.5483, 95.3238];
        if (lower.includes('sumatera utara') || lower.includes('medan')) return [3.5952, 98.6722];
        if (lower.includes('riau') || lower.includes('pekanbaru')) return [0.5071, 101.4478];
        if (lower.includes('jawa barat') || lower.includes('bandung')) return [-6.9175, 107.6191];
        if (lower.includes('jawa tengah') || lower.includes('semarang')) return [-6.9667, 110.4167];
        if (lower.includes('jawa timur') || lower.includes('surabaya')) return [-7.2575, 112.7521];

        return [-6.2088, 106.8456]; // Fallback Jakarta
    }

    // Global Simulator State
    let journeyState = {
        mode: 'global',
        isPlaying: false,
        speedMultiplier: 1,
        progress: 0,
        timer: null,
        map: null,
        activeShipment: null,
        hasWeatherObstacle: {{ $hasWeatherDelay ? 'true' : 'false' }},
        lightningInterval: null,
        routeLayers: [],
        markers: {
            van: null,
            ship: null,
            originPin: null,
            hubPin: null,
            destPin: null,
            stormMarker: null,
            shelterPin: null,
            checkpointPins: []
        },
        routePoints: [],
        hubIndex: 2,
        weatherSafePort: null // Pelabuhan transit darurat jika kapal terjebak badai
    };

    /**
     * Membangun jalur darat realistis mengikuti koridor Jalan Raya Lintas / Jalan Tol
     * Menghindari mobil memotong pegunungan atau garis lurus tak beraturan
     */
    function buildRealisticLandRoute(senderCity, senderCoord, hubName, hubCoord) {
        const waypoints = [];
        const sc = (senderCity || '').toLowerCase();
        const hn = (hubName || '').toLowerCase();

        if (sc.includes('banda aceh') && hn.includes('belawan')) {
            // Jalur Jalan Lintas Sumatera (Jalan Nasional 1 - Garis Merah di Peta)
            // Mengikuti lekukan jalan aspal pesisir utara dan timur Aceh secara detail:
            // Banda Aceh -> Sibreh -> Seulimeum -> Saree -> Padang Tiji -> Sigli -> Lueng Putu -> Meureudu -> Ulee Glee -> Bireuen -> Matang Glumpang Dua -> Gandapura -> Krueng Geukueh -> Lhokseumawe -> Lhoksukon -> Panton Labu -> Idi Rayeuk -> Peureulak -> Langsa -> Kuala Simpang -> Pangkalan Brandan -> Tanjung Pura -> Stabat -> Binjai -> Belawan
            waypoints.push({ type: 'land', name: 'Jalan Nasional 1 (Sibreh / Indrapuri)', lat: 5.4300, lng: 95.4300, speed: '60 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Seulimeum)', lat: 5.3400, lng: 95.6300, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Lembah Seulawah / Saree)', lat: 5.3800, lng: 95.7300, speed: '55 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Nasional 1 (Padang Tiji)', lat: 5.3750, lng: 95.8600, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Kota Sigli)', lat: 5.3850, lng: 95.9600, speed: '50 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Beureunuen)', lat: 5.3300, lng: 96.0000, speed: '55 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Lueng Putu)', lat: 5.2750, lng: 96.1500, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Meureudu)', lat: 5.2500, lng: 96.2500, speed: '60 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Ulee Glee)', lat: 5.2300, lng: 96.3800, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Samalanga)', lat: 5.2100, lng: 96.4800, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Kota Bireuen)', lat: 5.2050, lng: 96.7000, speed: '50 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Matang Glumpang Dua)', lat: 5.2000, lng: 96.8200, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Gandapura)', lat: 5.2050, lng: 96.9300, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Krueng Geukueh / Dewantara)', lat: 5.2400, lng: 97.0200, speed: '60 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Batuphat Barat)', lat: 5.2150, lng: 97.0900, speed: '60 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Pintu Masuk Kota Lhokseumawe)', lat: 5.1700, lng: 97.1350, speed: '55 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Punteuet / Blang Mangat)', lat: 5.1300, lng: 97.1650, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Geudong / Samudera Pasai)', lat: 5.1100, lng: 97.2100, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Lhoksukon)', lat: 5.0400, lng: 97.3200, speed: '60 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Panton Labu)', lat: 5.0000, lng: 97.4900, speed: '60 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Arakundo / Simpang Ulim)', lat: 4.9800, lng: 97.6000, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Idi Rayeuk)', lat: 4.9600, lng: 97.7700, speed: '60 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Peureulak)', lat: 4.8000, lng: 97.8800, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Bayeun)', lat: 4.6000, lng: 97.9400, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Kota Langsa)', lat: 4.4700, lng: 97.9650, speed: '50 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Kuala Simpang - Aceh Tamiang)', lat: 4.2800, lng: 98.0500, speed: '60 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Semadam / Perbatasan Sumut)', lat: 4.1600, lng: 98.1500, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Besitang)', lat: 4.0800, lng: 98.2000, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Pangkalan Brandan)', lat: 4.0200, lng: 98.2800, speed: '60 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Tanjung Pura)', lat: 3.9100, lng: 98.4200, speed: '60 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Tol Binjai - Langsa (Gerbang Tol Stabat)', lat: 3.7500, lng: 98.4600, speed: '80 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Tol Medan - Binjai', lat: 3.6500, lng: 98.5800, speed: '85 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Tol Belmera (Akses Langsung Pelabuhan Belawan)', lat: 3.7300, lng: 98.6600, speed: '70 km/h' });
        } else if (sc.includes('lhokseumawe') && hn.includes('belawan')) {
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Geudong)', lat: 5.1100, lng: 97.2100, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Lhoksukon)', lat: 5.0400, lng: 97.3200, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Panton Labu)', lat: 5.0000, lng: 97.4900, speed: '60 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Idi Rayeuk)', lat: 4.9600, lng: 97.7700, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Peureulak)', lat: 4.8000, lng: 97.8800, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Kota Langsa)', lat: 4.4700, lng: 97.9650, speed: '60 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Kuala Simpang)', lat: 4.2800, lng: 98.0500, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Lintas Sumatera (Pangkalan Brandan)', lat: 4.0200, lng: 98.2800, speed: '65 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Tol Binjai - Langsa (Stabat)', lat: 3.7500, lng: 98.4600, speed: '80 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Tol Belmera Akses Belawan', lat: 3.7300, lng: 98.6600, speed: '70 km/h' });
        } else if (sc.includes('medan') && hn.includes('belawan')) {
            waypoints.push({ type: 'land', name: 'Jalan Lintas Medan - Belawan (Krakatau)', lat: 3.6400, lng: 98.6750, speed: '50 km/h' });
            waypoints.push({ type: 'land', name: 'Akses Tol Belmera Menuju Dermaga', lat: 3.7300, lng: 98.6600, speed: '70 km/h' });
        } else if (sc.includes('bandung') && hn.includes('priok')) {
            // Tol Cipularang - Jakarta Cikampek - Tanjung Priok
            waypoints.push({ type: 'land', name: 'Gerbang Tol Pasteur (Bandung)', lat: -6.8900, lng: 107.5700, speed: '70 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Tol Cipularang (Purwakarta)', lat: -6.5500, lng: 107.4300, speed: '80 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Tol Jakarta - Cikampek (Bekasi)', lat: -6.2600, lng: 107.0500, speed: '85 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Tol Akses Tanjung Priok (Koja)', lat: -6.1300, lng: 106.9100, speed: '60 km/h' });
        } else if (sc.includes('semarang') && hn.includes('emas')) {
            waypoints.push({ type: 'land', name: 'Jalan Arteri Lingkar Utara Semarang', lat: -6.9600, lng: 110.4100, speed: '55 km/h' });
        } else if (sc.includes('solo') || sc.includes('surakarta')) {
            if (hn.includes('emas') || hn.includes('semarang')) {
                waypoints.push({ type: 'land', name: 'Jalan Tol Solo - Semarang (Boyolali)', lat: -7.5200, lng: 110.6000, speed: '80 km/h' });
                waypoints.push({ type: 'land', name: 'Jalan Tol Semarang Gerbang Tembalang', lat: -7.0500, lng: 110.4300, speed: '75 km/h' });
            } else {
                waypoints.push({ type: 'land', name: 'Jalan Tol Trans Jawa (Ngawi - Kertosono)', lat: -7.4500, lng: 111.4500, speed: '85 km/h' });
                waypoints.push({ type: 'land', name: 'Jalan Tol Surabaya - Mojokerto', lat: -7.3800, lng: 112.5500, speed: '85 km/h' });
            }
        } else if (sc.includes('malang') && hn.includes('perak')) {
            waypoints.push({ type: 'land', name: 'Jalan Tol Pandaan - Malang', lat: -7.7800, lng: 112.7000, speed: '80 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Tol Porong - Sidoarjo', lat: -7.5000, lng: 112.7100, speed: '85 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Tol Surabaya - Gempol / Margomulyo', lat: -7.2600, lng: 112.6800, speed: '70 km/h' });
        } else {
            // Jalur darat umum: 2 waypoint jalan arteri/tol realistis
            const lat1 = Number((senderCoord[0] + (hubCoord[0] - senderCoord[0]) * 0.35).toFixed(4));
            const lng1 = Number((senderCoord[1] + (hubCoord[1] - senderCoord[1]) * 0.35).toFixed(4));
            const lat2 = Number((senderCoord[0] + (hubCoord[0] - senderCoord[0]) * 0.75).toFixed(4));
            const lng2 = Number((senderCoord[1] + (hubCoord[1] - senderCoord[1]) * 0.75).toFixed(4));
            waypoints.push({ type: 'land', name: 'Jalan Nasional / Akses Logistik Wilayah', lat: lat1, lng: lng1, speed: '60 km/h' });
            waypoints.push({ type: 'land', name: 'Jalan Tol Menuju Kawasan Pelabuhan', lat: lat2, lng: lng2, speed: '75 km/h' });
        }

        return waypoints;
    }

    /**
     * Build Dynamic Waypoints based on Tracked Shipment
     */
    function buildDynamicRoutePoints(shipment) {
        const senderCity = shipment.sender_city || 'Jakarta';
        const senderCoord = findCityCoordinates(senderCity);

        // Find closest hub coordinates
        let hubCoord = [-6.1033, 106.8827]; // default Tanjung Priok
        let hubName = shipment.closest_port_name || 'Port of Tanjung Priok';

        if (shipment.closest_port_name) {
            const cpUpper = shipment.closest_port_name.toUpperCase();
            if (cpUpper.includes('BELAWAN') || cpUpper.includes('MEDAN') || cpUpper.includes('IDBLW')) {
                hubCoord = [3.7842, 98.6833];
                hubName = 'Port of Belawan (Medan)';
            } else if (cpUpper.includes('PERAK') || cpUpper.includes('SURABAYA') || cpUpper.includes('IDSUB')) {
                hubCoord = [-7.1995, 112.7303];
                hubName = 'Port of Tanjung Perak (Surabaya)';
            } else if (cpUpper.includes('EMAS') || cpUpper.includes('SEMARANG') || cpUpper.includes('IDSRG')) {
                hubCoord = [-6.9536, 110.4208];
                hubName = 'Port of Tanjung Emas (Semarang)';
            } else if (cpUpper.includes('MAKASSAR') || cpUpper.includes('IDMAK')) {
                hubCoord = [-5.1213, 119.4116];
                hubName = 'Port of Makassar';
            } else if (cpUpper.includes('BATU AMPAR') || cpUpper.includes('BATAM') || cpUpper.includes('IDBTM')) {
                hubCoord = [1.1578, 103.9961];
                hubName = 'Port of Batu Ampar (Batam)';
            } else if (cpUpper.includes('PRIOK') || cpUpper.includes('JAKARTA') || cpUpper.includes('IDTPP')) {
                hubCoord = [-6.1033, 106.8827];
                hubName = 'Port of Tanjung Priok (Jakarta)';
            }
        }

        // Destination Coordinates & Names
        let destCoord = [1.2842, 103.8010]; // default Singapore
        let destName = shipment.destination_name || 'Port of Singapore';
        let destCode = (shipment.destination_code || 'SGSIN').toUpperCase();

        if (PORT_COORDINATES[destCode]) {
            destCoord = [PORT_COORDINATES[destCode].lat, PORT_COORDINATES[destCode].lng];
            destName = PORT_COORDINATES[destCode].name;
        } else if (shipment.destination_lat && shipment.destination_lng) {
            destCoord = [shipment.destination_lat, shipment.destination_lng];
        }

        // If specific delivery address exists, format display name with destination port
        const finalDestLabel = shipment.destination_address 
            ? `${destName} (Antar: ${shipment.destination_address.substring(0, 32)}...)` 
            : destName;

        // Stage 1: Land Road Points (Customer City -> Local Port Hub)
        // Menelusuri koridor jalan lintas darat & jalan tol realistis (bukan garis lurus potong pulau/gunung)
        const landWaypoints = buildRealisticLandRoute(senderCity, senderCoord, hubName, hubCoord);

        const points = [
            { type: 'land', name: `Rumah Customer (${senderCity})`, lat: senderCoord[0], lng: senderCoord[1], speed: '40 km/h' },
            ...landWaypoints,
            { type: 'port', name: hubName, lat: hubCoord[0], lng: hubCoord[1], speed: 'Transfer Dermaga Hub' }
        ];

        // Catat index titik pelabuhan hub untuk transisi darat -> laut yang akurat
        const hubIndex = points.length - 1;

        // Stage 2: Maritime Points from hubCoord directly to destCoord
        const isInternational = shipment.is_international;
        const originIsBelawan = hubName.includes('Belawan') || hubCoord[0] > 0;
        const originIsPerak = hubName.includes('Perak') || hubCoord[1] > 111.0;
        const originIsMakassar = hubName.includes('Makassar') || hubCoord[1] > 118.0;

        if (!isInternational) {
            // Domestic route: Direct sea corridor between hub and destination
            const midSeaLat = Number(((hubCoord[0] + destCoord[0]) / 2).toFixed(4));
            const midSeaLng = Number(((hubCoord[1] + destCoord[1]) / 2).toFixed(4));
            points.push({ type: 'sea', name: 'Perairan Antar-Pulau Domestik', lat: midSeaLat, lng: midSeaLng, speed: '18 Knots' });
            points.push({ type: 'dest', name: destName, lat: destCoord[0], lng: destCoord[1], speed: 'Sandar di Dermaga' });
        } else {
            // International ASEAN Maritime Routes
            if (destCode.includes('PHMNL')) {
                // To Manila Philippines
                if (originIsBelawan) {
                    points.push({ type: 'sea', name: 'Selat Malaka Tengah (Pesisir Bagan Siapi-api)', lat: 2.80, lng: 101.20, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Selat Malaka Selatan (Perairan Kukup)', lat: 1.28, lng: 103.35, speed: '19 Knots' });
                    points.push({ type: 'sea', name: 'Selat Singapura (TSS Corridor Selatan)', lat: 1.18, lng: 103.80, speed: '17 Knots' });
                    points.push({ type: 'sea', name: 'Perairan Timur Bintan', lat: 1.25, lng: 104.55, speed: '18 Knots' });
                    points.push({ type: 'sea', name: 'Laut Natuna Utara', lat: 4.80, lng: 108.50, speed: '21 Knots' });
                } else if (originIsMakassar) {
                    points.push({ type: 'sea', name: 'Selat Makassar', lat: -1.00, lng: 118.50, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Laut Sulawesi', lat: 3.50, lng: 122.00, speed: '22 Knots' });
                } else {
                    // Jalur ALKI I laut lepas: Selat Gelasa (antara P. Bangka & P. Belitung)
                    points.push({ type: 'sea', name: 'Laut Jawa Utara Jakarta', lat: -5.20, lng: 107.20, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Selat Gelasa / Celah Karimata (Timur Bangka)', lat: -2.60, lng: 107.10, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Laut Natuna Selatan', lat: 1.20, lng: 108.00, speed: '20 Knots' });
                }
                points.push({ type: 'sea', name: 'Laut Cina Selatan (Barat Palawan)', lat: 9.50, lng: 116.50, speed: '22 Knots' });
                points.push({ type: 'dest', name: destName, lat: destCoord[0], lng: destCoord[1], speed: 'Sandar di Dermaga' });
            } else if (destCode.includes('BNMUA')) {
                // To Brunei Darussalam (Muara Port)
                if (originIsBelawan) {
                    points.push({ type: 'sea', name: 'Selat Malaka Tengah (Perairan Bagan Siapi-api)', lat: 2.80, lng: 101.20, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Selat Malaka Selatan (Perairan Kukup)', lat: 1.28, lng: 103.35, speed: '19 Knots' });
                    points.push({ type: 'sea', name: 'Selat Singapura (TSS Corridor Selatan)', lat: 1.18, lng: 103.80, speed: '17 Knots' });
                    points.push({ type: 'sea', name: 'Perairan Timur Bintan', lat: 1.25, lng: 104.55, speed: '18 Knots' });
                    points.push({ type: 'sea', name: 'Laut Natuna / Laut Cina Selatan', lat: 2.50, lng: 107.50, speed: '21 Knots' });
                } else {
                    // Jalur Selat Gelasa bebas pulau ke arah timur Bangka
                    points.push({ type: 'sea', name: 'Laut Jawa Utara Jakarta', lat: -5.20, lng: 107.20, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Selat Gelasa (Antara Bangka & Belitung)', lat: -2.50, lng: 107.15, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Laut Natuna Selatan', lat: 1.20, lng: 108.20, speed: '20 Knots' });
                }
                points.push({ type: 'sea', name: 'Pesisir Barat Laut Kalimantan (Serawak)', lat: 3.80, lng: 112.50, speed: '21 Knots' });
                points.push({ type: 'dest', name: destName, lat: destCoord[0], lng: destCoord[1], speed: 'Sandar di Dermaga' });
            } else if (destCode.includes('TLDIL')) {
                // To Timor Leste (Port of Dili [-8.5530, 125.5730])
                if (originIsBelawan) {
                    points.push({ type: 'sea', name: 'Selat Malaka Tengah (Pesisir Bagan Siapi-api)', lat: 2.80, lng: 101.20, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Selat Malaka Selatan (Perairan Kukup)', lat: 1.28, lng: 103.35, speed: '19 Knots' });
                    points.push({ type: 'sea', name: 'Selat Singapura (TSS Corridor Selatan)', lat: 1.18, lng: 103.80, speed: '17 Knots' });
                    points.push({ type: 'sea', name: 'Perairan Timur Bintan', lat: 1.25, lng: 104.55, speed: '18 Knots' });
                    points.push({ type: 'sea', name: 'Selat Karimata / Laut Jawa', lat: -2.80, lng: 108.50, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Laut Jawa Timur (Utara Madura)', lat: -6.50, lng: 114.80, speed: '20 Knots' });
                } else if (originIsMakassar) {
                    points.push({ type: 'sea', name: 'Laut Flores Barat', lat: -6.80, lng: 120.50, speed: '20 Knots' });
                } else {
                    // Dari Tanjung Priok / Tanjung Perak
                    points.push({ type: 'sea', name: 'Laut Jawa Timur (Utara Madura)', lat: -6.60, lng: 114.80, speed: '20 Knots' });
                }
                // Menghindari seluruh daratan kepulauan Flores, Lembata, Pantar, dan Alor melalui laut lepas Utara Flores & Selat Wetar
                points.push({ type: 'sea', name: 'Laut Flores (Utara Sumbawa)', lat: -7.30, lng: 118.80, speed: '21 Knots' });
                points.push({ type: 'sea', name: 'Laut Flores Dalam (Utara Flores)', lat: -7.50, lng: 122.00, speed: '21 Knots' });
                points.push({ type: 'sea', name: 'Laut Banda Selatan (Utara Kepulauan Alor)', lat: -7.70, lng: 124.60, speed: '21 Knots' });
                points.push({ type: 'sea', name: 'Selat Wetar (Timur Alor / Barat Pulau Wetar)', lat: -8.05, lng: 125.40, speed: '20 Knots' });
                points.push({ type: 'sea', name: 'Pendekatan Pesisir Port of Dili', lat: -8.45, lng: 125.55, speed: '16 Knots' });
                points.push({ type: 'dest', name: destName, lat: destCoord[0], lng: destCoord[1], speed: 'Sandar di Dermaga' });
            } else if (destCode.includes('THLCH') || destCode.includes('KHPNH') || destCode.includes('LAVTE')) {
                // To Thailand, Cambodia, Laos
                if (originIsBelawan) {
                    points.push({ type: 'sea', name: 'Selat Malaka Tengah (Perairan Bagan Siapi-api)', lat: 2.80, lng: 101.20, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Selat Malaka Selatan (Perairan Kukup)', lat: 1.28, lng: 103.35, speed: '19 Knots' });
                    points.push({ type: 'sea', name: 'Selat Singapura (TSS Corridor Selatan)', lat: 1.18, lng: 103.80, speed: '17 Knots' });
                    points.push({ type: 'sea', name: 'Perairan Timur Bintan', lat: 1.30, lng: 104.55, speed: '18 Knots' });
                    points.push({ type: 'sea', name: 'Laut Cina Selatan Barat (Pesisir Timur Malaysia)', lat: 4.50, lng: 104.80, speed: '21 Knots' });
                } else {
                    // Jalur pelayaran laut lepas ALKI I / Selat Gelasa (timur Bangka) menuju timur Bintan
                    points.push({ type: 'sea', name: 'Laut Jawa Utara Jakarta', lat: -5.20, lng: 107.10, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Selat Gelasa (Antara Bangka & Belitung)', lat: -2.50, lng: 107.15, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Selat Singapura Timur', lat: 1.25, lng: 104.55, speed: '18 Knots' });
                    points.push({ type: 'sea', name: 'Laut Cina Selatan Barat', lat: 4.50, lng: 104.80, speed: '21 Knots' });
                }
                points.push({ type: 'sea', name: 'Teluk Thailand', lat: 8.50, lng: 102.00, speed: '22 Knots' });
                points.push({ type: 'dest', name: destName, lat: destCoord[0], lng: destCoord[1], speed: 'Sandar di Dermaga' });
            } else if (destCode.includes('VNSGN')) {
                // To Vietnam (Cat Lai / Saigon)
                if (originIsBelawan) {
                    points.push({ type: 'sea', name: 'Selat Malaka Tengah', lat: 2.80, lng: 101.20, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Selat Malaka Selatan (Perairan Kukup)', lat: 1.28, lng: 103.35, speed: '19 Knots' });
                    points.push({ type: 'sea', name: 'Selat Singapura (TSS Corridor Selatan)', lat: 1.18, lng: 103.80, speed: '17 Knots' });
                    points.push({ type: 'sea', name: 'Perairan Timur Bintan', lat: 1.30, lng: 104.55, speed: '18 Knots' });
                } else {
                    // Menelusuri jalur laut bebas di Selat Gelasa ke arah timur laut
                    points.push({ type: 'sea', name: 'Laut Jawa Utara Jakarta', lat: -5.20, lng: 107.10, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Selat Gelasa (Antara Bangka & Belitung)', lat: -2.50, lng: 107.15, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Laut Natuna Selatan', lat: 1.50, lng: 107.20, speed: '20 Knots' });
                }
                points.push({ type: 'sea', name: 'Laut Cina Selatan / Delta Mekong', lat: 7.50, lng: 107.00, speed: '21 Knots' });
                points.push({ type: 'dest', name: destName, lat: destCoord[0], lng: destCoord[1], speed: 'Sandar di Dermaga' });
            } else if (destCode.includes('MMRGN')) {
                // To Myanmar (Yangon)
                if (originIsBelawan) {
                    points.push({ type: 'sea', name: 'Perairan Selat Malaka Utara', lat: 4.80, lng: 98.50, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Laut Andaman (Pintu Selat Malaka)', lat: 6.20, lng: 97.00, speed: '20 Knots' });
                } else {
                    // Masuk dari Selat Sunda atau Selat Bangka Barat ke Selat Malaka
                    points.push({ type: 'sea', name: 'Selat Bangka Barat (Perairan Tanjung Kalian)', lat: -2.05, lng: 105.15, speed: '18 Knots' });
                    points.push({ type: 'sea', name: 'Selat Berhala / Selat Riau Barat', lat: -0.70, lng: 104.40, speed: '19 Knots' });
                    points.push({ type: 'sea', name: 'Selat Malaka Tengah', lat: 2.80, lng: 101.20, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Selat Malaka Utara', lat: 4.80, lng: 98.50, speed: '20 Knots' });
                }
                points.push({ type: 'sea', name: 'Laut Andaman (Pesisir Myanmar)', lat: 11.50, lng: 97.20, speed: '21 Knots' });
                points.push({ type: 'dest', name: destName, lat: destCoord[0], lng: destCoord[1], speed: 'Sandar di Dermaga' });
            } else if (destCode.includes('MYPKG')) {
                // To Malaysia (Port Klang) - Direct across Malacca Strait water
                if (originIsBelawan) {
                    points.push({ type: 'sea', name: 'Selat Malaka (Koridor Belawan - Port Klang)', lat: 3.40, lng: 100.10, speed: '20 Knots' });
                } else {
                    // Menelusuri koridor laut air Selat Bangka Barat (antara pesisir Sumatera dan Bangka Barat, di perairan 105.15 E)
                    points.push({ type: 'sea', name: 'Selat Bangka Barat (Perairan Tanjung Kalian)', lat: -2.05, lng: 105.15, speed: '18 Knots' });
                    points.push({ type: 'sea', name: 'Selat Berhala (Pesisir Jambi/Kepri)', lat: -0.80, lng: 104.40, speed: '19 Knots' });
                    points.push({ type: 'sea', name: 'Selat Malaka Selatan', lat: 1.80, lng: 102.50, speed: '20 Knots' });
                }
                points.push({ type: 'dest', name: destName, lat: destCoord[0], lng: destCoord[1], speed: 'Sandar di Dermaga' });
            } else {
                // Default Singapore (SGSIN) - Masuk dermaga Pasir Panjang dari celah air selatan
                if (originIsBelawan) {
                    points.push({ type: 'sea', name: 'Selat Malaka Tengah (Pesisir Bagan Siapi-api)', lat: 2.80, lng: 101.20, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Selat Malaka Selatan (Perairan Kukup)', lat: 1.28, lng: 103.35, speed: '19 Knots' });
                    points.push({ type: 'sea', name: 'Selat Singapura (TSS Celah Laut Selatan)', lat: 1.20, lng: 103.75, speed: '16 Knots' });
                } else {
                    // Jalur pelayaran laut nyata Jakarta -> Singapore:
                    // Keluar Teluk Jakarta -> Masuk Selat Bangka Barat di perairan antara Sumatera & Bangka (105.15E) -> Selat Berhala -> Selat Durian / Selat Riau -> Selat Singapura
                    points.push({ type: 'sea', name: 'Laut Jawa Barat', lat: -5.10, lng: 106.60, speed: '20 Knots' });
                    points.push({ type: 'sea', name: 'Selat Bangka Barat (Air Laut Tanjung Kalian)', lat: -2.05, lng: 105.15, speed: '18 Knots' });
                    points.push({ type: 'sea', name: 'Selat Berhala / Perairan Lingga', lat: -0.50, lng: 104.30, speed: '19 Knots' });
                    points.push({ type: 'sea', name: 'Selat Riau / Selat Singapura Selatan', lat: 1.15, lng: 103.95, speed: '17 Knots' });
                }
                points.push({ type: 'dest', name: destName, lat: destCoord[0], lng: destCoord[1], speed: 'Sandar di Dermaga' });
            }
        }

        return points;
    }

    /**
     * Cari Pelabuhan Transit Perlindungan Darurat Terdekat saat Kapal Terjebak Badai di Laut
     */
    function findNearestEmergencyPort(currentLat, currentLng) {
        const emergencyPorts = [
            { name: 'Pelabuhan Transit Darurat Pulau Batam (Batu Ampar)', city: 'Batam', lat: 1.1578, lng: 103.9961 },
            { name: 'Pelabuhan Perlindungan Tanjung Pinang (Kepri)', city: 'Tanjung Pinang', lat: 0.9167, lng: 104.4500 },
            { name: 'Pelabuhan Transit Darurat Belawan (Sumut)', city: 'Medan', lat: 3.7842, lng: 98.6833 },
            { name: 'Pelabuhan Perlindungan Dumai (Riau)', city: 'Dumai', lat: 1.6667, lng: 101.4500 },
            { name: 'Pelabuhan Perlindungan Pangkal Balam (Bangka)', city: 'Bangka', lat: -2.1100, lng: 106.1300 },
            { name: 'Pelabuhan Transit Darurat Tanjung Priok (Jakarta)', city: 'Jakarta', lat: -6.1033, lng: 106.8827 },
            { name: 'Pelabuhan Perlindungan Tanjung Emas (Semarang)', city: 'Semarang', lat: -6.9536, lng: 110.4208 },
            { name: 'Pelabuhan Transit Darurat Tanjung Perak (Surabaya)', city: 'Surabaya', lat: -7.1995, lng: 112.7303 },
            { name: 'Pelabuhan Perlindungan Celukan Bawang (Bali Utara)', city: 'Bali', lat: -8.1900, lng: 114.8500 },
            { name: 'Pelabuhan Perlindungan Lembar (Lombok)', city: 'Lombok', lat: -8.7200, lng: 116.0700 },
            { name: 'Pelabuhan Perlindungan Bima (Sumbawa)', city: 'Bima', lat: -8.4500, lng: 118.7200 },
            { name: 'Pelabuhan Perlindungan Labuan Bajo (Flores Barat)', city: 'Labuan Bajo', lat: -8.4964, lng: 119.8877 },
            { name: 'Pelabuhan Perlindungan Maumere / L. Say (Flores)', city: 'Maumere', lat: -8.6100, lng: 122.2100 },
            { name: 'Pelabuhan Perlindungan Kalabahi (Alor)', city: 'Kalabahi', lat: -8.2100, lng: 124.5100 },
            { name: 'Pelabuhan Perlindungan Soe / Kupang (Tenau)', city: 'Kupang', lat: -10.1800, lng: 123.5300 },
            { name: 'Pelabuhan Transit Darurat Makassar (Soekarno Hatta)', city: 'Makassar', lat: -5.1213, lng: 119.4116 }
        ];

        let closest = emergencyPorts[0];
        let minDist = Infinity;

        emergencyPorts.forEach(port => {
            const dLat = port.lat - currentLat;
            const dLng = port.lng - currentLng;
            const distSq = dLat * dLat + dLng * dLng;
            if (distSq < minDist) {
                minDist = distSq;
                closest = port;
            }
        });

        return closest;
    }

    /**
     * Set Currently Tracked Shipment & Redraw Map / HUD
     */
    function switchTrackedShipment(shipmentNumber) {
        let selected = clientShipmentsData.find(s => s.shipment_number === shipmentNumber);
        if (!selected && clientShipmentsData.length > 0) {
            selected = clientShipmentsData[0];
        }
        if (!selected) return;

        journeyState.activeShipment = selected;
        journeyState.hasWeatherObstacle = selected.has_weather_delay || false;
        journeyState.routePoints = buildDynamicRoutePoints(selected);
        journeyState.hubIndex = journeyState.routePoints.findIndex(p => p.type === 'port');
        if (journeyState.hubIndex === -1) journeyState.hubIndex = 2;

        // Update Header Displays
        const resiEl = document.getElementById('headerResiDisplay');
        const routeEl = document.getElementById('headerRouteDisplay');
        const modeBadge = document.getElementById('badgeShipmentMode');
        const selectorEl = document.getElementById('simulatorShipmentSelector');

        const destFullLabel = selected.destination_address 
            ? `${selected.destination_city} (${selected.destination_country}) - ${selected.destination_address}`
            : `${selected.destination_city} (${selected.destination_country})`;

        if (resiEl) resiEl.innerText = selected.shipment_number;
        if (routeEl) routeEl.innerText = `Rute: ${selected.sender_city} → ${selected.closest_port_name} → ${destFullLabel}`;
        if (modeBadge) modeBadge.innerText = selected.is_international ? 'ASEAN Kargo' : 'Domestik';
        if (selectorEl) selectorEl.value = selected.shipment_number;

        // Update Info Strip
        const stripStage1 = document.getElementById('stripStage1Display');
        const stripStage2 = document.getElementById('stripStage2Display');
        const stripDist = document.getElementById('stripDistanceDisplay');
        if (stripStage1) stripStage1.innerText = `${selected.sender_city} → ${selected.closest_port_name}`;
        if (stripStage2) stripStage2.innerText = `${selected.closest_port_name} → ${selected.destination_name} [${selected.destination_country}]`;
        if (stripDist) stripDist.innerText = `${selected.distance_km.toFixed(1)} KM`;

        // Update Zoom View texts
        const carOrig = document.getElementById('carDetailOriginText');
        const carHub = document.getElementById('carDetailHubText');
        const carCity = document.getElementById('carViewCityText');
        const carHubV = document.getElementById('carViewHubText');
        if (carOrig) carOrig.innerText = selected.sender_city;
        if (carHub) carHub.innerText = selected.closest_port_name;
        if (carCity) carCity.innerText = selected.sender_city;
        if (carHubV) carHubV.innerText = selected.closest_port_name;

        const shipVessel = document.getElementById('shipVesselNameText');
        const shipVoyage = document.getElementById('shipVoyageCodeText');
        const shipOrig = document.getElementById('shipOriginText');
        const shipDest = document.getElementById('shipDestText');
        const shipHullVessel = document.getElementById('shipHullVesselName');
        const shipHullVoyage = document.getElementById('shipHullVoyageName');
        const shipDestBadge = document.getElementById('shipDestBadgeDetail');
        const shipOrigBadge = document.getElementById('shipOriginBadgeDetail');

        if (shipVessel) shipVessel.innerText = selected.vessel_name;
        if (shipVoyage) shipVoyage.innerText = selected.voyage_code;
        if (shipOrig) shipOrig.innerText = selected.closest_port_name;
        if (shipDest) shipDest.innerText = `${selected.destination_name} (${selected.destination_country})`;
        if (shipHullVessel) shipHullVessel.innerText = selected.vessel_name.toUpperCase();
        if (shipHullVoyage) shipHullVoyage.innerText = `VOYAGE: ${selected.voyage_code} • ASEAN CORRIDOR`;
        if (shipDestBadge) shipDestBadge.innerHTML = `🏰 ${selected.destination_name}`;
        if (shipOrigBadge) shipOrigBadge.innerHTML = `⚓ ${selected.closest_port_name}`;

        const hudCountry = document.getElementById('hudCountryTag');
        if (hudCountry) hudCountry.innerText = selected.destination_country;

        // Apply Weather UI State
        applyWeatherStateUI();

        // Redraw Route on Leaflet Map
        renderMapRoute();

        // Reset & Re-render step
        journeyState.progress = 0;
        updateSimulationStep();
    }

    function onSwitchShipmentDropdown(shipmentNumber) {
        switchTrackedShipment(shipmentNumber);
    }

    /**
     * Switch view tabs: global map, car zoom, ship zoom
     */
    function switchJourneyMode(mode) {
        journeyState.mode = mode;
        const globalPanel = document.getElementById('panelGlobalView');
        const carPanel = document.getElementById('panelCarView');
        const shipPanel = document.getElementById('panelShipView');

        const tabGlobal = document.getElementById('tabGlobalBtn');
        const tabCar = document.getElementById('tabCarBtn');
        const tabShip = document.getElementById('tabShipBtn');

        globalPanel.classList.add('hidden');
        carPanel.classList.add('hidden');
        shipPanel.classList.add('hidden');

        const inactiveClass = "px-3 py-1.5 rounded-md text-slate-300 hover:text-white transition-all flex items-center gap-1.5";
        tabGlobal.className = inactiveClass;
        tabCar.className = inactiveClass;
        tabShip.className = inactiveClass;

        if (mode === 'global') {
            globalPanel.classList.remove('hidden');
            tabGlobal.className = "px-3 py-1.5 rounded-md bg-gradient-to-r from-cyan-600 to-blue-600 text-white font-bold shadow-sm transition-all flex items-center gap-1.5";
            if (journeyState.map) {
                setTimeout(() => { journeyState.map.invalidateSize(); }, 200);
            }
        } else if (mode === 'car') {
            carPanel.classList.remove('hidden');
            tabCar.className = "px-3 py-1.5 rounded-md bg-cyan-600 text-white font-bold shadow-sm transition-all flex items-center gap-1.5";
        } else if (mode === 'ship') {
            shipPanel.classList.remove('hidden');
            tabShip.className = "px-3 py-1.5 rounded-md bg-indigo-600 text-white font-bold shadow-sm transition-all flex items-center gap-1.5";
        }
    }

    /**
     * Initialize Leaflet Map
     */
    function initGlobalLeafletMap() {
        const mapEl = document.getElementById('leafletGlobalMap');
        if (!mapEl || journeyState.map) return;

        // Center on Southeast Asia (Lat: 4.0, Lng: 108.0, Zoom: 5)
        journeyState.map = L.map('leafletGlobalMap', {
            zoomControl: true,
            attributionControl: false
        }).setView([4.0, 108.0], 5);

        // Tile layers
        journeyState.layers = {
            osm: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 18
            }),
            satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 18
            }),
            ocean: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Ocean/World_Ocean_Base/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 13
            })
        };

        journeyState.layers.osm.addTo(journeyState.map);

        // Initial render of route
        renderMapRoute();
    }

    /**
     * Clear and Re-draw Map Route & Pins
     */
    function renderMapRoute() {
        if (!journeyState.map || !journeyState.routePoints || journeyState.routePoints.length === 0) return;

        // Remove old route polylines
        journeyState.routeLayers.forEach(l => journeyState.map.removeLayer(l));
        journeyState.routeLayers = [];

        // Remove old pins
        if (journeyState.markers.originPin) journeyState.map.removeLayer(journeyState.markers.originPin);
        if (journeyState.markers.hubPin) journeyState.map.removeLayer(journeyState.markers.hubPin);
        if (journeyState.markers.destPin) journeyState.map.removeLayer(journeyState.markers.destPin);
        if (journeyState.markers.van) journeyState.map.removeLayer(journeyState.markers.van);
        if (journeyState.markers.ship) journeyState.map.removeLayer(journeyState.markers.ship);
        if (journeyState.markers.stormMarker) journeyState.map.removeLayer(journeyState.markers.stormMarker);
        if (journeyState.markers.shelterPin) journeyState.map.removeLayer(journeyState.markers.shelterPin);
        journeyState.markers.checkpointPins.forEach(p => journeyState.map.removeLayer(p));
        journeyState.markers.checkpointPins = [];

        const points = journeyState.routePoints;
        const hubIdx = journeyState.hubIndex || 2;
        const landPoints = points.slice(0, hubIdx + 1).map(p => [p.lat, p.lng]);
        const seaPoints = points.slice(hubIdx).map(p => [p.lat, p.lng]);

        // Draw Land Polyline (Mengikuti koridor jalan raya / jalan tol)
        const lLine = L.polyline(landPoints, {
            color: '#0284c7',
            weight: 6,
            opacity: 0.9,
            dashArray: '4, 6'
        }).addTo(journeyState.map);
        journeyState.routeLayers.push(lLine);

        // Draw Sea Polyline (Maritime Corridor)
        const sLineGlow = L.polyline(seaPoints, {
            color: '#312e81',
            weight: 7,
            opacity: 0.4
        }).addTo(journeyState.map);
        journeyState.routeLayers.push(sLineGlow);

        const sLineDash = L.polyline(seaPoints, {
            color: '#4f46e5',
            weight: 4,
            opacity: 0.95,
            dashArray: '8, 8'
        }).addTo(journeyState.map);
        journeyState.routeLayers.push(sLineDash);

        // Origin Marker (Customer City)
        const homeIcon = L.divIcon({
            html: '<div class="w-8 h-8 rounded-full bg-rose-600 text-white flex items-center justify-center shadow-xl border-2 border-white text-xs animate-pulse"><i class="fa-solid fa-house-chimney"></i></div>',
            className: '',
            iconSize: [32, 32],
            iconAnchor: [16, 16]
        });
        journeyState.markers.originPin = L.marker([points[0].lat, points[0].lng], { icon: homeIcon })
            .addTo(journeyState.map)
            .bindPopup(`<strong>📍 Alamat Customer</strong><br>${points[0].name}`);

        // Hub Port Marker
        const hubPoint = points[hubIdx];
        const hubIcon = L.divIcon({
            html: '<div class="w-8 h-8 rounded-full bg-cyan-600 text-white flex items-center justify-center shadow-xl border-2 border-white text-xs"><i class="fa-solid fa-anchor"></i></div>',
            className: '',
            iconSize: [32, 32],
            iconAnchor: [16, 16]
        });
        journeyState.markers.hubPin = L.marker([hubPoint.lat, hubPoint.lng], { icon: hubIcon })
            .addTo(journeyState.map)
            .bindPopup(`<strong>⚓ Pelabuhan Transit</strong><br>${hubPoint.name}`);

        // Intermediate Sea Checkpoints
        for (let i = hubIdx + 1; i < points.length - 1; i++) {
            const cp = points[i];
            const cpIcon = L.divIcon({
                html: `<div class="px-2 py-0.5 rounded-full bg-indigo-700/90 text-white font-extrabold text-[9px] shadow border border-white whitespace-nowrap flex items-center gap-1"><i class="fa-solid fa-compass"></i> ${cp.name}</div>`,
                className: '',
                iconSize: [85, 20],
                iconAnchor: [42, 10]
            });
            const cpMarker = L.marker([cp.lat, cp.lng], { icon: cpIcon }).addTo(journeyState.map);
            journeyState.markers.checkpointPins.push(cpMarker);
        }

        // Destination Port Marker
        const destPoint = points[points.length - 1];
        const destIcon = L.divIcon({
            html: '<div class="w-9 h-9 rounded-full bg-emerald-600 text-white flex items-center justify-center shadow-xl border-2 border-white text-sm"><i class="fa-solid fa-flag-checkered"></i></div>',
            className: '',
            iconSize: [36, 36],
            iconAnchor: [18, 18]
        });
        journeyState.markers.destPin = L.marker([destPoint.lat, destPoint.lng], { icon: destIcon })
            .addTo(journeyState.map)
            .bindPopup(`<strong>🏰 Pelabuhan Tujuan</strong><br>${destPoint.name}`);

        // Moving Van Marker
        const movingVanIcon = L.divIcon({
            html: '<div id="mapMovingVan" class="relative"><div class="w-10 h-10 rounded-full bg-cyan-600 text-white flex items-center justify-center shadow-2xl border-2 border-white text-base shadow-cyan-500/80"><i class="fa-solid fa-truck-fast"></i></div><span class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-amber-400 rounded-full animate-ping"></span></div>',
            className: '',
            iconSize: [40, 40],
            iconAnchor: [20, 20]
        });
        journeyState.markers.van = L.marker([points[0].lat, points[0].lng], { icon: movingVanIcon }).addTo(journeyState.map);

        // Moving Ship Marker
        const movingShipIcon = L.divIcon({
            html: '<div id="mapMovingShip" class="relative hidden"><div id="shipIconRotator" class="w-11 h-11 rounded-full bg-gradient-to-r from-indigo-950 to-blue-900 text-amber-300 flex items-center justify-center shadow-2xl border-2 border-amber-400 text-lg shadow-indigo-600/80 transition-transform duration-300"><i class="fa-solid fa-ship"></i></div><span class="absolute -inset-1 rounded-full border-2 border-amber-400/60 animate-ping"></span></div>',
            className: '',
            iconSize: [44, 44],
            iconAnchor: [22, 22]
        });
        journeyState.markers.ship = L.marker([hubPoint.lat, hubPoint.lng], { icon: movingShipIcon }).addTo(journeyState.map);

        // Storm / Weather Obstacle Marker if active
        if (journeyState.hasWeatherObstacle && points.length > 3) {
            const stormIdx = Math.floor(points.length / 2);
            const stormPt = points[stormIdx];
            const stormIcon = L.divIcon({
                html: '<div class="relative flex items-center justify-center"><div class="w-12 h-12 rounded-full bg-rose-600/30 border-2 border-rose-500 animate-ping absolute"></div><div class="w-9 h-9 rounded-full bg-rose-700 text-amber-300 flex items-center justify-center shadow-2xl border-2 border-white text-base shadow-rose-600/80"><i class="fa-solid fa-cloud-bolt"></i></div><span class="absolute -top-6 px-2 py-0.5 bg-rose-900 text-white rounded text-[9px] font-black whitespace-nowrap shadow border border-rose-400">⚠️ Cuaca Buruk</span></div>',
                className: '',
                iconSize: [40, 40],
                iconAnchor: [20, 20]
            });
            journeyState.markers.stormMarker = L.marker([stormPt.lat, stormPt.lng], { icon: stormIcon })
                .addTo(journeyState.map)
                .bindPopup(`<strong>⛈️ Peringatan Kendala Cuaca</strong><br>Badai Tropis & Gelombang 4-6M di sekitar ${stormPt.name}. Armada mobil berhenti di tempat aman dan kapal dialihkan transit ke pelabuhan perlindungan terdekat.`);

            // Add Shelter Port Marker if active
            if (journeyState.weatherSafePort) {
                const sp = journeyState.weatherSafePort;
                const shelterIcon = L.divIcon({
                    html: `<div class="px-2.5 py-1 rounded-lg bg-amber-500 text-slate-900 font-black text-[10px] shadow-2xl border-2 border-white flex items-center gap-1.5 animate-bounce"><i class="fa-solid fa-anchor-circle-exclamation"></i> Transit Darurat: ${sp.name}</div>`,
                    className: '',
                    iconSize: [140, 24],
                    iconAnchor: [70, 12]
                });
                journeyState.markers.shelterPin = L.marker([sp.lat, sp.lng], { icon: shelterIcon })
                    .addTo(journeyState.map)
                    .bindPopup(`<strong>⚓ Pelabuhan Transit Darurat Cuaca</strong><br>${sp.name}<br>Kapal berlindung di sini sampai badai reda.`);
            }
        }

        // Fit map bounds to encompass route comfortably
        const allCoords = points.map(p => [p.lat, p.lng]);
        const bounds = L.latLngBounds(allCoords);
        journeyState.map.fitBounds(bounds, { padding: [50, 50], maxZoom: 8 });
    }

    /**
     * Map Layer Switcher (Navigation, Satellite, Ocean)
     */
    function switchMapLayer(layerKey) {
        if (!journeyState.map || !journeyState.layers) return;

        Object.values(journeyState.layers).forEach(layer => {
            if (journeyState.map.hasLayer(layer)) {
                journeyState.map.removeLayer(layer);
            }
        });

        if (journeyState.layers[layerKey]) {
            journeyState.layers[layerKey].addTo(journeyState.map);
        }

        const bOsm = document.getElementById('btnLayerOsm');
        const bSat = document.getElementById('btnLayerSat');
        const bOcean = document.getElementById('btnLayerOcean');

        const activeClass = "px-2 py-1 rounded bg-cyan-600 text-white font-bold transition-all shadow-sm";
        const inactiveClass = "px-2 py-1 rounded text-slate-300 hover:text-white transition-all";

        if (bOsm) bOsm.className = layerKey === 'osm' ? activeClass : inactiveClass;
        if (bSat) bSat.className = layerKey === 'satellite' ? activeClass : inactiveClass;
        if (bOcean) bOcean.className = layerKey === 'ocean' ? activeClass : inactiveClass;
    }

    /**
     * Toggle Real-time Weather Obstacle Simulator
     */
    function toggleWeatherHazard() {
        journeyState.hasWeatherObstacle = !journeyState.hasWeatherObstacle;
        applyWeatherStateUI();
        renderMapRoute();
        updateSimulationStep();
    }

    /**
     * Apply Weather Visual States across Map, HUD, and Zoom Views
     */
    function applyWeatherStateUI() {
        const isBad = journeyState.hasWeatherObstacle;

        // Toggle button styling
        const btnToggle = document.getElementById('btnToggleWeather');
        const btnText = document.getElementById('btnToggleWeatherText');
        if (btnToggle && btnText) {
            if (isBad) {
                btnToggle.className = "px-3.5 py-2 rounded-lg text-xs font-bold border transition-all flex items-center gap-1.5 shadow-sm bg-rose-600 hover:bg-rose-500 text-white border-rose-700 animate-pulse";
                btnText.innerText = "Matikan Simulasi Cuaca Buruk (Kembali Normal)";
            } else {
                btnToggle.className = "px-3.5 py-2 rounded-lg text-xs font-bold border transition-all flex items-center gap-1.5 shadow-sm bg-slate-200 hover:bg-slate-300 text-slate-800 border-slate-300";
                btnText.innerText = "⛈️ Simulasi Cuaca Buruk (Badai/Gelombang)";
            }
        }

        // Header Alert Badge
        const alertBadge = document.getElementById('badgeWeatherAlert');
        if (alertBadge) {
            if (isBad) alertBadge.classList.remove('hidden');
            else alertBadge.classList.add('hidden');
        }

        // Strip Status Badge
        const wBadge = document.getElementById('weatherStatusBadge');
        const wIcon = document.getElementById('weatherIconDisplay');
        const wText = document.getElementById('weatherTextDisplay');
        if (wBadge && wIcon && wText) {
            if (isBad) {
                wBadge.className = "px-2 py-0.5 rounded bg-rose-100 border border-rose-300 text-rose-800 flex items-center gap-1 shadow-sm font-bold animate-pulse";
                wIcon.className = "fa-solid fa-cloud-bolt text-rose-600";
                wText.innerText = "Cuaca: Badai Tropis / Gelombang Tinggi";
            } else {
                wBadge.className = "px-2 py-0.5 rounded bg-emerald-100 border border-emerald-300 text-emerald-800 flex items-center gap-1 shadow-sm font-bold";
                wIcon.className = "fa-solid fa-sun text-amber-500";
                wText.innerText = "Cuaca: Cerah / Tenang";
            }
        }

        // Map HUD Warning Box
        const hudWarn = document.getElementById('hudWeatherWarningBox');
        if (hudWarn) {
            if (isBad) hudWarn.classList.remove('hidden');
            else hudWarn.classList.add('hidden');
        }

        // Map Legend Storm Icon
        const legendStorm = document.getElementById('legendStormIcon');
        if (legendStorm) {
            if (isBad) legendStorm.classList.remove('hidden');
            else legendStorm.classList.add('hidden');
        }

        // Car Zoom Canvas Overlays
        const carRain = document.getElementById('carRainOverlay');
        const carCanvas = document.getElementById('carCanvasBox');
        if (carRain && carCanvas) {
            if (isBad) {
                carRain.classList.remove('hidden');
                carCanvas.classList.remove('from-sky-400', 'via-sky-200');
                carCanvas.classList.add('from-slate-700', 'via-slate-800');
            } else {
                carRain.classList.add('hidden');
                carCanvas.classList.remove('from-slate-700', 'via-slate-800');
                carCanvas.classList.add('from-sky-400', 'via-sky-200');
            }
        }

        // Ship Zoom Canvas Overlays
        const shipStorm = document.getElementById('shipStormOverlay');
        const shipSky = document.getElementById('shipNormalSky');
        const shipBirds = document.getElementById('shipNormalBirds');
        const shipCanvas = document.getElementById('shipCanvasBox');

        if (shipStorm && shipCanvas) {
            if (isBad) {
                shipStorm.classList.remove('hidden');
                if (shipSky) shipSky.classList.add('hidden');
                if (shipBirds) shipBirds.classList.add('hidden');
                shipCanvas.classList.remove('from-sky-400', 'via-sky-300');
                shipCanvas.classList.add('from-slate-900', 'via-slate-950');

                // Start intermittent lightning flashes
                if (!journeyState.lightningInterval) {
                    journeyState.lightningInterval = setInterval(() => {
                        const flashEl = document.getElementById('lightningFlash');
                        if (flashEl && journeyState.hasWeatherObstacle) {
                            flashEl.style.opacity = '0.9';
                            setTimeout(() => { flashEl.style.opacity = '0'; }, 80);
                            setTimeout(() => { flashEl.style.opacity = '0.7'; }, 160);
                            setTimeout(() => { flashEl.style.opacity = '0'; }, 240);
                        }
                    }, 4000);
                }
            } else {
                shipStorm.classList.add('hidden');
                if (shipSky) shipSky.classList.remove('hidden');
                if (shipBirds) shipBirds.classList.remove('hidden');
                shipCanvas.classList.remove('from-slate-900', 'via-slate-950');
                shipCanvas.classList.add('from-sky-400', 'via-sky-300');
                if (journeyState.lightningInterval) {
                    clearInterval(journeyState.lightningInterval);
                    journeyState.lightningInterval = null;
                }
            }
        }
    }

    /**
     * Animation Tick Calculation & Visual Interpolation
     */
    function updateSimulationStep() {
        const totalPoints = journeyState.routePoints.length;
        if (totalPoints < 2) return;

        const currentIdxFloat = (journeyState.progress / 100) * (totalPoints - 1);
        const idx = Math.min(Math.floor(currentIdxFloat), totalPoints - 2);
        const ratio = currentIdxFloat - idx;

        const p1 = journeyState.routePoints[idx];
        const p2 = journeyState.routePoints[idx + 1];

        // Interpolated Lat / Lng
        let curLat = p1.lat + (p2.lat - p1.lat) * ratio;
        let curLng = p1.lng + (p2.lng - p1.lng) * ratio;

        // Check lifecycle gating:
        // 1. Has Operator dispatched the pickup courier car?
        // Allowed to drive pickup only if pickup_status is COURIER_DISPATCHED or already past it!
        const pickupStatus = journeyState.activeShipment ? (journeyState.activeShipment.pickup_status || '') : '';
        const isCourierDispatched = ['COURIER_DISPATCHED', 'ARRIVED_AT_HUB', 'WAITING_PHASE2_PAYMENT', 'PAID_PHASE2_WAITING_VESSEL', 'INTERNATIONAL_IN_TRANSIT', 'COMPLETED'].includes(pickupStatus);
        const isCarWaitingDispatch = !isCourierDispatched;

        // 2. Check if Phase 2 (Ocean Leg) is allowed to sail
        // If international shipment and phase 2 is not paid yet, ship STAYS at origin hub port!
        const isIntl = journeyState.activeShipment ? journeyState.activeShipment.is_international : true;
        const isPhase2Paid = journeyState.activeShipment ? Boolean(journeyState.activeShipment.phase2_paid) : false;
        const isStayingAtPort = isIntl && !isPhase2Paid;

        // Hub index defines exactly when land phase transitions to sea phase
        const hubIdx = journeyState.hubIndex || 2;
        const hubArriveProgress = (hubIdx / (totalPoints - 1)) * 100;
        const isLandPhase = idx < hubIdx;

        // Bad Weather Emergency Logic:
        // Mobil: Berhenti di bahu jalan / Rest Area aman karena visibilitas ekstrem / badai lebat
        // Kapal: Jika cuaca buruk, kapal memutar haluan berlindung dan transit di pelabuhan terdekat
        const isBadWeather = journeyState.hasWeatherObstacle;
        let emergencyShelterPort = null;

        if (isBadWeather && !isLandPhase) {
            emergencyShelterPort = findNearestEmergencyPort(curLat, curLng);
            journeyState.weatherSafePort = emergencyShelterPort;
            // Arahkan posisi kapal berlindung ke pelabuhan transit darurat
            curLat = emergencyShelterPort.lat;
            curLng = emergencyShelterPort.lng;
        } else {
            journeyState.weatherSafePort = null;
        }

        // Effective speed adjusted by courier status, bad weather or waiting payment
        let effectiveSpeed = p1.speed;
        if (isCarWaitingDispatch) {
            effectiveSpeed = '0 km/h (Menunggu Operator Memberangkatkan Mobil Kurir)';
        } else if (isStayingAtPort && !isLandPhase) {
            effectiveSpeed = '0 Knots (Bersandar di Dermaga Hub - Menunggu Bayar Fase 2)';
        } else if (isBadWeather) {
            if (isLandPhase) {
                effectiveSpeed = '0 km/h (Armada Mobil Berhenti di Rest Area Aman - Badai Ekstrem)';
            } else {
                effectiveSpeed = `0 Knots (Kapal Berlindung & Transit di ${emergencyShelterPort.name})`;
            }
        }

        // Update displays
        document.getElementById('activeProgressDisplay').innerText = Math.round(journeyState.progress) + '% Selesai';
        document.getElementById('activeCoordsDisplay').innerText = `Lat: ${curLat.toFixed(2)} • Lng: ${curLng.toFixed(2)}`;
        document.getElementById('activeSpeedDisplay').innerText = `Speed: ${effectiveSpeed}`;

        // HUD update
        const hudTitle = document.getElementById('hudCurrentSegmentTitle');
        const hudDesc = document.getElementById('hudCurrentSegmentDesc');
        const hudProgress = document.getElementById('hudProgressBar');
        const hudPhase2Box = document.getElementById('hudPhase2WaitingBox');
        const hudWeatherBox = document.getElementById('hudWeatherWarningBox');

        if (hudProgress) hudProgress.style.width = journeyState.progress + '%';

        if (isBadWeather) {
            if (isLandPhase) {
                if (hudTitle) hudTitle.innerText = "⛔ KENDALA CUACA BURUK: Mobil Kurir Berhenti Sementara";
                if (hudDesc) hudDesc.innerText = `Armada mobil menepi di Rest Area / kantung parkir logistik terdekat (${p1.name}). Perjalanan otomatis dilanjutkan saat cuaca membaik.`;
            } else {
                if (hudTitle) hudTitle.innerText = "⚓ KENDALA CUACA BURUK: Kapal Transit ke Pelabuhan Darurat";
                if (hudDesc) hudDesc.innerText = `Gelombang badai ekstrem di rute utama. Kapal memutar haluan & berlindung di ${emergencyShelterPort.name}. Pelayaran otomatis dilanjutkan ke tujuan saat badai reda.`;
            }
            if (hudWeatherBox) {
                hudWeatherBox.classList.remove('hidden');
                hudWeatherBox.innerHTML = `
                    <i class="fa-solid fa-triangle-exclamation text-amber-400 text-sm mt-0.5 animate-bounce"></i>
                    <div>
                        <strong class="font-extrabold text-white block">⚠️ STATUS KENDALA CUACA BURUK (AKTIF KE CUSTOMER, OPERATOR & ADMIN)</strong>
                        <span>${isLandPhase ? 'Mobil kurir berhenti di shelter aman demi keselamatan paket.' : `Kapal kargo dialihkan transit berlindung di <strong>${emergencyShelterPort.name}</strong>. Keterangan status telah dikirim ke Dasbor Customer, Operator, dan Admin.`}</span>
                    </div>
                `;
            }
        } else {
            if (hudWeatherBox) hudWeatherBox.classList.add('hidden');

            if (isLandPhase) {
                if (isCarWaitingDispatch) {
                    if (hudTitle) hudTitle.innerText = "Tahap 1: Menunggu Mobil Diberangkatkan Operator";
                    if (hudDesc) hudDesc.innerText = `Armada mobil kurir standby di pangkalan / lokasi penjemputan (${p1.name}). Operator belum memberangkatkan kurir.`;
                } else {
                    if (hudTitle) hudTitle.innerText = "Tahap 1: Armada Mobil Kurir Menjemput Kargo";
                    if (hudDesc) hudDesc.innerText = `Menuju: ${p2.name} (${effectiveSpeed})`;
                }
                if (hudPhase2Box) hudPhase2Box.classList.add('hidden');
            } else {
                if (isStayingAtPort) {
                    if (hudTitle) hudTitle.innerText = "Tahap 1 Selesai: Kargo Tiba di Pelabuhan Hub Transit";
                    if (hudDesc) hudDesc.innerText = `Posisi: ${journeyState.routePoints[hubIdx].name} • Kapal Kargo Siap & Bersandar (Menunggu Pelunasan Fase 2)`;
                    if (hudPhase2Box) hudPhase2Box.classList.remove('hidden');
                } else {
                    if (hudTitle) hudTitle.innerText = "Tahap 2: Kapal Kargo Berlayar Melintasi Samudra";
                    if (hudDesc) hudDesc.innerText = `Posisi: ${p1.name} → ${p2.name} (${effectiveSpeed})`;
                    if (hudPhase2Box) hudPhase2Box.classList.add('hidden');
                }
            }
        }

        // Update Leaflet Map Markers
        if (journeyState.map) {
            const vanIconEl = document.getElementById('mapMovingVan');
            const shipIconEl = document.getElementById('mapMovingShip');

            if (isLandPhase) {
                if (vanIconEl) vanIconEl.classList.remove('hidden');
                if (shipIconEl) shipIconEl.classList.add('hidden');
                if (isCarWaitingDispatch) {
                    // Car stays parked at Origin Customer Location!
                    const origPt = journeyState.routePoints[0];
                    if (journeyState.markers.van) journeyState.markers.van.setLatLng([origPt.lat, origPt.lng]);
                } else {
                    if (journeyState.markers.van) journeyState.markers.van.setLatLng([curLat, curLng]);
                }
            } else {
                // Selesai tahap darat: Mobil kurir parkir tetap di pelabuhan tujuan hub & kapal aktif berlayar
                const hubPoint = journeyState.routePoints[hubIdx];
                if (journeyState.markers.van) {
                    journeyState.markers.van.setLatLng([hubPoint.lat, hubPoint.lng]);
                }
                if (vanIconEl) vanIconEl.classList.add('hidden');
                if (shipIconEl) shipIconEl.classList.remove('hidden');

                if (isStayingAtPort) {
                    // Ship stays docked at Hub Port!
                    const hubPoint = journeyState.routePoints[hubIdx];
                    if (journeyState.markers.ship) journeyState.markers.ship.setLatLng([hubPoint.lat, hubPoint.lng]);
                    const shipRotator = document.getElementById('shipIconRotator');
                    if (shipRotator) shipRotator.style.transform = `rotate(0deg)`;
                } else {
                    // Ship sails along waypoints (or docked at emergency shelter port)
                    if (journeyState.markers.ship) journeyState.markers.ship.setLatLng([curLat, curLng]);

                    // Calculate heading angle to steer ship
                    const dLng = p2.lng - p1.lng;
                    const dLat = p2.lat - p1.lat;
                    const angleDeg = Math.round((Math.atan2(dLng, dLat) * 180 / Math.PI + 360) % 360);
                    const shipRotator = document.getElementById('shipIconRotator');
                    if (shipRotator) {
                        shipRotator.style.transform = isBadWeather ? `rotate(0deg)` : `rotate(${angleDeg}deg)`;
                    }
                }
            }
        }

        // Update Detailed Zoom Views (Van & Ship Canvas)
        const vanMover = document.getElementById('vanMoverDetail');
        if (vanMover) {
            if (isCarWaitingDispatch) {
                // Stay parked at customer pickup location in Zoom Canvas
                vanMover.style.left = '10%';
            } else {
                const vanPercent = isLandPhase ? (journeyState.progress / (hubArriveProgress || 20)) * 75 + 10 : 85;
                vanMover.style.left = Math.min(85, Math.max(10, vanPercent)) + '%';
            }
        }

        const shipMover = document.getElementById('shipMoverDetail');
        if (shipMover) {
            if (isStayingAtPort) {
                // Ship stays parked at origin dock
                shipMover.style.left = '14%';
                shipMover.style.transform = `rotate(0deg)`;
            } else {
                const shipPercent = !isLandPhase ? ((journeyState.progress - hubArriveProgress) / (100 - hubArriveProgress)) * 72 + 14 : 14;
                shipMover.style.left = Math.min(85, Math.max(14, shipPercent)) + '%';

                // Rocking / pitching effect on bad weather
                if (journeyState.hasWeatherObstacle && !isLandPhase) {
                    const pitch = Math.sin(Date.now() / 250) * 8;
                    shipMover.style.transform = `rotate(${pitch}deg)`;
                } else {
                    shipMover.style.transform = `rotate(0deg)`;
                }
            }
        }
    }

    function playGlobalJourney() {
        if (journeyState.isPlaying) return;
        journeyState.isPlaying = true;

        journeyState.timer = setInterval(() => {
            const totalPoints = journeyState.routePoints.length;
            const hubIdx = journeyState.hubIndex || 2;
            const hubArriveProgress = totalPoints > 1 ? (hubIdx / (totalPoints - 1)) * 100 : 25;
            const isIntl = journeyState.activeShipment ? journeyState.activeShipment.is_international : true;
            const isPhase2Paid = journeyState.activeShipment ? Boolean(journeyState.activeShipment.phase2_paid) : false;

            // Bad weather slows down playback advance
            const weatherSlowdown = journeyState.hasWeatherObstacle ? 0.45 : 1.0;

            const pickupStatus = journeyState.activeShipment ? (journeyState.activeShipment.pickup_status || '') : '';
            const isCourierDispatched = ['COURIER_DISPATCHED', 'ARRIVED_AT_HUB', 'WAITING_PHASE2_PAYMENT', 'PAID_PHASE2_WAITING_VESSEL', 'INTERNATIONAL_IN_TRANSIT', 'COMPLETED'].includes(pickupStatus);

            // If operator has NOT dispatched the courier yet, car stays parked at customer origin!
            if (!isCourierDispatched) {
                journeyState.progress = 0;
                updateSimulationStep();
                return;
            }

            if (isIntl && !isPhase2Paid && journeyState.progress >= hubArriveProgress) {
                // If Phase 2 is not paid, car arrives at port and STOPS COMPLETELY (berhenti total di dermaga hub)
                journeyState.progress = hubArriveProgress;
                updateSimulationStep();
                pauseGlobalJourney(); // Berhenti total dan matikan timer
                return;
            }

            // When Bad Weather is active:
            // Mobil berhenti di shelter pinggir jalan / Rest Area
            // Kapal berhenti berlayar dan tetap transit di pelabuhan perlindungan terdekat sampai cuaca membaik
            if (journeyState.hasWeatherObstacle) {
                // Pause animation progress advancement while weather is bad
                // Begitu cuaca dinormalkan/membaik, timer otomatis memajukan perjalanan kembali
                updateSimulationStep();
                return;
            }

            // Kecepatan yang seimbang dan alami:
            // Pada fase darat: mobil bergerak stabil menelusuri jalan raya
            // Pada fase laut: kapal berlayar anggun dan tenang (kecepatan gerak di peta disesuaikan agar tidak melesat kencang)
            const currentIdxFloat = (journeyState.progress / 100) * (totalPoints - 1);
            const isCurrentlyLand = currentIdxFloat < hubIdx;
            
            // Rasio kecepatan: Kapal bergerak dengan ritme tenang dan stabil setara dengan laju mobil
            const stepDelta = isCurrentlyLand ? 0.08 : 0.025;
            journeyState.progress += (stepDelta * journeyState.speedMultiplier);

            // Jika seluruh rute perjalanan sudah selesai 100%, berhenti total
            if (journeyState.progress >= 100) {
                journeyState.progress = 100;
                updateSimulationStep();
                pauseGlobalJourney(); // Berhenti total di tujuan akhir
                return;
            }
            updateSimulationStep();
        }, 60);
    }

    function pauseGlobalJourney() {
        journeyState.isPlaying = false;
        clearInterval(journeyState.timer);
        journeyState.timer = null;
    }

    function resetGlobalJourney() {
        pauseGlobalJourney();
        journeyState.progress = 0;
        updateSimulationStep();
    }

    function setJourneySpeed(multiplier) {
        journeyState.speedMultiplier = multiplier;
        const b1 = document.getElementById('spd1Btn');
        const b2 = document.getElementById('spd2Btn');
        const b4 = document.getElementById('spd4Btn');
        const b8 = document.getElementById('spd8Btn');

        const activeClass = "px-2.5 py-1 rounded bg-white text-slate-800 shadow-sm transition-all";
        const inactiveClass = "px-2.5 py-1 rounded text-slate-600 hover:text-slate-800 transition-all";

        if (b1) b1.className = multiplier === 1 ? activeClass : inactiveClass;
        if (b2) b2.className = multiplier === 2 ? activeClass : inactiveClass;
        if (b4) b4.className = multiplier === 4 ? activeClass : inactiveClass;
        if (b8) b8.className = multiplier === 8 ? activeClass : inactiveClass;
    }

    // Auto-init on page load
    document.addEventListener('DOMContentLoaded', () => {
        initGlobalLeafletMap();
        switchTrackedShipment('{{ $animResi }}');
        playGlobalJourney();
    });
</script>

<style>
    .clip-path-beam {
        clip-path: polygon(0 40%, 100% 0, 100% 100%, 0 60%);
    }
</style>
