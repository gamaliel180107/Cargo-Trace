@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header Block with distinct border & line -->
    <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b-2 border-cyan-500">
            <div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <i class="fa-solid fa-boxes-packing text-cyan-600"></i>
                    <span>{{ __('cargo.shipment_dir_title') }}</span>
                </h1>
                <p class="text-xs text-slate-600 mt-1 font-medium">{{ __('cargo.shipment_dir_subtitle') }}</p>
            </div>
            <div>
                <a href="{{ route('shipments.create') }}" class="inline-flex items-center space-x-2 bg-marine-600 hover:bg-marine-700 text-white font-bold text-xs px-4 py-2.5 rounded-lg shadow-sm transition-colors border border-marine-700">
                    <i class="fa-solid fa-plus"></i>
                    <span>{{ __('cargo.register_shipment') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar Card (Distinct background & crisp line) -->
    <div class="bg-white rounded-xl border-2 border-slate-300 shadow-sm overflow-hidden">
        <!-- Card Header with distinct contrasting background and line -->
        <div class="px-5 py-3 bg-slate-100 border-b-2 border-slate-300 flex items-center justify-between">
            <h2 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-filter text-cyan-600"></i>
                <span>{{ __('cargo.filter_keywords') }} & Saring Kargo</span>
            </h2>
            <span class="text-[11px] text-slate-500 font-semibold">Pencarian & Parameter Operasional</span>
        </div>

        <div class="p-5 bg-slate-50/60">
            <form method="GET" action="{{ route('shipments.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Search input -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">{{ __('cargo.filter_search') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-magnifying-glass text-xs"></i>
                            </span>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('cargo.filter_search_ph') }}"
                                class="w-full pl-9 pr-3 py-2 text-xs bg-white border-2 border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 transition-colors shadow-2xs">
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">{{ __('cargo.filter_status') }}</label>
                        <select name="status" class="w-full py-2 px-3 text-xs bg-white border-2 border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 transition-colors shadow-2xs">
                            <option value="">{{ __('cargo.filter_all_statuses') }}</option>
                            @foreach (['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'CANCELLED'] as $st)
                                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                                    {{ __('cargo.status_' . $st) }} ({{ $st }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Carrier Filter -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">{{ __('cargo.filter_carrier') }}</label>
                        <select name="carrier_id" class="w-full py-2 px-3 text-xs bg-white border-2 border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 transition-colors shadow-2xs">
                            <option value="">{{ __('cargo.filter_all_carriers') }}</option>
                            @foreach ($carriers as $c)
                                <option value="{{ $c->id }}" {{ request('carrier_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Delay State Filter -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">{{ __('cargo.filter_delay') }}</label>
                        <select name="is_delayed" class="w-full py-2 px-3 text-xs bg-white border-2 border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 transition-colors shadow-2xs">
                            <option value="">{{ __('cargo.filter_all') }}</option>
                            <option value="1" {{ request('is_delayed') === '1' ? 'selected' : '' }}>{{ __('cargo.filter_delayed_only') }}</option>
                            <option value="0" {{ request('is_delayed') === '0' ? 'selected' : '' }}>{{ __('cargo.filter_ontime_only') }}</option>
                        </select>
                    </div>
                </div>

                <!-- Second row of filters with prominent dividing line -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-3.5 border-t-2 border-slate-200">
                    <!-- Origin -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">{{ __('cargo.filter_origin') }}</label>
                        <select name="origin_location_id" class="w-full py-2 px-3 text-xs bg-white border-2 border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 transition-colors shadow-2xs">
                            <option value="">{{ __('cargo.filter_any_origin') }}</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->id }}" {{ request('origin_location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->city }} - {{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Destination -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">{{ __('cargo.filter_dest') }}</label>
                        <select name="destination_location_id" class="w-full py-2 px-3 text-xs bg-white border-2 border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 transition-colors shadow-2xs">
                            <option value="">{{ __('cargo.filter_any_dest') }}</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->id }}" {{ request('destination_location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->city }} - {{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sort By -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">{{ __('cargo.filter_sort_by') }}</label>
                        <select name="sort_by" class="w-full py-2 px-3 text-xs bg-white border-2 border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 transition-colors shadow-2xs">
                            <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>{{ __('cargo.sort_created') }}</option>
                            <option value="expected_departure" {{ request('sort_by') === 'expected_departure' ? 'selected' : '' }}>{{ __('cargo.sort_departure') }}</option>
                            <option value="expected_arrival" {{ request('sort_by') === 'expected_arrival' ? 'selected' : '' }}>{{ __('cargo.sort_arrival') }}</option>
                            <option value="delay_hours" {{ request('sort_by') === 'delay_hours' ? 'selected' : '' }}>{{ __('cargo.sort_delay') }}</option>
                        </select>
                    </div>

                    <!-- Submit / Reset buttons -->
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="flex-1 bg-marine-900 hover:bg-marine-800 text-white font-bold text-xs py-2.5 px-3 rounded-lg transition-colors border border-marine-900 shadow-sm flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-check"></i>
                            <span>{{ __('cargo.apply_filters') }}</span>
                        </button>
                        <a href="{{ route('shipments.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs py-2.5 px-3.5 rounded-lg transition-colors border border-slate-300 shadow-sm" title="{{ __('cargo.reset_filters') }}">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table Card (Distinct background, border & row styling) -->
    <div class="bg-white rounded-xl border-2 border-slate-300 shadow-sm overflow-hidden">
        <!-- Table Card Header with contrasting background and crisp line -->
        <div class="px-5 py-3.5 bg-slate-100 border-b-2 border-slate-300 flex items-center justify-between">
            <h2 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-table-list text-cyan-600"></i>
                <span>{{ __('cargo.recent_shipments') }}</span>
                <span class="text-[11px] font-bold text-cyan-700 bg-cyan-100 px-2 py-0.5 rounded-full border border-cyan-300">
                    {{ $shipments->total() }} Total
                </span>
            </h2>
            <span class="text-[11px] text-slate-500 font-semibold">Data Jalur Internasional & Domestik</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-200/90 text-slate-800 uppercase tracking-wider font-extrabold border-b-2 border-slate-300">
                        <th class="py-3.5 px-4 border-r border-slate-300">{{ __('cargo.col_shipment_no') }}</th>
                        <th class="py-3.5 px-4 border-r border-slate-300">{{ __('cargo.col_customer') }}</th>
                        <th class="py-3.5 px-4 border-r border-slate-300">{{ __('cargo.col_route') }}</th>
                        <th class="py-3.5 px-4 border-r border-slate-300">{{ __('cargo.col_carrier') }}</th>
                        <th class="py-3.5 px-4 border-r border-slate-300">{{ __('cargo.col_cargo_weight') }}</th>
                        <th class="py-3.5 px-4 border-r border-slate-300">{{ __('cargo.col_status') }}</th>
                        <th class="py-3.5 px-4 border-r border-slate-300">{{ __('cargo.col_eta_delay') }}</th>
                        <th class="py-3.5 px-4 text-right">{{ __('cargo.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="text-slate-800">
                    @forelse ($shipments as $shipment)
                        <tr class="odd:bg-white even:bg-slate-50/80 hover:bg-cyan-50/70 border-b-2 border-slate-200 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-cyan-800 border-r border-slate-200">
                                <a href="{{ route('shipments.show', $shipment->id) }}" class="hover:underline flex items-center gap-1.5">
                                    <i class="fa-solid fa-barcode text-slate-400 text-[10px]"></i>
                                    <span>{{ $shipment->shipment_number }}</span>
                                </a>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900 border-r border-slate-200">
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
                            <td class="py-3.5 px-4 border-r border-slate-200">
                                <div class="font-bold text-slate-900 flex items-center space-x-1.5">
                                    <span>{{ $shipment->originLocation?->city }}</span>
                                    <i class="fa-solid fa-arrow-right text-[10px] text-cyan-600"></i>
                                    <span>{{ $shipment->destinationLocation?->city }}</span>
                                </div>
                                <div class="text-[10px] text-slate-500 font-mono mt-0.5">
                                    {{ $shipment->originLocation?->code }} &rarr; {{ $shipment->destinationLocation?->code }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700 font-semibold border-r border-slate-200">
                                {{ $shipment->carrier?->name }}
                            </td>
                            <td class="py-3.5 px-4 border-r border-slate-200">
                                <div class="font-bold text-slate-900 truncate max-w-[180px]">{{ $shipment->cargo_type }}</div>
                                <div class="text-[10px] text-slate-500 font-medium">{{ number_format($shipment->weight_kg, 1) }} kg</div>
                            </td>
                            <td class="py-3.5 px-4 border-r border-slate-200">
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
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-bold border {{ $statusColors[$shipment->current_status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ __('cargo.status_' . $shipment->current_status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 border-r border-slate-200">
                                @if ($shipment->is_delayed)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-300">
                                        <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                                        +{{ (float) $shipment->delay_hours }}h ({{ $shipment->delay_severity }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-300">
                                        <i class="fa-solid fa-check text-[10px]"></i> {{ __('cargo.on_time') }}
                                    </span>
                                @endif
                                <div class="text-[10px] text-slate-500 mt-1 font-medium">
                                    {{ __('cargo.exp_arrival') }}: {{ $shipment->expected_arrival?->format('d M Y') }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Tombol Bayar HANYA untuk Customer Pemilik Paket --}}
                                    @if (auth()->check() && auth()->user()->isCustomer() && auth()->id() === $shipment->customer_id)
                                        @if (!$shipment->phase1_paid)
                                            <a href="{{ route('pickup.payment', $shipment->id) }}" class="inline-flex items-center gap-1 bg-amber-500 hover:bg-amber-600 text-white px-2.5 py-1 rounded-md text-xs font-bold shadow-xs transition-colors" title="Bayar Fase 1">
                                                <i class="fa-solid fa-credit-card text-[10px]"></i>
                                                <span>Bayar</span>
                                            </a>
                                        @elseif ($shipment->pickup_status === 'WAITING_PHASE2_PAYMENT')
                                            <a href="{{ route('pickup.payment', $shipment->id) }}" class="inline-flex items-center gap-1 bg-indigo-600 hover:bg-indigo-700 text-white px-2.5 py-1 rounded-md text-xs font-bold shadow-xs transition-colors" title="Bayar Fase 2">
                                                <i class="fa-solid fa-ship text-[10px]"></i>
                                                <span>Bayar F2</span>
                                            </a>
                                        @endif
                                    @endif

                                    {{-- Operator & Admin: Info Status Pembayaran atau Arahkan Kapal --}}
                                    @if (auth()->check() && (auth()->user()->isOperator() || auth()->user()->isAdmin()))
                                        @if ($shipment->pickup_status === 'WAITING_PHASE2_PAYMENT')
                                            <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-800 border border-amber-300 px-2 py-0.5 rounded text-[11px] font-bold" title="Menunggu pelunasan dari customer">
                                                <i class="fa-solid fa-hourglass-half text-[10px] text-amber-600"></i>
                                                <span>Tunggu Bayar</span>
                                            </span>
                                        @elseif ($shipment->pickup_status === 'PAID_PHASE2_WAITING_VESSEL')
                                            <a href="{{ route('operator.queue', ['status' => 'PAID_PHASE2_WAITING_VESSEL']) }}" class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-500 text-white px-2 py-0.5 rounded text-[11px] font-extrabold shadow-xs transition-all" title="Fase 2 Lunas, siap arahkan kapal">
                                                <i class="fa-solid fa-anchor text-[10px]"></i>
                                                <span>Arahkan Kapal</span>
                                            </a>
                                        @endif
                                    @endif

                                    <a href="{{ route('shipments.show', $shipment->id) }}" class="inline-flex items-center space-x-1 bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-300 px-3 py-1 rounded-md text-xs font-bold transition-colors">
                                        <span>{{ __('cargo.detail') }}</span>
                                        <i class="fa-solid fa-chevron-right text-[10px] text-slate-500"></i>
                                    </a>

                                    {{-- Tombol Batal Pengiriman (Untuk Customer pemilik paket atau Operator/Admin) --}}
                                    @if (!$shipment->isTerminal() && (auth()->check() && (auth()->id() === $shipment->customer_id || auth()->user()->isOperator() || auth()->user()->isAdmin())))
                                        <form method="POST" action="{{ route('shipments.cancel', $shipment->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengiriman #{{ $shipment->shipment_number }}? Tindakan ini tidak dapat dibatalkan.');" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1 bg-rose-50 hover:bg-rose-100 text-rose-700 hover:text-rose-800 border border-rose-300 px-2.5 py-1 rounded-md text-xs font-bold transition-all shadow-2xs" title="Batalkan Pengiriman Kargo Ini">
                                                <i class="fa-solid fa-ban text-[10px]"></i>
                                                <span>Batal</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400 bg-white">
                                <i class="fa-solid fa-box-open text-3xl mb-2 text-slate-300 block"></i>
                                <span class="font-bold text-sm text-slate-500">{{ __('cargo.no_shipments') }}</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($shipments->hasPages())
            <div class="p-4 border-t-2 border-slate-300 bg-slate-100">
                {{ $shipments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
