@extends('layouts.app')

@section('title', __('cargo.finance_title') . ' - CargoTrace')

@section('content')
<div class="space-y-6">
    <!-- Page Header with Dark Glassmorphism -->
    <div class="bg-slate-900/80 backdrop-blur-xl p-6 rounded-2xl border-2 border-cyan-500/40 shadow-2xl flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-400/40">
                    <i class="fa-solid fa-file-invoice-dollar mr-1"></i> Modul Keuangan & Kas Masuk
                </span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-purple-900/60 text-purple-300 border border-purple-500/40">
                    Khusus Administrator
                </span>
            </div>
            <h1 class="text-2xl font-black text-white tracking-tight border-b-2 border-emerald-400/80 pb-1 inline-block drop-shadow">
                {{ __('cargo.finance_title') }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1.5">
                {{ __('cargo.finance_subtitle') }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('operator.queue') }}" class="px-3.5 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-black transition-colors flex items-center gap-1.5 shadow-md border border-amber-300">
                <i class="fa-solid fa-truck-fast"></i>
                <span>Antrean Jemput Armada</span>
            </a>
            <a href="{{ route('audit_logs.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-800/90 hover:bg-slate-700 text-slate-200 text-xs font-bold border border-slate-700 transition-colors flex items-center gap-1.5 shadow-md">
                <i class="fa-solid fa-clipboard-check text-cyan-400"></i>
                <span>Audit Log</span>
            </a>
        </div>
    </div>

    <!-- Financial KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Total Kas Masuk Keseluruhan -->
        <div class="bg-slate-900/80 backdrop-blur-xl p-5 rounded-2xl border-2 border-cyan-500/40 shadow-2xl flex flex-col justify-between hover:border-emerald-400/70 transition-colors">
            <div class="flex items-center justify-between pb-3 border-b border-slate-700/80">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-300">Total Kas Masuk (Semua Fase)</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 flex items-center justify-center text-sm shadow-md">
                    <i class="fa-solid fa-vault"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-black text-emerald-300 tracking-tight drop-shadow">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-300 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>Akumulasi dana riil terbayar</span>
                </div>
            </div>
        </div>

        <!-- 2. Pemasukan Fase 1 (Penjemputan Armada) -->
        <div class="bg-slate-900/80 backdrop-blur-xl p-5 rounded-2xl border-2 border-cyan-500/40 shadow-2xl flex flex-col justify-between hover:border-cyan-400/70 transition-colors">
            <div class="flex items-center justify-between pb-3 border-b border-slate-700/80">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-300">Pemasukan Fase 1 (Jemput)</span>
                <div class="w-9 h-9 rounded-xl bg-cyan-500/20 text-cyan-300 border border-cyan-400/30 flex items-center justify-center text-sm shadow-md">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-black text-cyan-300 tracking-tight drop-shadow">
                    Rp {{ number_format($totalPhase1, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-300 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-road text-cyan-400"></i>
                    <span>Tarif jarak armada @ Rp 1.500/km</span>
                </div>
            </div>
        </div>

        <!-- 3. Pemasukan Fase 2 (Pelayaran Kapal Internasional) -->
        <div class="bg-slate-900/80 backdrop-blur-xl p-5 rounded-2xl border-2 border-cyan-500/40 shadow-2xl flex flex-col justify-between hover:border-indigo-400/70 transition-colors">
            <div class="flex items-center justify-between pb-3 border-b border-slate-700/80">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-300">Pemasukan Fase 2 (Kapal Laut)</span>
                <div class="w-9 h-9 rounded-xl bg-indigo-500/20 text-indigo-300 border border-indigo-400/30 flex items-center justify-center text-sm shadow-md">
                    <i class="fa-solid fa-ship"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-black text-indigo-300 tracking-tight drop-shadow">
                    Rp {{ number_format($totalPhase2, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-300 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-anchor text-indigo-400"></i>
                    <span>Freight laut samudra ke luar negeri</span>
                </div>
            </div>
        </div>

        <!-- 4. Total Transaksi Berbayar -->
        <div class="bg-slate-900/80 backdrop-blur-xl p-5 rounded-2xl border-2 border-cyan-500/40 shadow-2xl flex flex-col justify-between hover:border-purple-400/70 transition-colors">
            <div class="flex items-center justify-between pb-3 border-b border-slate-700/80">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-300">Total Transaksi Lunas</span>
                <div class="w-9 h-9 rounded-xl bg-purple-500/20 text-purple-300 border border-purple-400/30 flex items-center justify-center text-sm shadow-md">
                    <i class="fa-solid fa-receipt"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-black text-purple-300 tracking-tight drop-shadow">
                    {{ $shipments->total() }} <span class="text-sm font-semibold text-slate-400">Order</span>
                </div>
                <div class="text-[11px] text-slate-300 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-clock-rotate-left text-purple-400"></i>
                    <span>Tercatat di pembukuan kas</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-slate-900/80 backdrop-blur-xl p-5 rounded-2xl border-2 border-cyan-500/40 shadow-2xl">
        <form action="{{ route('admin.finance') }}" method="GET" class="flex flex-wrap items-end gap-3 text-xs">
            <!-- Start Date -->
            <div>
                <label class="block text-cyan-200 font-bold mb-1.5">Dari Tanggal:</label>
                <input type="date" name="start_date" value="{{ $startDate ?? '' }}" 
                    class="p-2.5 rounded-xl border border-slate-700 text-white bg-slate-800/90 focus:outline-none focus:ring-2 focus:ring-cyan-400 shadow-inner">
            </div>

            <!-- End Date -->
            <div>
                <label class="block text-cyan-200 font-bold mb-1.5">Sampai Tanggal:</label>
                <input type="date" name="end_date" value="{{ $endDate ?? '' }}" 
                    class="p-2.5 rounded-xl border border-slate-700 text-white bg-slate-800/90 focus:outline-none focus:ring-2 focus:ring-cyan-400 shadow-inner">
            </div>

            <!-- Phase Filter -->
            <div>
                <label class="block text-cyan-200 font-bold mb-1.5">Filter Kategori Fase:</label>
                <select name="phase" class="p-2.5 rounded-xl border border-slate-700 text-white bg-slate-800/90 focus:outline-none focus:ring-2 focus:ring-cyan-400 shadow-inner">
                    <option value="ALL" class="bg-slate-900 text-white" {{ ($phaseFilter ?? 'ALL') === 'ALL' ? 'selected' : '' }}>Semua Pemasukan</option>
                    <option value="PHASE1" class="bg-slate-900 text-white" {{ ($phaseFilter ?? '') === 'PHASE1' ? 'selected' : '' }}>Fase 1 Saja (Penjemputan)</option>
                    <option value="PHASE2" class="bg-slate-900 text-white" {{ ($phaseFilter ?? '') === 'PHASE2' ? 'selected' : '' }}>Fase 2 Saja (Pelayaran)</option>
                </select>
            </div>

            <button type="submit" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold transition-all shadow-md border border-emerald-400/30 flex items-center gap-1.5">
                <i class="fa-solid fa-filter"></i>
                <span>Terapkan Filter</span>
            </button>

            @if ($startDate || $endDate || ($phaseFilter && $phaseFilter !== 'ALL'))
                <a href="{{ route('admin.finance') }}" class="px-3.5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold transition-colors border border-slate-700">
                    Reset Filter
                </a>
            @endif
        </form>
    </div>

    <!-- Income Ledger Table -->
    <div class="bg-slate-900/80 backdrop-blur-xl rounded-2xl border-2 border-cyan-500/40 shadow-2xl overflow-hidden">
        <div class="px-6 py-4 bg-slate-950/70 border-b border-slate-700/80 flex items-center justify-between">
            <h2 class="text-sm font-black text-cyan-300 tracking-wider uppercase flex items-center gap-2">
                <i class="fa-solid fa-list-check text-cyan-400"></i>
                Tabel Arus Kas & Rincian Uang Masuk
            </h2>
            <span class="text-xs text-slate-300 font-semibold">
                Menampilkan {{ $shipments->count() }} dari {{ $shipments->total() }} catatan pembayaran
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-950/90 text-cyan-200 text-[11px] font-black uppercase tracking-wider border-b border-slate-700/80 select-none">
                        <th class="py-3 px-4 border-r border-slate-700/60">No. Resi & Tanggal</th>
                        <th class="py-3 px-4 border-r border-slate-700/60">Customer & Pengirim</th>
                        <th class="py-3 px-4 border-r border-slate-700/60">Rute Pengiriman Kargo</th>
                        <th class="py-3 px-4 border-r border-slate-700/60 text-right">Fase 1 (Jemput)</th>
                        <th class="py-3 px-4 border-r border-slate-700/60 text-right">Fase 2 (Kapal Laut)</th>
                        <th class="py-3 px-4 border-r border-slate-700/60 text-right">Total Nominal</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-100 divide-y divide-slate-800">
                    @forelse ($shipments as $s)
                        @php
                            $subtotal = 0;
                            if ($s->phase1_paid) $subtotal += $s->phase1_cost;
                            if ($s->phase2_paid) $subtotal += $s->phase2_cost;
                        @endphp
                        <tr class="odd:bg-slate-900/60 even:bg-slate-800/40 hover:bg-cyan-950/50 transition-colors border-b border-slate-800/80">
                            <!-- No Resi & Tanggal -->
                            <td class="py-3.5 px-4 border-r border-slate-800/80">
                                <a href="{{ route('shipments.show', $s->id) }}" class="font-extrabold text-cyan-300 hover:text-cyan-200 font-mono text-xs flex items-center gap-1">
                                    <span>{{ $s->shipment_number }}</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                                </a>
                                <div class="text-[10px] text-slate-400 mt-1">
                                    Order: {{ $s->created_at->format('d M Y H:i') }}
                                </div>
                            </td>

                            <!-- Customer & Pengirim -->
                            <td class="py-3.5 px-4 border-r border-slate-800/80">
                                <div class="font-bold text-white">{{ $s->sender_name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $s->sender_email }}</div>
                                <div class="text-[10px] text-cyan-300 mt-0.5">
                                    <i class="fa-solid fa-box text-cyan-400 mr-1"></i>{{ $s->cargo_type }} ({{ $s->item_quantity }} unit)
                                </div>
                            </td>

                            <!-- Rute Pengiriman Kargo -->
                            <td class="py-3.5 px-4 border-r border-slate-800/80">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-1 font-semibold text-white">
                                        <i class="fa-solid fa-location-dot text-rose-400 text-[10px]"></i>
                                        <span class="text-cyan-200">{{ $s->sender_city }}</span>
                                        <i class="fa-solid fa-arrow-right text-[10px] text-slate-400"></i>
                                        <span class="text-amber-300">{{ $s->closest_port_name ?? 'Pelabuhan Terdekat' }}</span>
                                    </div>
                                    <div class="text-[11px] text-indigo-300 font-medium flex items-center gap-1">
                                        <i class="fa-solid fa-anchor text-[10px]"></i>
                                        <span>{{ $s->destinationLocation?->name ?? 'Tujuan Luar Negeri' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Nominal Fase 1 -->
                            <td class="py-3.5 px-4 border-r border-slate-800/80 text-right">
                                @if ($s->phase1_paid)
                                    <div class="font-black text-cyan-300">
                                        Rp {{ number_format($s->phase1_cost, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[10px] text-emerald-400 font-bold flex items-center justify-end gap-1">
                                        <i class="fa-solid fa-circle-check"></i> Lunas
                                    </div>
                                @else
                                    <span class="text-slate-500 font-medium">-</span>
                                @endif
                            </td>

                            <!-- Nominal Fase 2 -->
                            <td class="py-3.5 px-4 border-r border-slate-800/80 text-right">
                                @if ($s->phase2_paid)
                                    <div class="font-black text-indigo-300">
                                        Rp {{ number_format($s->phase2_cost, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[10px] text-emerald-400 font-bold flex items-center justify-end gap-1">
                                        <i class="fa-solid fa-circle-check"></i> Lunas
                                    </div>
                                @else
                                    <span class="text-slate-500 font-medium">-</span>
                                @endif
                            </td>

                            <!-- Subtotal Kas Riil -->
                            <td class="py-3.5 px-4 border-r border-slate-800/80 text-right">
                                <div class="font-black text-emerald-300 text-sm">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </div>
                                <div class="text-[10px] text-slate-400">
                                    {{ $s->payment_method ?? 'Transfer Bank / Gateway' }}
                                </div>
                            </td>

                            <!-- Aksi -->
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('shipments.show', $s->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-cyan-600/30 hover:bg-cyan-500/50 text-cyan-200 hover:text-white border border-cyan-400/50 font-bold text-xs transition-colors shadow-sm">
                                    <i class="fa-solid fa-receipt text-[10px]"></i>
                                    <span>Bukti & Resi</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 bg-slate-900/50">
                                <i class="fa-solid fa-file-invoice text-3xl mb-2 text-slate-500 block"></i>
                                <span class="font-bold text-sm text-slate-400">Tidak ada riwayat kas masuk pada periode filter ini.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($shipments->hasPages())
            <div class="p-4 border-t border-slate-700/80 bg-slate-950/70">
                {{ $shipments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection