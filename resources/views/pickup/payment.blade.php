@extends('layouts.app')

@section('title', __('cargo.payment_title') . ' - CargoTrace')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Header Block with Dark Glassmorphism -->
    <div class="bg-slate-900/80 backdrop-blur-xl p-5 sm:p-6 rounded-2xl border-2 border-cyan-500/40 shadow-2xl">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-cyan-500/30">
            <div>
                <nav class="flex items-center space-x-2 text-xs font-semibold text-slate-400 mb-1.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-cyan-300 transition-colors">{{ __('cargo.nav_dashboard') }}</a>
                    <span>&rsaquo;</span>
                    <a href="{{ route('pickup.create') }}" class="hover:text-cyan-300 transition-colors">{{ __('cargo.nav_pickup') }}</a>
                    <span>&rsaquo;</span>
                    <span class="text-cyan-300 font-bold">{{ __('cargo.payment_title') }}</span>
                </nav>
                <h1 class="text-2xl font-black text-white tracking-tight flex items-center gap-2.5 drop-shadow">
                    <i class="fa-solid fa-receipt text-cyan-400"></i>
                    <span>{{ __('cargo.payment_title') }}</span>
                </h1>
                <p class="text-xs text-slate-300 mt-1 font-medium">
                    {{ __('cargo.payment_subtitle') }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('tracking.index', ['number' => $shipment->shipment_number]) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-cyan-400/50 bg-cyan-950/70 text-xs font-bold text-cyan-200 hover:bg-cyan-900/80 transition-colors shadow-md">
                    <i class="fa-solid fa-location-crosshairs text-cyan-400"></i> {{ __('cargo.nav_tracking') }}
                </a>
                <a href="{{ route('shipments.show', $shipment->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-700 bg-slate-800 text-xs font-bold text-slate-200 hover:bg-slate-700 transition-colors shadow-md">
                    <i class="fa-solid fa-eye text-cyan-400"></i> Detail Resi
                </a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs flex items-center gap-2.5 shadow-sm">
            <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('info'))
        <div class="p-4 rounded-xl bg-blue-50 border border-blue-300 text-blue-800 text-xs flex items-center gap-2.5 shadow-sm">
            <i class="fa-solid fa-circle-info text-blue-600 text-base"></i>
            <span class="font-bold">{{ session('info') }}</span>
        </div>
    @endif

    <!-- Shipment Overview Card -->
    <div class="bg-white rounded-xl shadow-sm border-2 border-slate-300 overflow-hidden">
        <div class="px-5 py-3.5 bg-slate-100 border-b-2 border-slate-300 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">No. Resi Pengiriman:</span>
                <span class="font-mono text-sm font-black text-cyan-800 bg-cyan-50 px-2 py-0.5 rounded border border-cyan-300">
                    {{ $shipment->shipment_number }}
                </span>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="text-slate-600 font-bold">Status Armada:</span>
                <span class="font-extrabold px-2.5 py-1 rounded-full text-[11px] 
                    {{ $shipment->phase1_paid ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-800 border border-amber-300' }}">
                    {{ str_replace('_', ' ', $shipment->pickup_status) }}
                </span>
            </div>
        </div>

        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs border-b border-slate-200">
            <div class="pb-2">
                <div class="text-slate-400 font-bold uppercase tracking-wider text-[10px] mb-0.5">Pengirim</div>
                <div class="font-bold text-slate-800">{{ $shipment->sender_name ?? $shipment->customer->name }}</div>
                <div class="text-slate-500 text-[11px]">{{ $shipment->sender_email ?? $shipment->customer->email }}</div>
            </div>
            <div class="pb-2">
                <div class="text-slate-400 font-bold uppercase tracking-wider text-[10px] mb-0.5">Kota Asal / Penjemputan</div>
                <div class="font-bold text-slate-800">{{ $shipment->sender_city ?? $shipment->originLocation->city }}</div>
                <div class="text-slate-500 text-[11px]">{{ $shipment->originLocation->name }}</div>
            </div>
            <div class="pb-2">
                <div class="text-slate-400 font-bold uppercase tracking-wider text-[10px] mb-0.5">Muatan & Kuantitas</div>
                <div class="font-bold text-slate-800">{{ $shipment->cargo_type }}</div>
                <div class="text-slate-500 text-[11px]">{{ $shipment->item_quantity ?? 1 }} Unit • {{ number_format($shipment->weight_kg, 1) }} kg</div>
            </div>
            <div class="pb-2">
                <div class="text-slate-400 font-bold uppercase tracking-wider text-[10px] mb-0.5">Tujuan Akhir</div>
                <div class="font-bold text-slate-800">{{ $shipment->destinationLocation->city }}, {{ $shipment->destinationLocation->country }}</div>
                <div class="text-[11px] font-semibold text-cyan-600">
                    {{ $shipment->is_international ? 'Luar Negeri (Internasional)' : 'Domestik' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Phases Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Phase 1 Card: Mobil Penjemput -->
        <div class="bg-white rounded-xl shadow-sm border-2 {{ $shipment->phase1_paid ? 'border-emerald-400 ring-2 ring-emerald-50' : 'border-slate-300' }} overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-4 {{ $shipment->phase1_paid ? 'bg-emerald-50/80 border-b-2 border-emerald-300' : 'bg-slate-100 border-b-2 border-slate-300' }} flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg {{ $shipment->phase1_paid ? 'bg-emerald-600 text-white' : 'bg-cyan-600 text-white' }} flex items-center justify-center font-bold text-xs">
                            <i class="fa-solid fa-truck"></i>
                        </div>
                        <div>
                            <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider">{{ __('cargo.phase1_header') }}</h3>
                            <span class="text-[11px] text-slate-500">Penjemputan Alamat Pelanggan</span>
                        </div>
                    </div>
                    @if ($shipment->phase1_paid)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1">
                            <i class="fa-solid fa-check"></i> {{ __('cargo.payment_paid_badge') }}
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 border border-amber-300">
                            {{ __('cargo.payment_unpaid_badge') }}
                        </span>
                    @endif
                </div>

                <div class="p-5 space-y-4 text-xs">
                    <p class="text-slate-600">
                        {{ __('cargo.phase1_desc') }}
                    </p>

                    <div class="border border-slate-200 rounded-lg p-3 space-y-2 bg-slate-50/50">
                        <div class="flex justify-between items-center text-slate-600">
                            <span>Jarak Penjemputan:</span>
                            <span class="font-bold text-slate-800">{{ number_format($shipment->distance_km, 1) }} KM</span>
                        </div>
                        <div class="flex justify-between items-center text-slate-600">
                            <span>Tarif per KM:</span>
                            <span class="font-bold text-slate-800">Rp 1.500 / km</span>
                        </div>
                        <div class="pt-2 border-t border-slate-200 flex justify-between items-center font-bold">
                            <span class="text-slate-800">Total Biaya Fase 1:</span>
                            <span class="text-base font-black text-cyan-700">Rp {{ number_format($shipment->phase1_cost, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    @if ($shipment->phase1_paid)
                        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 space-y-1">
                            <div class="font-bold flex items-center gap-1.5 text-xs">
                                <i class="fa-solid fa-circle-check text-emerald-600"></i> Pembayaran Fase 1 Lunas!
                            </div>
                            <div class="text-[11px] text-emerald-700">
                                Dibayar pada: {{ $shipment->phase1_paid_at ? $shipment->phase1_paid_at->format('d M Y, H:i') : 'Terkonfirmasi' }}.
                            </div>
                            <div class="text-[11px] text-slate-600 pt-1 border-t border-emerald-200">
                                @if ($shipment->pickup_status === 'COURIER_DISPATCHED')
                                    <span class="font-bold text-cyan-700 flex items-center gap-1">
                                        <i class="fa-solid fa-truck-fast animate-bounce"></i> Mobil kurir sedang dalam perjalanan ke alamat Anda!
                                    </span>
                                @elseif (in_array($shipment->pickup_status, ['ARRIVED_AT_HUB', 'WAITING_PHASE2_PAYMENT', 'INTERNATIONAL_IN_TRANSIT']))
                                    <span class="font-semibold text-emerald-700">
                                        Paket telah berhasil dijemput dan tiba di Hub Logistik.
                                    </span>
                                @else
                                    <span class="text-slate-500">
                                        Pesanan telah masuk ke antrean armada Operator & Admin untuk segera diberangkatkan.
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="p-5 pt-0">
                @if (!$shipment->phase1_paid)
                    <form action="{{ route('pickup.payPhase1', $shipment->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-cyan-600 hover:bg-cyan-500 active:bg-cyan-700 text-white font-bold text-xs shadow-md hover:shadow-cyan-500/25 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-credit-card"></i>
                            <span>{{ __('cargo.pay_phase1_btn') }} (Rp {{ number_format($shipment->phase1_cost, 0, ',', '.') }})</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Phase 2 Card: Kapal Kargo Laut Internasional -->
        <div class="bg-white rounded-xl shadow-sm border-2 {{ $shipment->phase2_paid ? 'border-emerald-400 ring-2 ring-emerald-50' : 'border-slate-300' }} overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-4 {{ $shipment->phase2_paid ? 'bg-emerald-50/80 border-b-2 border-emerald-300' : 'bg-slate-100 border-b-2 border-slate-300' }} flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg {{ $shipment->phase2_paid ? 'bg-emerald-600 text-white' : 'bg-indigo-600 text-white' }} flex items-center justify-center font-bold text-xs">
                            <i class="fa-solid fa-ship"></i>
                        </div>
                        <div>
                            <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider">{{ __('cargo.phase2_header') }}</h3>
                            <span class="text-[11px] text-slate-500">Pengiriman Laut Asia Tenggara &rarr; Eropa</span>
                        </div>
                    </div>
                    @if ($shipment->is_international)
                        @if ($shipment->phase2_paid)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1">
                                <i class="fa-solid fa-check"></i> {{ __('cargo.payment_paid_badge') }}
                            </span>
                        @elseif ($shipment->pickup_status === 'WAITING_PHASE2_PAYMENT')
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 border border-amber-300 animate-pulse">
                                SIAP DIBAYAR
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-200 text-slate-700 border border-slate-300">
                                MENUNGGU TIBA DI HUB
                            </span>
                        @endif
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                            TIDAK PERLU (DOMESTIK)
                        </span>
                    @endif
                </div>

                <div class="p-5 space-y-4 text-xs">
                    <p class="text-slate-600">
                        {{ __('cargo.phase2_desc') }}
                    </p>

                    @if ($shipment->is_international)
                        <div class="border border-slate-200 rounded-lg p-3 space-y-2.5 bg-slate-50/70">
                            <div class="flex justify-between items-center text-slate-600">
                                <span>Ekspedisi Pelayaran:</span>
                                <span class="font-bold text-slate-800">{{ $shipment->carrier->name ?? 'A.P. Moller - Maersk' }}</span>
                            </div>
                            <div class="flex justify-between items-start text-slate-600">
                                <span>Pelabuhan Keberangkatan:</span>
                                <span class="font-bold text-slate-800 text-right">{{ $shipment->closest_port_name ?? ($shipment->originLocation->name ?? 'Pelabuhan Asal') }}</span>
                            </div>
                            <div class="flex justify-between items-start text-slate-600">
                                <span>Pelabuhan / Kota Tujuan:</span>
                                <span class="font-bold text-slate-800 text-right">{{ $shipment->destinationLocation->name }} ({{ $shipment->destinationLocation->city }}, {{ $shipment->destinationLocation->country }})</span>
                            </div>
                            <div class="flex justify-between items-center text-slate-600 pt-1 border-t border-slate-200/80">
                                <span>Berat Muatan Kargo:</span>
                                <span class="font-bold text-slate-800">{{ number_format($shipment->weight_kg, 1) }} kg</span>
                            </div>
                            <div class="pt-2 border-t border-slate-200 flex justify-between items-center font-bold">
                                <div>
                                    <span class="text-slate-800 block">Total Ongkir Maritim Fase 2:</span>
                                    <span class="text-[10px] text-slate-400 font-normal">Disesuaikan rute & jarak pelabuhan tujuan</span>
                                </div>
                                <span class="text-base font-black text-indigo-700">Rp {{ number_format($shipment->phase2_cost, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        @if ($shipment->phase2_paid)
                            <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 space-y-1">
                                <div class="font-bold flex items-center gap-1.5 text-xs">
                                    <i class="fa-solid fa-anchor text-emerald-600"></i> Kapal Kargo Resmi Berlayar!
                                </div>
                                <div class="text-[11px] text-emerald-700">
                                    Dibayar pada: {{ $shipment->phase2_paid_at ? $shipment->phase2_paid_at->format('d M Y, H:i') : 'Terkonfirmasi' }}.
                                </div>
                                <div class="text-[11px] text-slate-600 pt-1 border-t border-emerald-200">
                                    Kontainer telah dimuat ke atas kapal kargo dan sedang berlayar menyusuri rute maritim samudra.
                                </div>
                            </div>
                        @elseif ($shipment->pickup_status === 'WAITING_PHASE2_PAYMENT')
                            <div class="p-3 rounded-lg bg-amber-50 border border-amber-300 text-amber-900 text-xs">
                                <div class="font-bold flex items-center gap-1.5">
                                    <i class="fa-solid fa-bell text-amber-600"></i> Tagihan Fase 2 Siap Dibayar!
                                </div>
                                <div class="text-[11px] mt-1 text-amber-800">
                                    Paket Anda telah tiba di Hub Internasional. Silakan klik tombol di bawah untuk melunasi ongkir kapal laut agar pelayaran dapat dimulai.
                                </div>
                            </div>
                        @else
                            <div class="p-3 rounded-lg bg-slate-100 border border-slate-200 text-slate-600 text-xs flex items-center gap-2">
                                <i class="fa-solid fa-clock text-slate-400"></i>
                                <span>Tagihan Fase 2 akan aktif otomatis setelah paket dijemput oleh mobil kurir dan tiba di Hub Logistik.</span>
                            </div>
                        @endif
                    @else
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-slate-600 text-xs">
                            Pengiriman ini didaftarkan untuk wilayah domestik, sehingga tidak memerlukan pembayaran Fase 2.
                        </div>
                    @endif
                </div>
            </div>

            <div class="p-5 pt-0">
                @if ($shipment->is_international && !$shipment->phase2_paid)
                    @if (auth()->check() && auth()->user()->isCustomer() && auth()->id() === $shipment->customer_id)
                        <form action="{{ route('pickup.payPhase2', $shipment->id) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                {{ $shipment->pickup_status !== 'WAITING_PHASE2_PAYMENT' ? 'disabled' : '' }}
                                class="w-full py-2.5 px-4 rounded-xl {{ $shipment->pickup_status === 'WAITING_PHASE2_PAYMENT' ? 'bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 text-white shadow-md hover:shadow-indigo-500/25' : 'bg-slate-200 text-slate-400 cursor-not-allowed' }} font-bold text-xs transition-all flex items-center justify-center gap-2">
                                <i class="fa-solid fa-ship"></i>
                                <span>{{ __('cargo.pay_phase2_btn') }} (Rp {{ number_format($shipment->phase2_cost, 0, ',', '.') }})</span>
                            </button>
                        </form>
                    @else
                        <div class="p-3 rounded-lg bg-slate-100 border border-slate-300 text-slate-600 text-xs flex items-center justify-between">
                            <span class="font-bold flex items-center gap-1.5">
                                <i class="fa-solid fa-lock text-slate-400"></i>
                                Menunggu Pembayaran dari Pelanggan
                            </span>
                            <span class="text-[11px] text-slate-500">Hanya pelanggan terkait yang dapat membayar</span>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
