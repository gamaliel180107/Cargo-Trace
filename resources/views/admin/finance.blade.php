@extends('layouts.app')

@section('title', __('cargo.finance_title') . ' - CargoTrace')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white p-6 rounded-xl border-2 border-slate-300 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300">
                    <i class="fa-solid fa-file-invoice-dollar mr-1"></i> Modul Keuangan & Kas Masuk
                </span>
                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-purple-100 text-purple-800 border border-purple-300">
                    Khusus Administrator
                </span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight border-b-2 border-emerald-500 pb-1 inline-block">
                {{ __('cargo.finance_title') }}
            </h1>
            <p class="text-sm text-slate-600 mt-1">
                {{ __('cargo.finance_subtitle') }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('operator.queue') }}" class="px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-900 text-xs font-bold transition-colors flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-truck-fast"></i>
                <span>Antrean Jemput Armada</span>
            </a>
            <a href="{{ route('audit_logs.index') }}" class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold border border-slate-300 transition-colors flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-clipboard-check text-slate-500"></i>
                <span>Audit Log</span>
            </a>
        </div>
    </div>

    <!-- Financial KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Total Kas Masuk Keseluruhan -->
        <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm flex flex-col justify-between hover:border-emerald-400 transition-colors">
            <div class="flex items-center justify-between pb-3 border-b-2 border-slate-200">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-600">Total Kas Masuk (Semua Fase)</span>
                <div class="w-9 h-9 rounded-lg bg-emerald-500/10 text-emerald-600 border border-emerald-500/20 flex items-center justify-center text-sm shadow-inner">
                    <i class="fa-solid fa-vault"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-black text-emerald-700 tracking-tight">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-circle-check text-emerald-500"></i>
                    <span>Akumulasi dana riil terbayar</span>
                </div>
            </div>
        </div>

        <!-- 2. Pemasukan Fase 1 (Penjemputan Armada) -->
        <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm flex flex-col justify-between hover:border-cyan-400 transition-colors">
            <div class="flex items-center justify-between pb-3 border-b-2 border-slate-200">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-600">Pemasukan Fase 1 (Jemput)</span>
                <div class="w-9 h-9 rounded-lg bg-cyan-500/10 text-cyan-600 border border-cyan-500/20 flex items-center justify-center text-sm shadow-inner">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-black text-cyan-700 tracking-tight">
                    Rp {{ number_format($totalPhase1, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-road text-cyan-500"></i>
                    <span>Tarif jarak armada @ Rp 1.500/km</span>
                </div>
            </div>
        </div>

        <!-- 3. Pemasukan Fase 2 (Pelayaran Kapal Internasional) -->
        <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm flex flex-col justify-between hover:border-indigo-400 transition-colors">
            <div class="flex items-center justify-between pb-3 border-b-2 border-slate-200">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-600">Pemasukan Fase 2 (Kapal Laut)</span>
                <div class="w-9 h-9 rounded-lg bg-indigo-500/10 text-indigo-600 border border-indigo-500/20 flex items-center justify-center text-sm shadow-inner">
                    <i class="fa-solid fa-ship"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-black text-indigo-700 tracking-tight">
                    Rp {{ number_format($totalPhase2, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-anchor text-indigo-500"></i>
                    <span>Freight laut samudra ke luar negeri</span>
                </div>
            </div>
        </div>

        <!-- 4. Total Transaksi Berbayar -->
        <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm flex flex-col justify-between hover:border-purple-400 transition-colors">
            <div class="flex items-center justify-between pb-3 border-b-2 border-slate-200">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-600">Total Transaksi Lunas</span>
                <div class="w-9 h-9 rounded-lg bg-purple-500/10 text-purple-600 border border-purple-500/20 flex items-center justify-center text-sm shadow-inner">
                    <i class="fa-solid fa-receipt"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-black text-purple-700 tracking-tight">
                    {{ $shipments->total() }} <span class="text-sm font-semibold text-slate-500">Order</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-clock-rotate-left text-purple-500"></i>
                    <span>Tercatat di pembukuan kas</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-sm">
        <form action="{{ route('admin.finance') }}" method="GET" class="flex flex-wrap items-end gap-3 text-xs">
            <!-- Start Date -->
            <div>
                <label class="block text-slate-700 font-bold mb-1">Dari Tanggal:</label>
                <input type="date" name="start_date" value="{{ $startDate ?? '' }}" 
                    class="p-2 rounded-lg border border-slate-300 text-slate-800 bg-slate-50/50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <!-- End Date -->
            <div>
                <label class="block text-slate-700 font-bold mb-1">Sampai Tanggal:</label>
                <input type="date" name="end_date" value="{{ $endDate ?? '' }}" 
                    class="p-2 rounded-lg border border-slate-300 text-slate-800 bg-slate-50/50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <!-- Phase Filter -->
            <div>
                <label class="block text-slate-700 font-bold mb-1">Filter Kategori Fase:</label>
                <select name="phase" class="p-2 rounded-lg border border-slate-300 text-slate-800 bg-slate-50/50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="ALL" {{ ($phaseFilter ?? 'ALL') === 'ALL' ? 'selected' : '' }}>Semua Pemasukan</option>
                    <option value="PHASE1" {{ ($phaseFilter ?? '') === 'PHASE1' ? 'selected' : '' }}>Fase 1 Saja (Penjemputan)</option>
                    <option value="PHASE2" {{ ($phaseFilter ?? '') === 'PHASE2' ? 'selected' : '' }}>Fase 2 Saja (Pelayaran)</option>
                </select>
            </div>

            <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold transition-colors shadow-sm flex items-center gap-1.5">
                <i class="fa-solid fa-filter"></i>
                <span>Terapkan Filter</span>
            </button>

            @if ($startDate || $endDate || ($phaseFilter && $phaseFilter !== 'ALL'))
                <a href="{{ route('admin.finance') }}" class="px-3.5 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold transition-colors">
                    Reset Filter
                </a>
            @endif
        </form>
    </div>

    <!-- Income Ledger Table -->
    <div class="bg-white rounded-xl border-2 border-slate-300 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-slate-100 border-b-2 border-slate-300 flex items-center justify-between">
            <h2 class="text-sm font-black text-slate-800 tracking-wider uppercase flex items-center gap-2">
                <i class="fa-solid fa-list-check text-emerald-600"></i>
                Tabel Arus Kas & Rincian Uang Masuk
            </h2>
            <span class="text-xs text-slate-500 font-semibold">
                Menampilkan {{ $shipments->count() }} dari {{ $shipments->total() }} catatan pembayaran
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-200/90 text-slate-800 text-[11px] font-black uppercase tracking-wider border-b-2 border-slate-300 select-none">
                        <th class="py-3 px-4 border-r border-slate-300">No. Resi & Tanggal</th>
                        <th class="py-3 px-4 border-r border-slate-300">Customer & Pengirim</th>
                        <th class="py-3 px-4 border-r border-slate-300">Rute Pengiriman Kargo</th>
                        <th class="py-3 px-4 border-r border-slate-300 text-right">Fase 1 (Jemput)</th>
                        <th class="py-3 px-4 border-r border-slate-300 text-right">Fase 2 (Kapal Laut)</th>
                        <th class="py-3 px-4 border-r border-slate-300 text-right">Total Nominal</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 divide-y-2 divide-slate-200">
                    @forelse ($shipments as $s)
                        @php
                            $subtotal = 0;
                            if ($s->phase1_paid) $subtotal += $s->phase1_cost;
                            if ($s->phase2_paid) $subtotal += $s->phase2_cost;
                        @endphp
                        <tr class="odd:bg-white even:bg-slate-50/80 hover:bg-emerald-50/50 transition-colors border-b-2 border-slate-200">
                            <!-- No Resi & Tanggal -->
                            <td class="py-3.5 px-4 border-r border-slate-300">
                                <a href="{{ route('shipments.show', $s->id) }}" class="font-extrabold text-cyan-700 hover:text-cyan-800 font-mono text-xs flex items-center gap-1">
                                    <span>{{ $s->shipment_number }}</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                                </a>
                                <div class="text-[10px] text-slate-400 mt-1">
                                    Order: {{ $s->created_at->format('d M Y H:i') }}
                                </div>
                            </td>

                            <!-- Customer & Pengirim -->
                            <td class="py-3.5 px-4 border-r border-slate-300">
                                <div class="font-bold text-slate-900">{{ $s->sender_name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $s->sender_email }}</div>
                                <div class="text-[10px] text-slate-600 mt-0.5">
                                    <i class="fa-solid fa-box text-slate-400 mr-1"></i>{{ $s->cargo_type }} ({{ $s->item_quantity }} unit)
                                </div>
                            </td>

                            <!-- Rute Pengiriman Kargo -->
                            <td class="py-3.5 px-4 border-r border-slate-300">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-1 font-semibold text-slate-800">
                                        <i class="fa-solid fa-location-dot text-rose-500 text-[10px]"></i>
                                        <span>{{ $s->sender_city }}</span>
                                        <i class="fa-solid fa-arrow-right text-[10px] text-slate-400"></i>
                                        <span class="text-cyan-800">{{ $s->closest_port_name ?? 'Pelabuhan Terdekat' }}</span>
                                    </div>
                                    <div class="text-[11px] text-indigo-700 font-medium flex items-center gap-1">
                                        <i class="fa-solid fa-anchor text-[10px]"></i>
                                        <span>Tujuan: {{ $s->destinationLocation?->name ?? 'Pelabuhan Eropa' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Fase 1 (Jemput) -->
                            <td class="py-3.5 px-4 border-r border-slate-300 text-right">
                                @if ($s->phase1_paid)
                                    <div class="font-extrabold text-slate-900">
                                        Rp {{ number_format($s->phase1_cost, 0, ',', '.') }}
                                    </div>
                                    <span class="inline-block mt-0.5 px-1.5 py-0.2 rounded text-[9px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        LUNAS ({{ $s->phase1_paid_at ? \Carbon\Carbon::parse($s->phase1_paid_at)->format('d/m H:i') : 'OK' }})
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">Belum Bayar</span>
                                @endif
                            </td>

                            <!-- Fase 2 (Kapal Laut) -->
                            <td class="py-3.5 px-4 border-r border-slate-300 text-right">
                                @if ($s->is_international)
                                    @if ($s->phase2_paid)
                                        <div class="font-extrabold text-slate-900">
                                            Rp {{ number_format($s->phase2_cost, 0, ',', '.') }}
                                        </div>
                                        <span class="inline-block mt-0.5 px-1.5 py-0.2 rounded text-[9px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                            LUNAS ({{ $s->phase2_paid_at ? \Carbon\Carbon::parse($s->phase2_paid_at)->format('d/m H:i') : 'OK' }})
                                        </span>
                                    @else
                                        <span class="text-rose-500 font-medium">Belum Bayar</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">- Domestik -</span>
                                @endif
                            </td>

                            <!-- Total Nominal -->
                            <td class="py-3.5 px-4 border-r border-slate-300 text-right">
                                <div class="font-black text-emerald-700 text-sm">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </div>
                                <span class="text-[9px] text-slate-400 font-semibold block">Diterima Kas</span>
                            </td>

                            <!-- Aksi -->
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('shipments.show', $s->id) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs border border-slate-300 inline-flex items-center gap-1 transition-colors">
                                    <i class="fa-solid fa-receipt text-[10px]"></i>
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-500">
                                <div class="max-w-xs mx-auto space-y-2">
                                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center mx-auto text-slate-400 text-xl">
                                        <i class="fa-solid fa-file-invoice"></i>
                                    </div>
                                    <div class="font-bold text-slate-700 text-sm">Tidak Ada Transaksi Kas Masuk</div>
                                    <p class="text-xs text-slate-400">Belum ada pembayaran pengiriman yang masuk sesuai filter periode yang dipilih.</p>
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
@endsection