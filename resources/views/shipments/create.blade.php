@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-slate-900/80 backdrop-blur-xl p-6 rounded-2xl border-2 border-cyan-500/40 shadow-2xl">
        <h1 class="text-2xl font-black text-white tracking-tight drop-shadow">{{ __('cargo.create_title') }}</h1>
        <p class="text-xs text-slate-300 mt-1 font-medium">{{ __('cargo.create_subtitle') }}</p>
    </div>

    <div class="bg-slate-900/80 backdrop-blur-xl p-6 rounded-2xl border-2 border-cyan-500/40 shadow-2xl">
        <form method="POST" action="{{ route('shipments.store') }}" class="space-y-6">
            @csrf

            <!-- Customer & Carrier Selection -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @if (auth()->user()->isAdmin() || auth()->user()->isOperator())
                    <div>
                        <label class="block text-xs font-bold text-cyan-200 mb-1.5">{{ __('cargo.customer_label') }} <span class="text-rose-400">*</span></label>
                        <select name="customer_id" required class="w-full text-xs p-3 bg-slate-800/90 border border-slate-700 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-cyan-400">
                            <option value="" class="bg-slate-900 text-white">{{ __('cargo.select_customer') }}</option>
                            @foreach ($customers as $cust)
                                <option value="{{ $cust->id }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }} class="bg-slate-900 text-white">
                                    {{ $cust->name }} ({{ $cust->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="{{ auth()->user()->isCustomer() ? 'sm:col-span-2' : '' }}">
                    <label class="block text-xs font-bold text-cyan-200 mb-1.5">{{ __('cargo.carrier_label') }} <span class="text-rose-400">*</span></label>
                    <select name="carrier_id" required class="w-full text-xs p-3 bg-slate-800/90 border border-slate-700 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-cyan-400">
                        <option value="" class="bg-slate-900 text-white">{{ __('cargo.select_carrier') }}</option>
                        @foreach ($carriers as $carrier)
                            <option value="{{ $carrier->id }}" {{ old('carrier_id') == $carrier->id ? 'selected' : '' }} class="bg-slate-900 text-white">
                                {{ $carrier->name }} ({{ $carrier->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Origin & Destination -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-700/80">
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-cyan-200">{{ __('cargo.origin_label') }} <span class="text-rose-400">*</span></label>
                        <span class="text-[10px] font-bold text-cyan-300 bg-cyan-950 px-2.5 py-0.5 rounded-full border border-cyan-500/40">
                            🇮🇩 Hanya Pelabuhan Indonesia
                        </span>
                    </div>
                    <select name="origin_location_id" required class="w-full text-xs p-3 bg-slate-800/90 border border-slate-700 rounded-xl font-medium text-white focus:outline-none focus:ring-2 focus:ring-cyan-400">
                        <option value="" class="bg-slate-900 text-white">{{ __('cargo.select_origin') }}</option>
                        @foreach ($originLocations as $loc)
                            <option value="{{ $loc->id }}" {{ old('origin_location_id') == $loc->id ? 'selected' : '' }} class="bg-slate-900 text-white">
                                {{ $loc->city }} — {{ $loc->name }} ({{ $loc->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-cyan-200">{{ __('cargo.dest_label') }} <span class="text-rose-400">*</span></label>
                        <span class="text-[10px] font-bold text-amber-300 bg-amber-950 px-2.5 py-0.5 rounded-full border border-amber-500/40">
                            🌏 Domestik & ASEAN
                        </span>
                    </div>
                    <select name="destination_location_id" required class="w-full text-xs p-3 bg-slate-800/90 border border-slate-700 rounded-xl font-medium text-white focus:outline-none focus:ring-2 focus:ring-cyan-400">
                        <option value="" class="bg-slate-900 text-white">{{ __('cargo.select_dest') }}</option>
                        @foreach ($destinationLocations as $loc)
                            <option value="{{ $loc->id }}" {{ old('destination_location_id') == $loc->id ? 'selected' : '' }} class="bg-slate-900 text-white">
                                {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }}) - {{ $loc->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Cargo Metrics -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-3 border-t border-slate-700/80">
                <div class="sm:col-span-1">
                    <label class="block text-xs font-bold text-cyan-200 mb-1.5">{{ __('cargo.commodity_label') }} <span class="text-rose-400">*</span></label>
                    <input type="text" name="cargo_type" required value="{{ old('cargo_type') }}" placeholder="e.g. Semiconductor Chips"
                        class="w-full text-xs p-3 bg-slate-800/90 border border-slate-700 rounded-xl text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400 shadow-inner">
                </div>

                <div>
                    <label class="block text-xs font-bold text-cyan-200 mb-1.5">{{ __('cargo.weight_label') }} <span class="text-rose-400">*</span></label>
                    <input type="number" step="0.01" name="weight_kg" required value="{{ old('weight_kg') }}" placeholder="15000.00"
                        class="w-full text-xs p-3 bg-slate-800/90 border border-slate-700 rounded-xl text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400 shadow-inner">
                </div>

                <div>
                    <label class="block text-xs font-bold text-cyan-200 mb-1.5">{{ __('cargo.volume_label') }}</label>
                    <input type="number" step="0.01" name="volume_cbm" value="{{ old('volume_cbm') }}" placeholder="55.00"
                        class="w-full text-xs p-3 bg-slate-800/90 border border-slate-700 rounded-xl text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400 shadow-inner">
                </div>
            </div>

            <!-- Schedules -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-700/80">
                <div>
                    <label class="block text-xs font-bold text-cyan-200 mb-1.5">{{ __('cargo.departure_label') }} <span class="text-rose-400">*</span></label>
                    <input type="datetime-local" name="expected_departure" required value="{{ old('expected_departure', now()->format('Y-m-d\TH:i')) }}"
                        class="w-full text-xs p-3 bg-slate-800/90 border border-slate-700 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 shadow-inner">
                </div>

                <div>
                    <label class="block text-xs font-bold text-cyan-200 mb-1.5">{{ __('cargo.arrival_label') }} <span class="text-rose-400">*</span></label>
                    <input type="datetime-local" name="expected_arrival" required value="{{ old('expected_arrival', now()->addDays(21)->format('Y-m-d\TH:i')) }}"
                        class="w-full text-xs p-3 bg-slate-800/90 border border-slate-700 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 shadow-inner">
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 px-4 py-2">
                    {{ __('cargo.cancel_btn') }}
                </a>
                <button type="submit" class="bg-marine-600 hover:bg-marine-700 text-white font-semibold text-xs px-6 py-2.5 rounded-lg shadow-sm transition-colors">
                    {{ __('cargo.register_shipment') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
