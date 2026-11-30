@extends('layouts.app')

@section('title', __('cargo.queue_title') . ' - CargoTrace')

@section('content')
<div class="space-y-6">
    <!-- Page Header with Dark Glassmorphism -->
    <div class="bg-slate-900/80 backdrop-blur-xl p-6 rounded-2xl border-2 border-cyan-500/40 shadow-2xl flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-400/40">
                    <i class="fa-solid fa-truck-fast mr-1"></i> Konsol Armada & Pelabuhan
                </span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-800 text-slate-300 border border-slate-700">
                    Operator & Administrator
                </span>
            </div>
            <h1 class="text-2xl font-black text-white tracking-tight border-b-2 border-amber-400/80 pb-1 inline-block drop-shadow">
                {{ __('cargo.queue_title') }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1.5">
                {{ __('cargo.queue_subtitle') }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('shipments.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-800/90 hover:bg-slate-700 text-slate-200 text-xs font-bold border border-slate-700 transition-colors flex items-center gap-1.5 shadow-md">
                <i class="fa-solid fa-list text-cyan-400"></i>
                <span>Semua Pengiriman</span>
            </a>
            @if (auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('admin.finance') }}" class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-bold transition-all flex items-center gap-1.5 shadow-lg shadow-emerald-600/20 border border-emerald-400/30">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    <span>Buku Kas & Uang Masuk</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Global Interactive Simulator (Peta Dinamis ASEAN, Mobil Kurir & Kapal Samudra) -->
    @include('partials.journey_animations', [
        'shipment' => $shipments->first() ?? null,
        'queueShipments' => $shipments->items()
    ])

    <!-- Status Tabs & Search Filter -->
    <div class="bg-slate-900/80 backdrop-blur-xl p-5 rounded-2xl border-2 border-cyan-500/40 shadow-2xl space-y-4">
        <!-- Search bar & Quick Stats -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <form action="{{ route('operator.queue') }}" method="GET" class="flex items-center gap-2 flex-1 max-w-md">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <div class="relative w-full">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari No. Resi, nama pengirim, atau kota..." 
                        class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-700 focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 bg-slate-800/90 text-white placeholder-slate-400 shadow-inner">
                </div>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-xs font-bold transition-all border border-cyan-400/40 shadow-md">
                    Cari
                </button>
                @if ($search)
                    <a href="{{ route('operator.queue', ['status' => $statusFilter]) }}" class="px-2.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-colors border border-slate-700">
                        Reset
                    </a>
                @endif
            </form>

            <div class="text-xs text-slate-300 font-semibold flex items-center gap-2 self-end sm:self-center">
                <span>Total Kiriman di Antrean:</span>
                <span class="px-2.5 py-0.5 rounded-full bg-cyan-900/80 text-cyan-200 border border-cyan-500/40 font-bold">{{ $counts['all'] }}</span>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-700/80">
            <a href="{{ route('operator.queue', ['status' => 'ALL', 'search' => $search]) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all border flex items-center gap-1.5 {{ $statusFilter === 'ALL' ? 'bg-cyan-600 text-white border-cyan-400 shadow-md' : 'bg-slate-800/80 text-slate-300 border-slate-700 hover:bg-slate-700' }}">
                <span>Semua Status</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $statusFilter === 'ALL' ? 'bg-cyan-800 text-white' : 'bg-slate-700 text-slate-300' }}">{{ $counts['all'] }}</span>
            </a>

            <a href="{{ route('operator.queue', ['status' => 'PAID_WAITING_DISPATCH', 'search' => $search]) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all border flex items-center gap-1.5 {{ $statusFilter === 'PAID_WAITING_DISPATCH' ? 'bg-cyan-600 text-white border-cyan-400 shadow-md' : 'bg-slate-800/80 text-cyan-300 border-slate-700 hover:bg-slate-700' }}">
                <i class="fa-solid fa-truck-ramp-box"></i>
                <span>Menunggu Dijemput</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $statusFilter === 'PAID_WAITING_DISPATCH' ? 'bg-cyan-800 text-white' : 'bg-slate-700 text-cyan-300' }}">{{ $counts['waiting_dispatch'] }}</span>
            </a>

            <a href="{{ route('operator.queue', ['status' => 'COURIER_DISPATCHED', 'search' => $search]) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all border flex items-center gap-1.5 {{ $statusFilter === 'COURIER_DISPATCHED' ? 'bg-blue-600 text-white border-blue-400 shadow-md' : 'bg-slate-800/80 text-blue-300 border-slate-700 hover:bg-slate-700' }}">
                <i class="fa-solid fa-truck-fast"></i>
                <span>Armada Bergerak Menjemput</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $statusFilter === 'COURIER_DISPATCHED' ? 'bg-blue-800 text-white' : 'bg-slate-700 text-blue-300' }}">{{ $counts['dispatched'] }}</span>
            </a>

            <a href="{{ route('operator.queue', ['status' => 'WAITING_PHASE2_PAYMENT', 'search' => $search]) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all border flex items-center gap-1.5 {{ $statusFilter === 'WAITING_PHASE2_PAYMENT' ? 'bg-amber-500 text-slate-950 border-amber-300 shadow-md' : 'bg-slate-800/80 text-amber-300 border-slate-700 hover:bg-slate-700' }}">
                <i class="fa-solid fa-clock"></i>
                <span>Tiba di Pelabuhan (Tunggu Fase 2)</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $statusFilter === 'WAITING_PHASE2_PAYMENT' ? 'bg-amber-600 text-slate-950' : 'bg-slate-700 text-amber-300' }}">{{ $counts['waiting_phase2'] }}</span>
            </a>

            <a href="{{ route('operator.queue', ['status' => 'PAID_PHASE2_WAITING_VESSEL', 'search' => $search]) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all border flex items-center gap-1.5 {{ $statusFilter === 'PAID_PHASE2_WAITING_VESSEL' ? 'bg-teal-600 text-white border-teal-400 shadow-md' : 'bg-slate-800/80 text-teal-300 border-slate-700 hover:bg-slate-700' }}">
                <i class="fa-solid fa-ship"></i>
                <span>Fase 2 Lunas (Siap Arahkan Kapal)</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $statusFilter === 'PAID_PHASE2_WAITING_VESSEL' ? 'bg-teal-800 text-white' : 'bg-slate-700 text-teal-300' }}">{{ $counts['waiting_vessel'] }}</span>
            </a>

            <a href="{{ route('operator.queue', ['status' => 'INTERNATIONAL_IN_TRANSIT', 'search' => $search]) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all border flex items-center gap-1.5 {{ $statusFilter === 'INTERNATIONAL_IN_TRANSIT' ? 'bg-emerald-600 text-white border-emerald-400 shadow-md' : 'bg-slate-800/80 text-emerald-300 border-slate-700 hover:bg-slate-700' }}">
                <i class="fa-solid fa-anchor"></i>
                <span>Dalam Pelayaran Samudra</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $statusFilter === 'INTERNATIONAL_IN_TRANSIT' ? 'bg-emerald-800 text-white' : 'bg-slate-700 text-emerald-300' }}">{{ $counts['in_transit'] }}</span>
            </a>
        </div>
    </div>

    <!-- Table of Shipments in Queue -->
    <div class="bg-slate-900/80 backdrop-blur-xl rounded-2xl border-2 border-cyan-500/40 shadow-2xl overflow-hidden">
        <div class="px-6 py-4 bg-slate-950/70 border-b border-slate-700/80 flex items-center justify-between">
            <h2 class="text-sm font-black text-cyan-300 tracking-wider uppercase flex items-center gap-2">
                <i class="fa-solid fa-boxes-stacked text-cyan-400"></i>
                Daftar Paket Siap Dijemput & Dikirim Armada
            </h2>
            <span class="text-xs text-slate-300 font-semibold">
                Menampilkan {{ $shipments->count() }} dari {{ $shipments->total() }} data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-950/90 text-cyan-200 text-[11px] font-black uppercase tracking-wider border-b border-slate-700/80 select-none">
                        <th class="py-3 px-4 border-r border-slate-700/60">No. Resi & Pelanggan</th>
                        <th class="py-3 px-4 border-r border-slate-700/60">Alamat Jemput & Pelabuhan Terdekat</th>
                        <th class="py-3 px-4 border-r border-slate-700/60">Tujuan Akhir & Muatan</th>
                        <th class="py-3 px-4 border-r border-slate-700/60 text-center">Status Pembayaran</th>
                        <th class="py-3 px-4 border-r border-slate-700/60">Status Operasi</th>
                        <th class="py-3 px-4 text-center">Aksi Cepat Operator</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-100 divide-y divide-slate-800">
                    @forelse ($shipments as $s)
                        <tr id="shipmentRow_{{ $s->shipment_number }}" class="odd:bg-slate-900/60 even:bg-slate-800/40 hover:bg-cyan-950/50 transition-colors border-b border-slate-800/80">
                            <!-- No. Resi & Pelanggan -->
                            <td class="py-3.5 px-4 border-r border-slate-800/80">
                                <a href="{{ route('shipments.show', $s->id) }}" class="font-extrabold text-cyan-300 hover:text-cyan-200 font-mono text-xs flex items-center gap-1">
                                    <span>{{ $s->shipment_number }}</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                                </a>
                                <div class="font-bold text-white mt-1">{{ $s->sender_name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $s->sender_email }}</div>
                                <div class="text-[10px] text-slate-400 mt-1">
                                    <i class="fa-regular fa-clock mr-1"></i>{{ $s->created_at->format('d M Y H:i') }}
                                </div>
                            </td>

                            <!-- Alamat Jemput & Pelabuhan Terdekat -->
                            <td class="py-3.5 px-4 border-r border-slate-800/80">
                                <div class="flex items-center gap-1.5 text-white font-bold">
                                    <i class="fa-solid fa-location-dot text-rose-400"></i>
                                    <span>{{ $s->sender_city }}</span>
                                </div>
                                <div class="text-[11px] text-slate-300 mt-0.5">
                                    Jarak Jemput: <strong class="text-amber-300">{{ number_format($s->distance_km, 1) }} km</strong>
                                </div>
                                <div class="mt-2 pt-1.5 border-t border-slate-700/80">
                                    <span class="text-[9px] uppercase tracking-wider font-extrabold text-cyan-300 block">Pelabuhan Terdekat Sistem:</span>
                                    <span class="font-bold text-cyan-200 text-[11px] flex items-center gap-1 mt-0.5">
                                        <i class="fa-solid fa-anchor text-cyan-400"></i>
                                        {{ $s->closest_port_name ?? 'Port of Tanjung Priok (Jakarta, IDTPP)' }}
                                    </span>
                                </div>
                            </td>

                            <!-- Tujuan Akhir & Muatan -->
                            <td class="py-3.5 px-4 border-r border-slate-800/80">
                                <div class="font-bold text-white flex items-center gap-1">
                                    <i class="fa-solid fa-flag text-indigo-400"></i>
                                    <span>{{ $s->destinationLocation?->name ?? 'Tujuan Internasional' }}</span>
                                </div>
                                <div class="text-[11px] text-slate-300">{{ $s->destinationLocation?->country ?? 'Eropa' }}</div>
                                @if ($s->receiver_name || $s->destination_address)
                                    <div class="mt-1.5 p-2 rounded-xl bg-indigo-950/70 border border-indigo-500/40 text-[10px]">
                                        @if ($s->receiver_name)
                                            <div class="font-bold text-indigo-200 flex items-center gap-1">
                                                <i class="fa-solid fa-user-check text-indigo-400"></i>
                                                <span>Penerima: {{ $s->receiver_name }}</span>
                                            </div>
                                        @endif
                                        @if ($s->destination_address)
                                            <div class="text-slate-300 mt-0.5 line-clamp-2">
                                                <i class="fa-solid fa-map-pin text-slate-400"></i>
                                                {{ $s->destination_address }}
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                <div class="mt-2 text-[11px] bg-slate-800/90 p-1.5 rounded-lg border border-slate-700 text-slate-200">
                                    <span class="font-bold text-cyan-300">{{ $s->cargo_type }}</span> &bull; 
                                    <span class="font-medium text-slate-300">{{ $s->item_quantity }} unit / {{ number_format($s->weight_kg, 1) }} kg</span>
                                </div>
                            </td>

                            <!-- Status Pembayaran -->
                            <td class="py-3.5 px-4 border-r border-slate-800/80">
                                <div class="space-y-1.5">
                                    <!-- Fase 1 -->
                                    <div class="flex items-center justify-between gap-2 text-[11px]">
                                        <span class="text-slate-300 font-medium">Fase 1 (Jemput):</span>
                                        @if ($s->phase1_paid)
                                            <span class="px-2 py-0.5 rounded-lg font-extrabold text-[10px] bg-emerald-950/80 text-emerald-300 border border-emerald-500/60 shadow-xs">
                                                LUNAS (Rp {{ number_format($s->phase1_cost, 0, ',', '.') }})
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-lg font-bold text-[10px] bg-amber-950/80 text-amber-300 border border-amber-500/60">
                                                BELUM BAYAR
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Fase 2 -->
                                    @if ($s->is_international)
                                        <div class="flex items-center justify-between gap-2 text-[11px] pt-1.5 border-t border-slate-700/80">
                                            <span class="text-slate-300 font-medium">Fase 2 (Kapal):</span>
                                            @if ($s->phase2_paid)
                                                <span class="px-2 py-0.5 rounded-lg font-extrabold text-[10px] bg-emerald-950/80 text-emerald-300 border border-emerald-500/60 shadow-xs">
                                                    LUNAS (Rp {{ number_format($s->phase2_cost, 0, ',', '.') }})
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-lg font-bold text-[10px] bg-rose-950/80 text-rose-300 border border-rose-500/60">
                                                    BELUM BAYAR
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- Status Operasi -->
                            <td class="py-3.5 px-4 border-r border-slate-800/80">
                                @if ($s->pickup_status === 'COURIER_DISPATCHED')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-cyan-950/80 text-cyan-300 border border-cyan-500/60 inline-flex items-center gap-1.5 shadow-sm">
                                        <i class="fa-solid fa-truck-moving animate-bounce text-cyan-400"></i> Armada Sedang Menjemput
                                    </span>
                                    <div class="text-[10px] text-slate-300 mt-1">Mobil menuju lokasi penjemputan</div>
                                @elseif ($s->pickup_status === 'ARRIVED_AT_HUB')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-950/80 text-blue-300 border border-blue-500/60 inline-flex items-center gap-1.5 shadow-sm">
                                        <i class="fa-solid fa-warehouse text-blue-400"></i> Tiba di Hub Domestik
                                    </span>
                                @elseif ($s->pickup_status === 'WAITING_PHASE2_PAYMENT')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-950/80 text-amber-300 border border-amber-500/60 inline-flex items-center gap-1.5 shadow-sm">
                                        <i class="fa-solid fa-hourglass-half text-amber-400"></i> Di Pelabuhan (Tunggu Fase 2)
                                    </span>
                                    <div class="text-[10px] text-amber-300 mt-1 font-medium">Pelanggan telah diberi notifikasi bayar</div>
                                @elseif ($s->pickup_status === 'PAID_PHASE2_WAITING_VESSEL')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-indigo-950/80 text-indigo-300 border border-indigo-400/80 inline-flex items-center gap-1.5 shadow-md">
                                        <i class="fa-solid fa-anchor animate-spin text-indigo-400"></i> Siap Arahkan Kapal
                                    </span>
                                    <div class="text-[10px] text-indigo-300 font-bold mt-1">Fase 2 LUNAS! Operator tentukan kapal</div>
                                @elseif ($s->pickup_status === 'INTERNATIONAL_IN_TRANSIT')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-950/80 text-emerald-300 border border-emerald-500/60 inline-flex items-center gap-1.5 shadow-sm">
                                        <i class="fa-solid fa-ship text-emerald-400"></i> Kapal Berlayar di Samudra
                                    </span>
                                    @if ($s->vessel_name)
                                        <div class="text-[10px] text-emerald-300 font-semibold mt-1">
                                            🚢 {{ $s->vessel_name }} ({{ $s->voyage_code ?? 'VOY' }})
                                        </div>
                                    @endif
                                @elseif ($s->phase1_paid)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-950/80 text-blue-300 border border-blue-500/60 inline-flex items-center gap-1.5 shadow-sm">
                                        <i class="fa-solid fa-circle-check text-blue-400"></i> Fase 1 Lunas (Siap Jemput)
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-800 text-slate-300 border border-slate-600 inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-clock text-slate-400"></i> Menunggu Bayar Fase 1
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi Cepat Operator -->
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <!-- 1. Dispatch Courier -->
                                    @if ($s->phase1_paid && $s->pickup_status === 'PAID_WAITING_DISPATCH')
                                        <form action="{{ route('pickup.dispatchCourier', $s->id) }}" method="POST" class="w-full">
                                            @csrf
                                            <button type="submit" class="w-full px-3 py-1.5 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white font-bold text-xs shadow hover:shadow-cyan-500/30 transition-all flex items-center justify-center gap-1.5 border border-cyan-400/30">
                                                <i class="fa-solid fa-truck-fast"></i>
                                                <span>Gerakkan Mobil</span>
                                            </button>
                                        </form>
                                    @endif

                                    <!-- 2. Arrived at Hub / Port -->
                                    @if ($s->pickup_status === 'COURIER_DISPATCHED')
                                        <form action="{{ route('pickup.confirmArrivedHub', $s->id) }}" method="POST" class="w-full">
                                            @csrf
                                            <button type="submit" class="w-full px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow hover:shadow-emerald-500/30 transition-all flex items-center justify-center gap-1.5 border border-emerald-400/30">
                                                <i class="fa-solid fa-warehouse"></i>
                                                <span>Tiba di Pelabuhan</span>
                                            </button>
                                        </form>
                                    @endif

                                    <!-- 3. Assign Vessel Modal Trigger -->
                                    @if ($s->pickup_status === 'PAID_PHASE2_WAITING_VESSEL' || ($s->phase2_paid && empty($s->vessel_name)))
                                        <button type="button" onclick="openVesselModal('{{ $s->id }}', '{{ $s->shipment_number }}', '{{ $s->closest_port_name ?? 'Pelabuhan Asal' }}', '{{ $s->destinationLocation?->name ?? 'Pelabuhan Tujuan' }}')"
                                            class="w-full px-3 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow hover:shadow-indigo-500/30 transition-all flex items-center justify-center gap-1.5 animate-pulse border border-indigo-400/40">
                                                <i class="fa-solid fa-ship"></i>
                                                <span>Arahkan Kapal Kargo</span>
                                        </button>
                                    @endif

                                    <!-- View Detail & Track in Simulator -->
                                    <div class="flex items-center gap-2 mt-1">
                                        <button type="button" onclick="trackShipmentInSimulator('{{ $s->shipment_number }}')" class="px-2.5 py-1 rounded-xl bg-cyan-950/70 hover:bg-cyan-900/80 text-cyan-200 border border-cyan-500/50 text-[11px] font-bold transition-colors flex items-center gap-1 shadow-sm" title="Tampilkan paket ini di Simulator">
                                            <i class="fa-solid fa-crosshairs text-cyan-400"></i>
                                            <span>Lacak di Simulator</span>
                                        </button>
                                        <a href="{{ route('shipments.show', $s->id) }}" class="text-xs text-slate-300 hover:text-cyan-300 font-semibold flex items-center gap-1">
                                            <i class="fa-solid fa-eye text-[10px]"></i>
                                            <span>Detail</span>
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-500">
                                <div class="max-w-xs mx-auto space-y-2">
                                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center mx-auto text-slate-400 text-xl">
                                        <i class="fa-solid fa-inbox"></i>
                                    </div>
                                    <div class="font-bold text-slate-700 text-sm">Tidak Ada Paket di Antrean Ini</div>
                                    <p class="text-xs text-slate-400">Belum ada paket kiriman yang sesuai dengan filter atau kata kunci yang dipilih.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($shipments->hasPages())
            <div class="p-4 border-t-2 border-slate-300 bg-slate-50">
                {{ $shipments->links() }}
            </div>
        @endif
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL ARAHKAN KAPAL KARGO & RUTE PELAYARAN (OPERATOR)    -->
<!-- ======================================================== -->
<div id="vesselModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border-2 border-slate-300 shadow-2xl max-w-lg w-full overflow-hidden animate-in fade-in zoom-in-95 duration-200">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-slate-900 via-marine-900 to-indigo-950 px-6 py-4 text-white flex items-center justify-between border-b border-slate-700">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-indigo-500/20 text-indigo-400 border border-indigo-500/30 flex items-center justify-center text-sm shadow-inner">
                    <i class="fa-solid fa-ship"></i>
                </div>
                <div>
                    <h3 class="text-sm font-black tracking-tight text-white">
                        Arahkan Kapal Kargo & Rute Pelayaran
                    </h3>
                    <p class="text-[11px] text-slate-400">Nomor Resi: <strong id="modalResiNum" class="text-indigo-300 font-mono">-</strong></p>
                </div>
            </div>
            <button type="button" onclick="closeVesselModal()" class="text-slate-400 hover:text-white text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Form -->
        <form id="assignVesselForm" method="POST" action="" class="p-6 space-y-4 text-xs">
            @csrf

            <!-- Route Summary Pill -->
            <div class="p-3 bg-indigo-50/80 rounded-xl border border-indigo-200 text-indigo-950 space-y-1">
                <div class="text-[10px] font-bold uppercase tracking-wider text-indigo-600">Rute Pelayaran Samudra:</div>
                <div class="flex items-center gap-2 font-black text-xs">
                    <span id="modalOriginPort" class="text-slate-800">Pelabuhan Asal</span>
                    <i class="fa-solid fa-arrow-right text-indigo-500"></i>
                    <span id="modalDestPort" class="text-indigo-900">Pelabuhan Tujuan Eropa</span>
                </div>
            </div>

            <!-- Carrier Selection -->
            <div>
                <label class="block text-slate-700 font-bold mb-1.5">
                    1. Pilih Ekspedisi / Perusahaan Pelayaran <span class="text-rose-500">*</span>
                </label>
                <select name="carrier_id" required class="w-full p-2.5 rounded-lg border border-slate-300 text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium">
                    @foreach ($carriers as $carrier)
                        <option value="{{ $carrier->id }}">{{ $carrier->name }} ({{ $carrier->code }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Vessel Name Input -->
            <div>
                <label class="block text-slate-700 font-bold mb-1.5">
                    2. Masukkan Nama Kapal Kargo (Vessel Name) <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="vessel_name" required placeholder="Contoh: MV Maersk Mc-Kinney Moller / MV Nusantara Samudera" 
                    value="MV Maersk Mc-Kinney Moller"
                    class="w-full p-2.5 rounded-lg border border-slate-300 text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium">
                <span class="text-[10px] text-slate-500 mt-1 block">Nama kapal pengangkut kontainer yang akan membawa kargo pelanggan.</span>
            </div>

            <!-- Voyage Code -->
            <div>
                <label class="block text-slate-700 font-bold mb-1.5">
                    3. Kode Perjalanan Kapal (Voyage Code) <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="voyage_code" required placeholder="Contoh: VOY-2026-EU01" 
                    value="VOY-2026-EU01"
                    class="w-full p-2.5 rounded-lg border border-slate-300 text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 font-mono font-bold">
            </div>

            <!-- Modal Action Buttons -->
            <div class="flex items-center justify-end gap-2 pt-3 border-t-2 border-slate-200">
                <button type="button" onclick="closeVesselModal()" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-bold shadow-lg hover:shadow-indigo-500/30 transition-all flex items-center gap-1.5">
                    <i class="fa-solid fa-anchor"></i>
                    <span>Konfirmasi & Berangkatkan Kapal</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Modal logic
    function openVesselModal(shipmentId, shipmentNumber, originPort, destPort) {
        document.getElementById('modalResiNum').innerText = shipmentNumber;
        document.getElementById('modalOriginPort').innerText = originPort;
        document.getElementById('modalDestPort').innerText = destPort;
        document.getElementById('assignVesselForm').action = "/shipments/" + shipmentId + "/assign-vessel";
        document.getElementById('vesselModal').classList.remove('hidden');
    }

    function closeVesselModal() {
        document.getElementById('vesselModal').classList.add('hidden');
    }

    function trackShipmentInSimulator(shipmentNumber) {
        if (typeof switchTrackedShipment === 'function') {
            switchTrackedShipment(shipmentNumber);
        }
        
        // Highlight active row in table
        document.querySelectorAll('[id^="shipmentRow_"]').forEach(r => {
            r.classList.remove('bg-cyan-100/90', 'ring-2', 'ring-cyan-500');
        });
        const activeRow = document.getElementById('shipmentRow_' + shipmentNumber);
        if (activeRow) {
            activeRow.classList.add('bg-cyan-100/90', 'ring-2', 'ring-cyan-500');
        }

        const simEl = document.getElementById('cargoGlobalAnimationContainer');
        if (simEl) {
            simEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
</script>
@endsection