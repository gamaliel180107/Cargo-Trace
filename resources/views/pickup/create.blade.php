@extends('layouts.app')

@section('title', __('cargo.pickup_title') . ' - CargoTrace')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header Block with Dark Glassmorphism -->
    <div class="bg-slate-900/80 backdrop-blur-xl p-5 sm:p-6 rounded-2xl border-2 border-cyan-500/40 shadow-2xl">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-cyan-500/30">
            <div>
                <nav class="flex items-center space-x-2 text-xs font-semibold text-slate-400 mb-1.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-cyan-300 transition-colors">{{ __('cargo.nav_dashboard') }}</a>
                    <span>&rsaquo;</span>
                    <span class="text-cyan-300 font-bold">{{ __('cargo.nav_pickup') }}</span>
                </nav>
                <h1 class="text-2xl font-black text-white tracking-tight flex items-center gap-2.5 drop-shadow">
                    <i class="fa-solid fa-truck-ramp-box text-cyan-400"></i>
                    <span>{{ __('cargo.pickup_title') }}</span>
                </h1>
                <p class="text-xs text-slate-300 mt-1 font-medium">
                    {{ __('cargo.pickup_subtitle') }}
                </p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-700 bg-slate-800 text-xs font-bold text-slate-200 hover:bg-slate-700 transition-colors shadow-md">
                <i class="fa-solid fa-arrow-left text-cyan-400"></i> {{ __('cargo.nav_dashboard') }}
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-300 text-rose-800 text-xs">
            <div class="font-bold mb-1 flex items-center gap-1.5">
                <i class="fa-solid fa-triangle-exclamation text-rose-600"></i> Mohon lengkapi formulir dengan benar:
            </div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pickup.store') }}" method="POST" id="pickupForm" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf

        <!-- Left 2 Cols: Form Inputs -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Section 1: Biodata Pengirim -->
            <div class="bg-white rounded-xl shadow-sm border-2 border-slate-300 overflow-hidden">
                <div class="px-5 py-3.5 bg-slate-100 border-b-2 border-slate-300 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-cyan-600 text-white font-bold text-xs flex items-center justify-center">1</span>
                    <h2 class="text-xs font-black text-slate-800 uppercase tracking-wider">{{ __('cargo.sender_biodata') }}</h2>
                </div>
                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="sender_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            {{ __('cargo.sender_name') }} <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-user absolute left-3 top-3 text-slate-400 text-xs"></i>
                            <input type="text" name="sender_name" id="sender_name" required
                                value="{{ old('sender_name', auth()->user()->name) }}"
                                placeholder="Contoh: PT Nusantara Global / Budi Santoso"
                                class="w-full pl-8 pr-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 bg-white">
                        </div>
                    </div>

                    <div>
                        <label for="sender_email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            {{ __('cargo.sender_email') }} <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-envelope absolute left-3 top-3 text-slate-400 text-xs"></i>
                            <input type="email" name="sender_email" id="sender_email" required
                                value="{{ old('sender_email', auth()->user()->email) }}"
                                placeholder="Contoh: budi@domain.com"
                                class="w-full pl-8 pr-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 bg-white">
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <label for="sender_city" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                {{ __('cargo.sender_city') }} <span class="text-rose-500">*</span>
                            </label>
                            <div class="flex items-center gap-1.5">
                                <button type="button" onclick="openCityModal()"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold rounded-lg bg-indigo-50 border border-indigo-300 text-indigo-700 hover:bg-indigo-100 hover:text-indigo-800 transition-all shadow-sm">
                                    <i class="fa-solid fa-list-ul text-indigo-600"></i>
                                    <span>📋 Semua Kota Indonesia (38 Provinsi)</span>
                                </button>
                                <button type="button" id="btnAutoDetectGps" onclick="autoDetectLocation()"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold rounded-lg bg-cyan-50 border border-cyan-300 text-cyan-700 hover:bg-cyan-100 hover:text-cyan-800 active:bg-cyan-200 transition-all shadow-sm">
                                    <i class="fa-solid fa-location-crosshairs text-cyan-600" id="gpsIcon"></i>
                                    <span id="gpsStatusText">📍 Deteksi Lokasi (GPS)</span>
                                </button>
                            </div>
                        </div>

                        <!-- Opsi Pemilihan Kota Cepat & Input Manual -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                            <div>
                                <label for="quickOriginSelect" class="block text-[11px] font-bold text-cyan-900 mb-1 flex items-center gap-1">
                                    <i class="fa-solid fa-bolt text-amber-500"></i>
                                    <span>Pilih Otomatis Kota Asal (Dropdown):</span>
                                </label>
                                <select id="quickOriginSelect" onchange="handleQuickSelectCity(this.value)"
                                    class="w-full text-xs font-bold py-2 px-3 border-2 border-cyan-400 rounded-lg bg-cyan-50/60 text-slate-900 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">
                                    <option value="">-- Klik untuk Memilih Kota Asal --</option>
                                    <optgroup label="⚡ Kota Terpopuler & Hub Strategis">
                                        <option value="Medan, Sumatera Utara">Medan, Sumatera Utara (Hub Belawan - 15 KM)</option>
                                        <option value="Jakarta Utara, DKI Jakarta">Jakarta Utara, DKI Jakarta (Hub Tg Priok - 12 KM)</option>
                                        <option value="Jakarta Barat, DKI Jakarta">Jakarta Barat, DKI Jakarta (Hub Tg Priok - 16.5 KM)</option>
                                        <option value="Jakarta Selatan, DKI Jakarta">Jakarta Selatan, DKI Jakarta (Hub Tg Priok - 18 KM)</option>
                                        <option value="Surabaya, Jawa Timur">Surabaya, Jawa Timur (Hub Tg Perak - 14 KM)</option>
                                        <option value="Semarang, Jawa Tengah">Semarang, Jawa Tengah (Hub Tg Emas - 10.5 KM)</option>
                                        <option value="Bandung, Jawa Barat">Bandung, Jawa Barat (Hub Tg Priok - 28 KM)</option>
                                        <option value="Batam, Kepulauan Riau">Batam, Kepulauan Riau (Hub Batu Ampar - 10 KM)</option>
                                        <option value="Makassar, Sulawesi Selatan">Makassar, Sulawesi Selatan (Hub Makassar - 12 KM)</option>
                                        <option value="Denpasar, Bali">Denpasar, Bali (Hub Tg Perak - 14 KM)</option>
                                    </optgroup>
                                    <optgroup label="🏢 Jawa & Banten">
                                        <option value="Tangerang, Banten">Tangerang, Banten (20 KM)</option>
                                        <option value="Bekasi, Jawa Barat">Bekasi, Jawa Barat (22.5 KM)</option>
                                        <option value="Depok, Jawa Barat">Depok, Jawa Barat (24 KM)</option>
                                        <option value="Bogor, Jawa Barat">Bogor, Jawa Barat (26 KM)</option>
                                        <option value="Cirebon, Jawa Barat">Cirebon, Jawa Barat (18 KM)</option>
                                        <option value="Surakarta (Solo), Jawa Tengah">Surakarta (Solo), Jawa Tengah (18 KM)</option>
                                        <option value="Yogyakarta, DI Yogyakarta">Yogyakarta, DI Yogyakarta (20 KM)</option>
                                        <option value="Sidoarjo, Jawa Timur">Sidoarjo, Jawa Timur (19.5 KM)</option>
                                        <option value="Malang, Jawa Timur">Malang, Jawa Timur (25 KM)</option>
                                    </optgroup>
                                    <optgroup label="🌿 Sumatera">
                                        <option value="Banda Aceh, Aceh">Banda Aceh, Aceh (15 KM)</option>
                                        <option value="Binjai, Sumatera Utara">Binjai, Sumatera Utara (18 KM)</option>
                                        <option value="Padang, Sumatera Barat">Padang, Sumatera Barat (12 KM)</option>
                                        <option value="Pekanbaru, Riau">Pekanbaru, Riau (16 KM)</option>
                                        <option value="Palembang, Sumatera Selatan">Palembang, Sumatera Selatan (16 KM)</option>
                                        <option value="Bandar Lampung, Lampung">Bandar Lampung, Lampung (14 KM)</option>
                                    </optgroup>
                                    <optgroup label="🌴 Kalimantan">
                                        <option value="Banjarmasin, Kalimantan Selatan">Banjarmasin, Kalimantan Selatan (12 KM)</option>
                                        <option value="Balikpapan, Kalimantan Timur">Balikpapan, Kalimantan Timur (12 KM)</option>
                                        <option value="Samarinda, Kalimantan Timur">Samarinda, Kalimantan Timur (18 KM)</option>
                                        <option value="Pontianak, Kalimantan Barat">Pontianak, Kalimantan Barat (14 KM)</option>
                                    </optgroup>
                                    <optgroup label="🌊 Sulawesi, Bali & Nusa Tenggara">
                                        <option value="Manado, Sulawesi Utara">Manado, Sulawesi Utara (12 KM)</option>
                                        <option value="Palu, Sulawesi Tengah">Palu, Sulawesi Tengah (14 KM)</option>
                                        <option value="Mataram, Nusa Tenggara Barat">Mataram, Nusa Tenggara Barat (15 KM)</option>
                                        <option value="Kupang, Nusa Tenggara Timur">Kupang, Nusa Tenggara Timur (12 KM)</option>
                                    </optgroup>
                                    <optgroup label="🌅 Maluku & Papua">
                                        <option value="Ambon, Maluku">Ambon, Maluku (12 KM)</option>
                                        <option value="Jayapura, Papua">Jayapura, Papua (14 KM)</option>
                                        <option value="Sorong, Papua Barat Daya">Sorong, Papua Barat Daya (12 KM)</option>
                                        <option value="Timika (Mimika), Papua Tengah">Timika, Papua Tengah (18 KM)</option>
                                    </optgroup>
                                </select>
                            </div>
                            <div>
                                <label for="sender_city" class="block text-[11px] font-bold text-slate-700 mb-1 flex items-center gap-1">
                                    <i class="fa-solid fa-keyboard text-slate-400"></i>
                                    <span>Atau Ketik Manual / Cari Kota Asal:</span>
                                </label>
                                <div class="relative">
                                    <i class="fa-solid fa-location-dot absolute left-3 top-3 text-cyan-600 text-xs"></i>
                                    <input type="text" name="sender_city" id="sender_city" list="citySuggestions" required
                                        value="{{ old('sender_city', '') }}"
                                        placeholder="Ketik nama kota (misal: Medan, Surabaya, Jakarta)..."
                                        class="w-full pl-8 pr-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-bold text-slate-800 bg-white"
                                        oninput="handleCityInput(this.value)">
                                    <datalist id="citySuggestions">
                                        <!-- Populated by JS covering all Indonesian cities -->
                                    </datalist>
                                </div>
                            </div>
                        </div>

                        <!-- Card Info Pelabuhan Transit Otomatis & Jarak -->
                        <div id="autoHubInfoCard" class="hidden mt-3 p-3.5 rounded-xl bg-gradient-to-r from-cyan-50 to-blue-50 border-2 border-cyan-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-lg bg-cyan-600 text-white flex items-center justify-center text-sm shadow-sm shrink-0">
                                    <i class="fa-solid fa-anchor"></i>
                                </div>
                                <div>
                                    <div class="text-[10px] font-bold uppercase tracking-wider text-cyan-800">Pelabuhan Transit Tujuan (Otomatis Sistem)</div>
                                    <div class="text-xs font-black text-slate-900" id="detectedPortName">Port of Tanjung Priok (Jakarta, IDTPP)</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 text-xs font-bold text-slate-700 sm:border-l sm:border-cyan-200 sm:pl-4">
                                <div>
                                    <div class="text-[10px] text-slate-500 font-semibold uppercase">Jarak Jemput</div>
                                    <div class="text-cyan-700 font-black text-sm" id="autoDistanceBadge">12.0 KM</div>
                                </div>
                                <div>
                                    <div class="text-[10px] text-slate-500 font-semibold uppercase">Biaya Jemput Mobil</div>
                                    <div class="text-emerald-700 font-black text-sm" id="autoCostBadge">Rp 18.000</div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab Filter Wilayah Pulau di Indonesia -->
                        <div class="mt-3">
                            <div class="flex items-center gap-1 overflow-x-auto pb-1 text-[11px] no-scrollbar">
                                <span class="text-slate-500 font-bold mr-1 flex items-center gap-1 shrink-0">
                                    <i class="fa-solid fa-earth-asia text-cyan-600"></i> Wilayah:
                                </span>
                                <button type="button" onclick="switchIslandTab('populer')" id="tabBtn_populer"
                                    class="island-tab-btn px-2.5 py-1 rounded-md font-bold text-xs shrink-0 transition-all bg-cyan-600 text-white shadow-sm">
                                    ⚡ Populer
                                </button>
                                <button type="button" onclick="switchIslandTab('jawa')" id="tabBtn_jawa"
                                    class="island-tab-btn px-2.5 py-1 rounded-md font-semibold text-xs shrink-0 transition-all bg-slate-100 text-slate-700 hover:bg-slate-200">
                                    🏢 Jawa & Banten
                                </button>
                                <button type="button" onclick="switchIslandTab('sumatera')" id="tabBtn_sumatera"
                                    class="island-tab-btn px-2.5 py-1 rounded-md font-semibold text-xs shrink-0 transition-all bg-slate-100 text-slate-700 hover:bg-slate-200">
                                    🌿 Sumatera
                                </button>
                                <button type="button" onclick="switchIslandTab('kalimantan')" id="tabBtn_kalimantan"
                                    class="island-tab-btn px-2.5 py-1 rounded-md font-semibold text-xs shrink-0 transition-all bg-slate-100 text-slate-700 hover:bg-slate-200">
                                    🌴 Kalimantan
                                </button>
                                <button type="button" onclick="switchIslandTab('sulawesi')" id="tabBtn_sulawesi"
                                    class="island-tab-btn px-2.5 py-1 rounded-md font-semibold text-xs shrink-0 transition-all bg-slate-100 text-slate-700 hover:bg-slate-200">
                                    🌊 Sulawesi
                                </button>
                                <button type="button" onclick="switchIslandTab('bali_nusra')" id="tabBtn_bali_nusra"
                                    class="island-tab-btn px-2.5 py-1 rounded-md font-semibold text-xs shrink-0 transition-all bg-slate-100 text-slate-700 hover:bg-slate-200">
                                    🏖️ Bali & Nusra
                                </button>
                                <button type="button" onclick="switchIslandTab('maluku_papua')" id="tabBtn_maluku_papua"
                                    class="island-tab-btn px-2.5 py-1 rounded-md font-semibold text-xs shrink-0 transition-all bg-slate-100 text-slate-700 hover:bg-slate-200">
                                    🌅 Maluku & Papua
                                </button>
                            </div>

                            <!-- Chips Tombol Cepat Kota Dinamis -->
                            <div id="cityChipsContainer" class="mt-2 flex flex-wrap items-center gap-1.5 text-[11px] max-h-24 overflow-y-auto p-1.5 bg-slate-50 border border-slate-200 rounded-lg">
                                <!-- Chips dynamically injected via JavaScript -->
                            </div>
                        </div>

                        <!-- Notifikasi Status Pengisian Otomatis -->
                        <div id="cityAutoDetectNotice" class="hidden mt-2 p-2.5 rounded-lg bg-emerald-50 border border-emerald-300 text-emerald-800 text-[11px] flex items-center justify-between shadow-sm">
                            <div class="flex items-center gap-1.5 font-medium">
                                <i class="fa-solid fa-circle-check text-emerald-600 text-xs"></i>
                                <span id="autoDetectMessage">Kota asal dan estimasi jarak penjemputan berhasil diisi otomatis!</span>
                            </div>
                            <button type="button" onclick="document.getElementById('cityAutoDetectNotice').classList.add('hidden')" class="text-emerald-700 hover:text-emerald-900 font-bold text-sm leading-none ml-2">
                                &times;
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Spesifikasi Muatan Barang -->
            <div class="bg-white rounded-xl shadow-sm border-2 border-slate-300 overflow-hidden">
                <div class="px-5 py-3.5 bg-slate-100 border-b-2 border-slate-300 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-cyan-600 text-white font-bold text-xs flex items-center justify-center">2</span>
                    <h2 class="text-xs font-black text-slate-800 uppercase tracking-wider">{{ __('cargo.cargo_details') }}</h2>
                </div>
                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="cargo_type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            {{ __('cargo.cargo_type') }} <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-box-open absolute left-3 top-3 text-slate-400 text-xs"></i>
                            <input type="text" name="cargo_type" id="cargo_type" required
                                value="{{ old('cargo_type', '') }}"
                                placeholder="Contoh: Pakaian Tekstil, Sparepart Mesin, Elektronik, Makanan Olahan..."
                                class="w-full pl-8 pr-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 bg-white"
                                oninput="updateSummaryState()">
                        </div>
                    </div>

                    <div>
                        <label for="item_quantity" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            {{ __('cargo.item_quantity') }} <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-layer-group absolute left-3 top-3 text-slate-400 text-xs"></i>
                            <input type="number" name="item_quantity" id="item_quantity" min="1" step="1" required
                                value="{{ old('item_quantity', 1) }}"
                                class="w-full pl-8 pr-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 bg-white"
                                oninput="updateSummaryState()">
                        </div>
                    </div>

                    <div>
                        <label for="weight_kg" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            {{ __('cargo.weight_kg') }} <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-weight-hanging absolute left-3 top-3 text-slate-400 text-xs"></i>
                            <input type="number" name="weight_kg" id="weight_kg" min="0.1" step="0.1" required
                                value="{{ old('weight_kg', '') }}"
                                placeholder="Contoh: 45.5"
                                class="w-full pl-8 pr-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 bg-white"
                                oninput="updateSummaryState()">
                        </div>
                    </div>

                    <!-- Hidden Input Jarak Penjemputan (Dihitung Otomatis Sistem) -->
                    <input type="hidden" name="distance_km" id="distance_km" value="{{ old('distance_km', '12.0') }}">
                </div>
            </div>

            <!-- Section 3: Tujuan Pengantaran Paket (Operator & Admin) -->
            <div class="bg-white rounded-xl shadow-sm border-2 border-slate-300 overflow-hidden">
                <div class="px-5 py-3.5 bg-slate-100 border-b-2 border-slate-300 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-cyan-600 text-white font-bold text-xs flex items-center justify-center">3</span>
                    <h2 class="text-xs font-black text-slate-800 uppercase tracking-wider">TUJUAN PENGANTARAN PAKET</h2>
                </div>
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="cursor-pointer border-2 rounded-xl p-3.5 flex items-start gap-3 transition-all border-cyan-500 bg-cyan-50/40" id="labelInternational">
                            <input type="radio" name="is_international" value="1" checked class="mt-1 text-cyan-600 focus:ring-cyan-500" id="radioInternational" onchange="toggleDestinationType()">
                            <div>
                                <div class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                                    <i class="fa-solid fa-earth-americas text-cyan-600"></i>
                                    {{ __('cargo.dest_international') }}
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1">
                                    Fase 1 penjemputan darat ke pelabuhan transit, lalu Fase 2 kapal kargo ke pelabuhan luar negeri.
                                </div>
                            </div>
                        </label>

                        <label class="cursor-pointer border-2 rounded-xl p-3.5 flex items-start gap-3 transition-all border-slate-300 bg-white" id="labelDomestic">
                            <input type="radio" name="is_international" value="0" class="mt-1 text-cyan-600 focus:ring-cyan-500" id="radioDomestic" onchange="toggleDestinationType()">
                            <div>
                                <div class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                                    <i class="fa-solid fa-city text-emerald-600"></i>
                                    {{ __('cargo.dest_domestic') }}
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1">
                                    Penjemputan dan pengantaran kargo dalam lingkup wilayah domestik / dalam negeri.
                                </div>
                            </div>
                        </label>
                    </div>

                    <div id="destLocationWrap">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="destination_location_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Pelabuhan / Kota Tujuan <span class="text-rose-500">*</span>
                            </label>
                            <span id="routeSyncBadge" class="text-[10px] font-bold text-cyan-700 bg-cyan-50 px-2 py-0.5 rounded border border-cyan-200">
                                ⚡ Otomatis Tersinkronisasi dengan Kota Asal
                            </span>
                        </div>
                        <select name="destination_location_id" id="destination_location_id" class="w-full text-xs font-semibold border-2 border-slate-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 text-slate-900 bg-white" onchange="handleDestinationChange()">
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->id }}" data-name="{{ $loc->name }}" data-city="{{ $loc->city }}" data-country="{{ $loc->country }}" data-code="{{ $loc->code }}" data-lat="{{ $loc->latitude }}" data-lng="{{ $loc->longitude }}">
                                    {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }}) - {{ $loc->code }}
                                </option>
                            @endforeach
                        </select>

                        <!-- Card Rute Kargo Terhubung Otomatis -->
                        <div id="routeAutoMatchCard" class="mt-2.5 p-2.5 rounded-lg bg-gradient-to-r from-cyan-50/70 to-slate-50 border border-cyan-200 text-[11px] flex flex-col sm:flex-row sm:items-center justify-between gap-2 shadow-2xs">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-md bg-cyan-600 text-white flex items-center justify-center text-[11px] shrink-0">
                                    <i class="fa-solid fa-route"></i>
                                </span>
                                <div>
                                    <span class="text-[10px] text-slate-500 font-bold block">Koridor Rute Terhubung:</span>
                                    <strong id="displayOriginToDest" class="text-cyan-950 font-black text-xs">Port of Tanjung Priok ➔ Port of Rotterdam</strong>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1 text-[10px] text-emerald-800 font-bold bg-emerald-100/80 px-2 py-0.5 rounded border border-emerald-300 shrink-0">
                                <i class="fa-solid fa-circle-check text-emerald-600"></i> Rute Sinkron Otomatis
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-200">
                        <div>
                            <label for="receiver_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Nama Penerima / Perusahaan di Tujuan <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="fa-solid fa-building-user absolute left-3 top-3 text-slate-400 text-xs"></i>
                                <input type="text" name="receiver_name" id="receiver_name" required
                                    value="{{ old('receiver_name', '') }}"
                                    placeholder="Contoh: Van Den Berg Logistics / John Doe"
                                    class="w-full pl-8 pr-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 bg-white"
                                    oninput="updateSummaryState()">
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-1.5">
                                <label for="destination_address" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                    Alamat Lengkap Tujuan Pengantaran <span class="text-rose-500">*</span>
                                </label>
                                <span id="destCountryHint" class="text-[11px] font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-200">
                                    🌍 Tujuan Negara: <span id="currentDestCountryText">Singapura</span>
                                </span>
                            </div>
                            <div class="relative">
                                <i class="fa-solid fa-map-pin absolute left-3 top-3 text-slate-400 text-xs"></i>
                                <input type="text" name="destination_address" id="destination_address" required
                                    value="{{ old('destination_address', '') }}"
                                    placeholder="Pilih dari daftar rekomendasi alamat di bawah atau ketik alamat tujuan..."
                                    class="w-full pl-8 pr-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 bg-white"
                                    oninput="updateSummaryState()">
                            </div>

                            <!-- Pilihan Cepat Alamat Sesuai Negara Tujuan -->
                            <div class="mt-2 space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1">
                                        <i class="fa-solid fa-wand-magic-sparkles text-amber-500"></i>
                                        Rekomendasi Alamat Otomatis di <span id="chipsCountryLabel" class="text-indigo-700">Singapura</span>:
                                    </span>
                                    <span class="text-[10px] text-slate-400 italic">Klik untuk mengisi otomatis</span>
                                </div>
                                <div id="destAddressChipsContainer" class="flex flex-wrap items-center gap-1.5 text-[11px] p-2 bg-slate-50 border border-slate-200 rounded-lg">
                                    <!-- Dynamic Address Chips inserted via JS -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Col: Price Breakdown & Confirmation Card -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border-2 border-slate-300 overflow-hidden sticky top-20">
                <div class="px-5 py-4 bg-gradient-to-r from-marine-900 to-slate-800 text-white flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-cyan-300">Kalkulasi Ongkir Jarak</h3>
                        <div class="text-lg font-black tracking-tight text-white mt-0.5">Ringkasan Biaya</div>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-cyan-300 text-base">
                        <i class="fa-solid fa-calculator"></i>
                    </div>
                </div>

                <!-- STATE 1: KOSONG SEBELUM DATA DIISI -->
                <div id="emptyCostSummary" class="p-6 text-center space-y-3.5">
                    <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-xl border-2 border-dashed border-slate-300">
                        <i class="fa-solid fa-truck-ramp-box"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-black text-slate-800 uppercase tracking-wider">Menunggu Pengisian Data</h4>
                        <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                            Pilih atau ketik <span class="font-bold text-slate-700">Kota Asal</span> penjemputan dan muatan barang Anda. Kalkulasi pelabuhan transit, estimasi jarak, dan rincian biaya akan langsung muncul di sini secara otomatis.
                        </p>
                    </div>
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-slate-400 text-xs font-semibold flex items-center justify-between">
                        <span>Tagihan Saat Ini:</span>
                        <span class="font-bold text-slate-500">-</span>
                    </div>
                    <div class="p-2.5 rounded-lg bg-cyan-50 border border-cyan-200 text-cyan-900 text-[11px] text-left">
                        <span class="font-bold block">Tarif Penjemputan:</span>
                        <span>Rp 1.500 per 1 km ke pelabuhan transit terdekat.</span>
                    </div>
                    <button type="button" disabled class="w-full py-3 px-4 rounded-xl bg-slate-200 text-slate-400 font-bold text-xs cursor-not-allowed flex items-center justify-center gap-2">
                        <span>Lengkapi Formulir Terlebih Dahulu</span>
                        <i class="fa-solid fa-lock text-xs"></i>
                    </button>
                </div>

                <!-- STATE 2: AKTIF & MUNCUL OTOMATIS SETELAH DATA DIISI -->
                <div id="activeCostSummary" class="p-5 space-y-4 hidden">
                    <!-- Rate Rule Notice -->
                    <div class="p-3 rounded-lg bg-cyan-50 border border-cyan-200 text-cyan-900 flex items-center gap-2 text-xs">
                        <i class="fa-solid fa-circle-info text-cyan-600 text-sm shrink-0"></i>
                        <span class="font-bold">{{ __('cargo.rate_per_km_notice') }}</span>
                    </div>

                    <!-- Breakdown Table -->
                    <div class="border border-slate-200 rounded-lg overflow-hidden divide-y divide-slate-200 text-xs">
                        <div class="p-2.5 flex items-center justify-between bg-slate-50">
                            <span class="text-slate-600">Pelabuhan Transit Hub</span>
                            <span class="font-bold text-slate-900 text-right text-[11px]" id="displayClosestPort">Port of Tanjung Priok</span>
                        </div>
                        <div class="p-2.5 flex items-center justify-between">
                            <span class="text-slate-600">Tarif Dasar per KM</span>
                            <span class="font-bold text-slate-800">Rp 1.500</span>
                        </div>
                        <div class="p-2.5 flex items-center justify-between">
                            <span class="text-slate-600">Estimasi Jarak Penjemputan</span>
                            <span class="font-bold text-slate-800" id="displayDistance">12.0 KM</span>
                        </div>
                        <div class="p-2.5 flex items-center justify-between bg-cyan-50/60 font-semibold">
                            <span class="text-cyan-950">Biaya Jemput Mobil (Fase 1)</span>
                            <span class="font-black text-cyan-700 text-sm" id="displayPhase1Cost">Rp 18.000</span>
                        </div>
                        <div class="p-2.5 flex items-center justify-between bg-slate-50" id="phase2Row">
                            <div>
                                <span class="text-slate-600 block">Fase 2 (Kapal Kargo Laut)</span>
                                <span class="text-[10px] text-slate-400">Disesuaikan pelabuhan tujuan & berat</span>
                            </div>
                            <span class="font-bold text-indigo-700 text-right" id="displayPhase2Cost">Rp 2.500.000<br><span class="text-[10px] font-normal text-slate-500">(Setelah Tiba di Hub)</span></span>
                        </div>
                    </div>

                    <!-- Total Card for Phase 1 -->
                    <div class="p-4 rounded-xl bg-slate-900 text-white space-y-1">
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-cyan-400">
                            Tagihan Saat Ini (Fase 1)
                        </div>
                        <div class="text-2xl font-black text-white" id="displayTotalNow">
                            Rp 18.000
                        </div>
                        <div class="text-[10px] text-slate-400 pt-1 border-t border-slate-700/80">
                            *Setelah Anda membayar, pesanan otomatis masuk ke Operator & Admin untuk pengiriman armada mobil penjemput.
                        </div>
                    </div>

                    <!-- Action Button: KONFIRMASI 1 (REVIEW PENDATAAN) -->
                    <button type="button" onclick="openReviewConfirmationModal()"
                        class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 active:from-cyan-700 text-white font-black text-xs uppercase tracking-wider shadow-md hover:shadow-cyan-500/25 transition-all flex items-center justify-center gap-2">
                        <span>1. Konfirmasi Pendataan Paket</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal Pencarian Lengkap Seluruh Kota Indonesia (38 Provinsi) -->
<div id="cityModalBackdrop" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-5">
    <div class="bg-white rounded-2xl shadow-2xl border-2 border-slate-300 w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden animate-in fade-in duration-200">
        <!-- Modal Header -->
        <div class="px-5 py-4 bg-gradient-to-r from-marine-900 to-slate-900 text-white flex items-center justify-between border-b border-slate-700">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-cyan-500/20 text-cyan-400 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-earth-asia"></i>
                    </span>
                    <h3 class="text-base font-black tracking-tight text-white">Daftar Kota & Kabupaten Seluruh Indonesia</h3>
                </div>
                <p class="text-xs text-slate-300 mt-0.5">
                    Pilih kota asal penjemputan dari 38 provinsi di Indonesia (Jarak & tarif ongkir otomatis terkalkulasi)
                </p>
            </div>
            <button type="button" onclick="closeCityModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center transition-colors text-base font-bold">
                &times;
            </button>
        </div>

        <!-- Search & Island Filter Bar inside Modal -->
        <div class="p-4 bg-slate-50 border-b border-slate-200 space-y-3">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                <input type="text" id="modalCitySearch" oninput="filterCityModal(this.value)"
                    placeholder="Ketik nama kota, kabupaten, atau provinsi (contoh: Surabaya, Batam, Timika, Jayapura, Bali)..."
                    class="w-full pl-9 pr-4 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-medium text-slate-800 bg-white">
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-1 overflow-x-auto text-[11px] no-scrollbar">
                    <button type="button" onclick="filterModalByIsland('all')" id="modalTab_all" class="modal-tab-btn px-2.5 py-1 rounded-md font-bold bg-cyan-600 text-white text-xs">Semua (130+)</button>
                    <button type="button" onclick="filterModalByIsland('jawa')" id="modalTab_jawa" class="modal-tab-btn px-2.5 py-1 rounded-md font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs">Jawa & Banten</button>
                    <button type="button" onclick="filterModalByIsland('sumatera')" id="modalTab_sumatera" class="modal-tab-btn px-2.5 py-1 rounded-md font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs">Sumatera</button>
                    <button type="button" onclick="filterModalByIsland('kalimantan')" id="modalTab_kalimantan" class="modal-tab-btn px-2.5 py-1 rounded-md font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs">Kalimantan</button>
                    <button type="button" onclick="filterModalByIsland('sulawesi')" id="modalTab_sulawesi" class="modal-tab-btn px-2.5 py-1 rounded-md font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs">Sulawesi</button>
                    <button type="button" onclick="filterModalByIsland('bali_nusra')" id="modalTab_bali_nusra" class="modal-tab-btn px-2.5 py-1 rounded-md font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs">Bali & Nusra</button>
                    <button type="button" onclick="filterModalByIsland('maluku_papua')" id="modalTab_maluku_papua" class="modal-tab-btn px-2.5 py-1 rounded-md font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs">Maluku & Papua</button>
                </div>
                <span id="modalCityCount" class="text-[11px] font-bold text-slate-500 whitespace-nowrap ml-2">130 Kota</span>
            </div>
        </div>

        <!-- Modal City List Body -->
        <div id="modalCityListContainer" class="p-4 overflow-y-auto max-h-[55vh] grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
            <!-- Dynamically populated via JS -->
        </div>

        <!-- Modal Footer -->
        <div class="px-5 py-3 bg-slate-100 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
            <span>*Klik pada salah satu kota untuk mengisi kota asal dan kalkulasi jarak otomatis.</span>
            <button type="button" onclick="closeCityModal()" class="px-4 py-1.5 rounded-lg bg-slate-200 hover:bg-slate-300 font-bold text-slate-700 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi 1: Review Pendataan Paket Sebelum Pembayaran -->
<div id="reviewModalBackdrop" class="fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-5">
    <div class="bg-white rounded-2xl shadow-2xl border-2 border-slate-300 w-full max-w-2xl max-h-[92vh] flex flex-col overflow-hidden animate-in fade-in duration-200">
        <!-- Header Modal -->
        <div class="px-5 py-4 bg-gradient-to-r from-marine-900 to-slate-900 text-white flex items-center justify-between border-b border-slate-700">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-cyan-500 text-slate-950 flex items-center justify-center text-sm font-black shadow-sm">
                    1
                </span>
                <div>
                    <h3 class="text-sm font-black tracking-tight text-white uppercase">Langkah 1: Konfirmasi Pendataan Paket</h3>
                    <p class="text-[11px] text-cyan-300">Periksa kelengkapan data sebelum lanjut ke pembayaran</p>
                </div>
            </div>
            <button type="button" onclick="closeReviewModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center transition-colors text-base font-bold">
                &times;
            </button>
        </div>

        <!-- Body Review -->
        <div class="p-5 overflow-y-auto space-y-4 text-xs">
            <!-- Box 1: Pengirim & Penjemputan -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                <div class="text-[11px] font-black uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                    <i class="fa-solid fa-truck-pickup text-cyan-600"></i>
                    <span>Informasi Penjemputan (Fase 1)</span>
                </div>
                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div>
                        <span class="text-slate-500 block text-[10px]">Nama Pengirim:</span>
                        <strong class="text-slate-900" id="revSenderName">-</strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-[10px]">Email Pengirim:</span>
                        <strong class="text-slate-900" id="revSenderEmail">-</strong>
                    </div>
                    <div class="col-span-2">
                        <span class="text-slate-500 block text-[10px]">Kota Asal / Alamat Jemput:</span>
                        <strong class="text-slate-900" id="revSenderCity">-</strong>
                    </div>
                    <div class="col-span-2 p-2.5 rounded-lg bg-cyan-50/80 border border-cyan-200 flex items-center justify-between">
                        <div>
                            <span class="text-cyan-800 block text-[10px] font-bold">Pelabuhan Transit Hub Asal:</span>
                            <strong class="text-cyan-950 font-black text-xs" id="revClosestPort">-</strong>
                        </div>
                        <div class="text-right">
                            <span class="text-cyan-800 block text-[10px] font-bold">Estimasi Jarak Jemput:</span>
                            <strong class="text-cyan-700 font-black text-xs" id="revDistance">-</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Box 2: Muatan Barang -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                <div class="text-[11px] font-black uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                    <i class="fa-solid fa-box-open text-amber-600"></i>
                    <span>Spesifikasi Muatan Barang</span>
                </div>
                <div class="grid grid-cols-3 gap-2 pt-1">
                    <div>
                        <span class="text-slate-500 block text-[10px]">Jenis Muatan:</span>
                        <strong class="text-slate-900" id="revCargoType">-</strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-[10px]">Jumlah Barang:</span>
                        <strong class="text-slate-900" id="revItemQty">-</strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-[10px]">Berat Kargo:</span>
                        <strong class="text-slate-900" id="revWeight">-</strong>
                    </div>
                </div>
            </div>

            <!-- Box 3: Tujuan Paket (Untuk Operator & Admin) -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                <div class="text-[11px] font-black uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                    <i class="fa-solid fa-location-dot text-indigo-600"></i>
                    <span>Tujuan Pengantaran Paket (Operator & Admin)</span>
                </div>
                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div>
                        <span class="text-slate-500 block text-[10px]">Jangkauan:</span>
                        <strong class="text-slate-900" id="revScope">-</strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-[10px]">Pelabuhan / Kota Tujuan:</span>
                        <strong class="text-slate-900" id="revDestLocation">-</strong>
                    </div>
                    <div class="col-span-2">
                        <span class="text-slate-500 block text-[10px]">Nama Penerima / Perusahaan:</span>
                        <strong class="text-slate-900" id="revReceiverName">-</strong>
                    </div>
                    <div class="col-span-2">
                        <span class="text-slate-500 block text-[10px]">Alamat Lengkap Tujuan:</span>
                        <strong class="text-slate-900" id="revDestAddress">-</strong>
                    </div>
                </div>
            </div>

            <!-- Box 4: Biaya yang Harus Dibayar Saat Ini (Fase 1) -->
            <div class="p-4 rounded-xl bg-slate-900 text-white flex items-center justify-between shadow-sm">
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-cyan-400">Total Tagihan Saat Ini (Fase 1)</div>
                    <div class="text-xs text-slate-300">Biaya armada mobil kurir jemput ke lokasi</div>
                </div>
                <div class="text-2xl font-black text-amber-300" id="revTotalAmount">
                    Rp 0
                </div>
            </div>
        </div>

        <!-- Footer: 2 Konfirmasi Action Buttons -->
        <div class="px-5 py-4 bg-slate-100 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
            <button type="button" onclick="closeReviewModal()"
                class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs transition-colors shadow-xs">
                &larr; Ubah / Periksa Kembali
            </button>
            <button type="button" onclick="submitToPayment()"
                class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 active:from-emerald-700 text-white font-black text-xs uppercase tracking-wider shadow-md hover:shadow-emerald-500/25 transition-all flex items-center justify-center gap-2">
                <span>2. Konfirmasi Pembayaran & Lanjut Bayar</span>
                <i class="fa-solid fa-credit-card text-xs"></i>
            </button>
        </div>
    </div>
</div>

<script>
    const RATE_PER_KM = 1500;
    const distanceInput = document.getElementById('distance_km');
    const senderCityInput = document.getElementById('sender_city');
    const quickOriginSelect = document.getElementById('quickOriginSelect');
    const displayDistance = document.getElementById('displayDistance');
    const displayPhase1Cost = document.getElementById('displayPhase1Cost');
    const displayTotalNow = document.getElementById('displayTotalNow');
    const radioInternational = document.getElementById('radioInternational');
    const radioDomestic = document.getElementById('radioDomestic');
    const labelInternational = document.getElementById('labelInternational');
    const labelDomestic = document.getElementById('labelDomestic');
    const phase2Row = document.getElementById('phase2Row');
    const cityAutoDetectNotice = document.getElementById('cityAutoDetectNotice');
    const autoDetectMessage = document.getElementById('autoDetectMessage');
    const gpsIcon = document.getElementById('gpsIcon');
    const gpsStatusText = document.getElementById('gpsStatusText');
    const destSelect = document.getElementById('destination_location_id');
    const displayOriginToDest = document.getElementById('displayOriginToDest');
    const emptyCostSummary = document.getElementById('emptyCostSummary');
    const activeCostSummary = document.getElementById('activeCostSummary');
    const autoHubInfoCard = document.getElementById('autoHubInfoCard');
    const detectedPortName = document.getElementById('detectedPortName');
    const displayClosestPort = document.getElementById('displayClosestPort');
    const autoDistanceBadge = document.getElementById('autoDistanceBadge');
    const autoCostBadge = document.getElementById('autoCostBadge');

    // DATASET LENGKAP KOTA & KABUPATEN DI SELURUH INDONESIA (38 PROVINSI)
    const INDONESIA_CITIES = [
        // --- JAWA & BANTEN ---
        { name: 'Jakarta Utara, DKI Jakarta', island: 'jawa', province: 'DKI Jakarta', dist: 12.0, popular: true },
        { name: 'Jakarta Barat, DKI Jakarta', island: 'jawa', province: 'DKI Jakarta', dist: 16.5, popular: true },
        { name: 'Jakarta Selatan, DKI Jakarta', island: 'jawa', province: 'DKI Jakarta', dist: 18.0, popular: true },
        { name: 'Jakarta Timur, DKI Jakarta', island: 'jawa', province: 'DKI Jakarta', dist: 15.0, popular: true },
        { name: 'Jakarta Pusat, DKI Jakarta', island: 'jawa', province: 'DKI Jakarta', dist: 13.5, popular: true },
        { name: 'Kepulauan Seribu, DKI Jakarta', island: 'jawa', province: 'DKI Jakarta', dist: 25.0 },
        { name: 'Tangerang, Banten', island: 'jawa', province: 'Banten', dist: 20.0, popular: true },
        { name: 'Tangerang Selatan, Banten', island: 'jawa', province: 'Banten', dist: 22.0 },
        { name: 'Serang, Banten', island: 'jawa', province: 'Banten', dist: 26.0 },
        { name: 'Cilegon, Banten', island: 'jawa', province: 'Banten', dist: 16.0 },
        { name: 'Pandeglang, Banten', island: 'jawa', province: 'Banten', dist: 35.0 },
        { name: 'Lebak (Rangkasbitung), Banten', island: 'jawa', province: 'Banten', dist: 38.0 },
        { name: 'Bandung, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 28.0, popular: true },
        { name: 'Bekasi, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 22.5, popular: true },
        { name: 'Depok, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 24.0, popular: true },
        { name: 'Bogor, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 26.0 },
        { name: 'Cimahi, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 27.0 },
        { name: 'Cirebon, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 18.0 },
        { name: 'Sukabumi, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 32.0 },
        { name: 'Tasikmalaya, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 34.0 },
        { name: 'Banjar, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 36.0 },
        { name: 'Karawang, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 24.0 },
        { name: 'Purwakarta, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 26.0 },
        { name: 'Subang, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 28.0 },
        { name: 'Indramayu, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 22.0 },
        { name: 'Garut, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 35.0 },
        { name: 'Cianjur, Jawa Barat', island: 'jawa', province: 'Jawa Barat', dist: 30.0 },
        { name: 'Semarang, Jawa Tengah', island: 'jawa', province: 'Jawa Tengah', dist: 10.5, popular: true },
        { name: 'Surakarta (Solo), Jawa Tengah', island: 'jawa', province: 'Jawa Tengah', dist: 18.0, popular: true },
        { name: 'Magelang, Jawa Tengah', island: 'jawa', province: 'Jawa Tengah', dist: 22.0 },
        { name: 'Salatiga, Jawa Tengah', island: 'jawa', province: 'Jawa Tengah', dist: 20.0 },
        { name: 'Pekalongan, Jawa Tengah', island: 'jawa', province: 'Jawa Tengah', dist: 14.0 },
        { name: 'Tegal, Jawa Tengah', island: 'jawa', province: 'Jawa Tengah', dist: 15.0 },
        { name: 'Purwokerto (Banyumas), Jawa Tengah', island: 'jawa', province: 'Jawa Tengah', dist: 24.0 },
        { name: 'Cilacap, Jawa Tengah', island: 'jawa', province: 'Jawa Tengah', dist: 16.0 },
        { name: 'Kudus, Jawa Tengah', island: 'jawa', province: 'Jawa Tengah', dist: 22.0 },
        { name: 'Jepara, Jawa Tengah', island: 'jawa', province: 'Jawa Tengah', dist: 24.0 },
        { name: 'Klaten, Jawa Tengah', island: 'jawa', province: 'Jawa Tengah', dist: 20.0 },
        { name: 'Yogyakarta, DI Yogyakarta', island: 'jawa', province: 'DI Yogyakarta', dist: 20.0, popular: true },
        { name: 'Sleman, DI Yogyakarta', island: 'jawa', province: 'DI Yogyakarta', dist: 22.0 },
        { name: 'Bantul, DI Yogyakarta', island: 'jawa', province: 'DI Yogyakarta', dist: 24.0 },
        { name: 'Surabaya, Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 14.0, popular: true },
        { name: 'Sidoarjo, Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 19.5, popular: true },
        { name: 'Gresik, Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 18.0 },
        { name: 'Malang, Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 25.0, popular: true },
        { name: 'Batu, Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 28.0 },
        { name: 'Pasuruan, Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 20.0 },
        { name: 'Probolinggo, Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 22.0 },
        { name: 'Mojokerto, Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 22.0 },
        { name: 'Kediri, Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 26.0 },
        { name: 'Blitar, Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 28.0 },
        { name: 'Madiun, Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 27.0 },
        { name: 'Jember, Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 30.0 },
        { name: 'Banyuwangi, Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 18.0 },
        { name: 'Bangkalan (Madura), Jawa Timur', island: 'jawa', province: 'Jawa Timur', dist: 22.0 },

        // --- SUMATERA ---
        { name: 'Banda Aceh, Aceh', island: 'sumatera', province: 'Aceh', dist: 15.0, popular: true },
        { name: 'Sabang, Aceh', island: 'sumatera', province: 'Aceh', dist: 12.0 },
        { name: 'Lhokseumawe, Aceh', island: 'sumatera', province: 'Aceh', dist: 16.0 },
        { name: 'Langsa, Aceh', island: 'sumatera', province: 'Aceh', dist: 18.0 },
        { name: 'Subulussalam, Aceh', island: 'sumatera', province: 'Aceh', dist: 28.0 },
        { name: 'Meulaboh, Aceh', island: 'sumatera', province: 'Aceh', dist: 22.0 },
        { name: 'Medan, Sumatera Utara', island: 'sumatera', province: 'Sumatera Utara', dist: 15.0, popular: true },
        { name: 'Binjai, Sumatera Utara', island: 'sumatera', province: 'Sumatera Utara', dist: 18.0 },
        { name: 'Tebing Tinggi, Sumatera Utara', island: 'sumatera', province: 'Sumatera Utara', dist: 22.0 },
        { name: 'Pematangsiantar, Sumatera Utara', island: 'sumatera', province: 'Sumatera Utara', dist: 25.0 },
        { name: 'Tanjungbalai, Sumatera Utara', island: 'sumatera', province: 'Sumatera Utara', dist: 16.0 },
        { name: 'Sibolga, Sumatera Utara', island: 'sumatera', province: 'Sumatera Utara', dist: 14.0 },
        { name: 'Padangsidimpuan, Sumatera Utara', island: 'sumatera', province: 'Sumatera Utara', dist: 28.0 },
        { name: 'Gunungsitoli (Nias), Sumatera Utara', island: 'sumatera', province: 'Sumatera Utara', dist: 16.0 },
        { name: 'Deli Serdang, Sumatera Utara', island: 'sumatera', province: 'Sumatera Utara', dist: 18.0 },
        { name: 'Padang, Sumatera Barat', island: 'sumatera', province: 'Sumatera Barat', dist: 12.0, popular: true },
        { name: 'Bukittinggi, Sumatera Barat', island: 'sumatera', province: 'Sumatera Barat', dist: 24.0 },
        { name: 'Payakumbuh, Sumatera Barat', island: 'sumatera', province: 'Sumatera Barat', dist: 26.0 },
        { name: 'Pariaman, Sumatera Barat', island: 'sumatera', province: 'Sumatera Barat', dist: 15.0 },
        { name: 'Solok, Sumatera Barat', island: 'sumatera', province: 'Sumatera Barat', dist: 25.0 },
        { name: 'Sawahlunto, Sumatera Barat', island: 'sumatera', province: 'Sumatera Barat', dist: 30.0 },
        { name: 'Padang Panjang, Sumatera Barat', island: 'sumatera', province: 'Sumatera Barat', dist: 22.0 },
        { name: 'Pekanbaru, Riau', island: 'sumatera', province: 'Riau', dist: 16.0, popular: true },
        { name: 'Dumai, Riau', island: 'sumatera', province: 'Riau', dist: 12.0 },
        { name: 'Batam, Kepulauan Riau', island: 'sumatera', province: 'Kepulauan Riau', dist: 10.0, popular: true },
        { name: 'Tanjungpinang, Kepulauan Riau', island: 'sumatera', province: 'Kepulauan Riau', dist: 14.0 },
        { name: 'Karimun (Tanjung Balai), Kepulauan Riau', island: 'sumatera', province: 'Kepulauan Riau', dist: 15.0 },
        { name: 'Jambi, Jambi', island: 'sumatera', province: 'Jambi', dist: 18.0, popular: true },
        { name: 'Sungai Penuh, Jambi', island: 'sumatera', province: 'Jambi', dist: 32.0 },
        { name: 'Palembang, Sumatera Selatan', island: 'sumatera', province: 'Sumatera Selatan', dist: 16.0, popular: true },
        { name: 'Prabumulih, Sumatera Selatan', island: 'sumatera', province: 'Sumatera Selatan', dist: 24.0 },
        { name: 'Lubuklinggau, Sumatera Selatan', island: 'sumatera', province: 'Sumatera Selatan', dist: 30.0 },
        { name: 'Pagar Alam, Sumatera Selatan', island: 'sumatera', province: 'Sumatera Selatan', dist: 32.0 },
        { name: 'Pangkalpinang, Bangka Belitung', island: 'sumatera', province: 'Kep. Bangka Belitung', dist: 14.0 },
        { name: 'Tanjung Pandan (Belitung), Bangka Belitung', island: 'sumatera', province: 'Kep. Bangka Belitung', dist: 15.0 },
        { name: 'Bengkulu, Bengkulu', island: 'sumatera', province: 'Bengkulu', dist: 15.0, popular: true },
        { name: 'Bandar Lampung, Lampung', island: 'sumatera', province: 'Lampung', dist: 14.0, popular: true },
        { name: 'Metro, Lampung', island: 'sumatera', province: 'Lampung', dist: 22.0 },

        // --- KALIMANTAN ---
        { name: 'Pontianak, Kalimantan Barat', island: 'kalimantan', province: 'Kalimantan Barat', dist: 14.0, popular: true },
        { name: 'Singkawang, Kalimantan Barat', island: 'kalimantan', province: 'Kalimantan Barat', dist: 18.0 },
        { name: 'Palangka Raya, Kalimantan Tengah', island: 'kalimantan', province: 'Kalimantan Tengah', dist: 20.0, popular: true },
        { name: 'Sampit (Kotawaringin Timur), Kalimantan Tengah', island: 'kalimantan', province: 'Kalimantan Tengah', dist: 18.0 },
        { name: 'Pangkalan Bun, Kalimantan Tengah', island: 'kalimantan', province: 'Kalimantan Tengah', dist: 22.0 },
        { name: 'Banjarmasin, Kalimantan Selatan', island: 'kalimantan', province: 'Kalimantan Selatan', dist: 12.0, popular: true },
        { name: 'Banjarbaru, Kalimantan Selatan', island: 'kalimantan', province: 'Kalimantan Selatan', dist: 18.0 },
        { name: 'Batulicin (Tanah Bumbu), Kalimantan Selatan', island: 'kalimantan', province: 'Kalimantan Selatan', dist: 15.0 },
        { name: 'Balikpapan, Kalimantan Timur', island: 'kalimantan', province: 'Kalimantan Timur', dist: 12.0, popular: true },
        { name: 'Samarinda, Kalimantan Timur', island: 'kalimantan', province: 'Kalimantan Timur', dist: 18.0, popular: true },
        { name: 'Bontang, Kalimantan Timur', island: 'kalimantan', province: 'Kalimantan Timur', dist: 16.0 },
        { name: 'Penajam Paser Utara (IKN), Kalimantan Timur', island: 'kalimantan', province: 'Kalimantan Timur', dist: 24.0, popular: true },
        { name: 'Tarakan, Kalimantan Utara', island: 'kalimantan', province: 'Kalimantan Utara', dist: 12.0, popular: true },
        { name: 'Tanjung Selor (Bulungan), Kalimantan Utara', island: 'kalimantan', province: 'Kalimantan Utara', dist: 20.0 },
        { name: 'Nunukan, Kalimantan Utara', island: 'kalimantan', province: 'Kalimantan Utara', dist: 15.0 },

        // --- SULAWESI ---
        { name: 'Makassar, Sulawesi Selatan', island: 'sulawesi', province: 'Sulawesi Selatan', dist: 12.0, popular: true },
        { name: 'Parepare, Sulawesi Selatan', island: 'sulawesi', province: 'Sulawesi Selatan', dist: 15.0 },
        { name: 'Palopo, Sulawesi Selatan', island: 'sulawesi', province: 'Sulawesi Selatan', dist: 22.0 },
        { name: 'Maros, Sulawesi Selatan', island: 'sulawesi', province: 'Sulawesi Selatan', dist: 18.0 },
        { name: 'Gowa, Sulawesi Selatan', island: 'sulawesi', province: 'Sulawesi Selatan', dist: 16.0 },
        { name: 'Manado, Sulawesi Utara', island: 'sulawesi', province: 'Sulawesi Utara', dist: 12.0, popular: true },
        { name: 'Bitung, Sulawesi Utara', island: 'sulawesi', province: 'Sulawesi Utara', dist: 10.0, popular: true },
        { name: 'Tomohon, Sulawesi Utara', island: 'sulawesi', province: 'Sulawesi Utara', dist: 18.0 },
        { name: 'Kotamobagu, Sulawesi Utara', island: 'sulawesi', province: 'Sulawesi Utara', dist: 24.0 },
        { name: 'Palu, Sulawesi Tengah', island: 'sulawesi', province: 'Sulawesi Tengah', dist: 14.0, popular: true },
        { name: 'Morowali, Sulawesi Tengah', island: 'sulawesi', province: 'Sulawesi Tengah', dist: 25.0 },
        { name: 'Luwuk (Banggai), Sulawesi Tengah', island: 'sulawesi', province: 'Sulawesi Tengah', dist: 18.0 },
        { name: 'Kendari, Sulawesi Tenggara', island: 'sulawesi', province: 'Sulawesi Tenggara', dist: 14.0, popular: true },
        { name: 'Baubau, Sulawesi Tenggara', island: 'sulawesi', province: 'Sulawesi Tenggara', dist: 12.0 },
        { name: 'Gorontalo, Gorontalo', island: 'sulawesi', province: 'Gorontalo', dist: 15.0, popular: true },
        { name: 'Mamuju, Sulawesi Barat', island: 'sulawesi', province: 'Sulawesi Barat', dist: 16.0, popular: true },

        // --- BALI & NUSA TENGGARA ---
        { name: 'Denpasar, Bali', island: 'bali_nusra', province: 'Bali', dist: 14.0, popular: true },
        { name: 'Badung (Kuta), Bali', island: 'bali_nusra', province: 'Bali', dist: 15.0, popular: true },
        { name: 'Gianyar (Ubud), Bali', island: 'bali_nusra', province: 'Bali', dist: 22.0 },
        { name: 'Singaraja (Buleleng), Bali', island: 'bali_nusra', province: 'Bali', dist: 20.0 },
        { name: 'Tabanan, Bali', island: 'bali_nusra', province: 'Bali', dist: 24.0 },
        { name: 'Mataram, Nusa Tenggara Barat', island: 'bali_nusra', province: 'Nusa Tenggara Barat', dist: 15.0, popular: true },
        { name: 'Bima, Nusa Tenggara Barat', island: 'bali_nusra', province: 'Nusa Tenggara Barat', dist: 16.0 },
        { name: 'Sumbawa Besar, Nusa Tenggara Barat', island: 'bali_nusra', province: 'Nusa Tenggara Barat', dist: 20.0 },
        { name: 'Kupang, Nusa Tenggara Timur', island: 'bali_nusra', province: 'Nusa Tenggara Timur', dist: 12.0, popular: true },
        { name: 'Labuan Bajo (Manggarai Barat), Nusa Tenggara Timur', island: 'bali_nusra', province: 'Nusa Tenggara Timur', dist: 14.0, popular: true },
        { name: 'Ende, Nusa Tenggara Timur', island: 'bali_nusra', province: 'Nusa Tenggara Timur', dist: 16.0 },
        { name: 'Maumere (Sikka), Nusa Tenggara Timur', island: 'bali_nusra', province: 'Nusa Tenggara Timur', dist: 15.0 },

        // --- MALUKU & PAPUA ---
        { name: 'Ambon, Maluku', island: 'maluku_papua', province: 'Maluku', dist: 12.0, popular: true },
        { name: 'Tual, Maluku', island: 'maluku_papua', province: 'Maluku', dist: 14.0 },
        { name: 'Ternate, Maluku Utara', island: 'maluku_papua', province: 'Maluku Utara', dist: 12.0, popular: true },
        { name: 'Tidore, Maluku Utara', island: 'maluku_papua', province: 'Maluku Utara', dist: 15.0 },
        { name: 'Jayapura, Papua', island: 'maluku_papua', province: 'Papua', dist: 14.0, popular: true },
        { name: 'Biak, Papua', island: 'maluku_papua', province: 'Papua', dist: 15.0 },
        { name: 'Sorong, Papua Barat Daya', island: 'maluku_papua', province: 'Papua Barat Daya', dist: 12.0, popular: true },
        { name: 'Raja Ampat, Papua Barat Daya', island: 'maluku_papua', province: 'Papua Barat Daya', dist: 20.0 },
        { name: 'Manokwari, Papua Barat', island: 'maluku_papua', province: 'Papua Barat', dist: 15.0, popular: true },
        { name: 'Fakfak, Papua Barat', island: 'maluku_papua', province: 'Papua Barat', dist: 14.0 },
        { name: 'Merauke, Papua Selatan', island: 'maluku_papua', province: 'Papua Selatan', dist: 16.0, popular: true },
        { name: 'Timika (Mimika), Papua Tengah', island: 'maluku_papua', province: 'Papua Tengah', dist: 18.0, popular: true },
        { name: 'Nabire, Papua Tengah', island: 'maluku_papua', province: 'Papua Tengah', dist: 16.0 },
        { name: 'Wamena (Jayawijaya), Papua Pegunungan', island: 'maluku_papua', province: 'Papua Pegunungan', dist: 22.0 }
    ];

    let currentModalFilterIsland = 'all';

    function formatRupiah(num) {
        return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Deteksi Pelabuhan Transit Terdekat Berdasarkan Kota Asal
    function getClosestPortForCity(cityName) {
        if (!cityName) return 'Port of Tanjung Priok (Jakarta, IDTPP)';
        const lower = cityName.toLowerCase().trim();

        if (lower.includes('batam') || lower.includes('bintan') || lower.includes('tanjungpinang') || lower.includes('karimun')) {
            return 'Port of Batu Ampar (Batam, IDBTM)';
        } else if (lower.includes('medan') || lower.includes('belawan') || lower.includes('sumatera') || lower.includes('aceh') || lower.includes('padang') || lower.includes('pekanbaru') || lower.includes('dumai') || lower.includes('palembang') || lower.includes('jambi') || lower.includes('lampung') || lower.includes('bengkulu') || lower.includes('bangka') || lower.includes('belitung')) {
            return 'Port of Belawan (Medan, IDBLW)';
        } else if (lower.includes('semarang') || lower.includes('solo') || lower.includes('surakarta') || lower.includes('jogja') || lower.includes('yogyakarta') || lower.includes('tengah') || lower.includes('tegal') || lower.includes('pekalongan') || lower.includes('cilacap') || lower.includes('kudus') || lower.includes('magelang') || lower.includes('salatiga') || lower.includes('purwokerto') || lower.includes('banyumas')) {
            return 'Port of Tanjung Emas (Semarang, IDSRG)';
        } else if (lower.includes('surabaya') || lower.includes('sidoarjo') || lower.includes('malang') || lower.includes('gresik') || lower.includes('timur') || lower.includes('bali') || lower.includes('denpasar') || lower.includes('mataram') || lower.includes('kupang') || lower.includes('ntb') || lower.includes('ntt') || lower.includes('kediri') || lower.includes('jember') || lower.includes('banyuwangi') || lower.includes('probolinggo') || lower.includes('pasuruan') || lower.includes('madiun') || lower.includes('blitar') || lower.includes('batu') || lower.includes('madura')) {
            return 'Port of Tanjung Perak (Surabaya, IDSUB)';
        } else if (lower.includes('makassar') || lower.includes('sulawesi') || lower.includes('manado') || lower.includes('palu') || lower.includes('kendari') || lower.includes('gorontalo') || lower.includes('mamuju') || lower.includes('bitung')) {
            return 'Port of Makassar (Makassar, IDMAK)';
        } else if (lower.includes('papua') || lower.includes('maluku') || lower.includes('ambon') || lower.includes('jayapura') || lower.includes('sorong') || lower.includes('timika')) {
            return 'Port of Tanjung Perak (Surabaya, IDSUB)';
        } else {
            return 'Port of Tanjung Priok (Jakarta, IDTPP)';
        }
    }

    function getClosestPortCode(cityName) {
        const port = getClosestPortForCity(cityName);
        if (port.includes('IDBLW')) return 'IDBLW';
        if (port.includes('IDBTM')) return 'IDBTM';
        if (port.includes('IDSRG')) return 'IDSRG';
        if (port.includes('IDSUB')) return 'IDSUB';
        if (port.includes('IDMAK')) return 'IDMAK';
        return 'IDTPP';
    }

    // Rekomendasi Pelabuhan Tujuan yang Sinkron dengan Kota Asal (Hanya 10 Negara ASEAN untuk Internasional)
    function getRecommendedDestinationCode(cityName, isInternational) {
        if (isInternational) {
            const lower = (cityName || '').toLowerCase();
            if (lower.includes('batam') || lower.includes('riau') || lower.includes('medan') || lower.includes('sumatera')) {
                return 'SGSIN'; // Port of Singapore / Port Klang
            } else if (lower.includes('kalimantan') || lower.includes('pontianak') || lower.includes('sarawak')) {
                return 'MYPKG'; // Port Klang Malaysia atau Muara Brunei
            } else if (lower.includes('sulawesi') || lower.includes('manado') || lower.includes('maluku') || lower.includes('papua')) {
                return 'PHMNL'; // Port of Manila (Filipina)
            } else if (lower.includes('kupang') || lower.includes('ntt') || lower.includes('timor')) {
                return 'TLDIL'; // Port of Dili (Timor Leste)
            }
            return 'SGSIN'; // Default Port of Singapore (Pasir Panjang)
        }

        // Domestik: Pelabuhan tujuan otomatis disesuaikan agar berbeda dari pelabuhan asal
        const originHub = getClosestPortCode(cityName);
        if (originHub === 'IDBLW') {
            return 'IDTPP'; // Asal Medan -> Tujuan Jakarta (Tanjung Priok)
        } else if (originHub === 'IDTPP') {
            return 'IDSUB'; // Asal Jakarta -> Tujuan Surabaya (Tanjung Perak)
        } else if (originHub === 'IDSUB') {
            return 'IDTPP'; // Asal Surabaya -> Tujuan Jakarta (Tanjung Priok)
        } else if (originHub === 'IDSRG') {
            return 'IDTPP'; // Asal Semarang -> Tujuan Jakarta (Tanjung Priok)
        } else if (originHub === 'IDMAK') {
            return 'IDSUB'; // Asal Makassar -> Tujuan Surabaya (Tanjung Perak)
        } else if (originHub === 'IDBTM') {
            return 'IDTPP'; // Asal Batam -> Tujuan Jakarta (Tanjung Priok)
        } else {
            return 'IDSUB'; // Default ke Surabaya
        }
    }

    // Sinkronisasi Pilihan Tujuan (Filter Domestik vs Internasional & Auto-select)
    function syncDestinationOptions(forceAutoSelect = false) {
        if (!destSelect) return;
        const isIntl = radioInternational ? radioInternational.checked : true;
        const originCity = (senderCityInput?.value || '').trim();
        const recommendedCode = getRecommendedDestinationCode(originCity, isIntl);

        let hasCurrentValid = false;
        let recommendedOption = null;
        let firstAvailableOption = null;

        for (let i = 0; i < destSelect.options.length; i++) {
            const opt = destSelect.options[i];
            const country = opt.dataset.country;
            const code = opt.dataset.code;

            const isIndo = (country === 'Indonesia');
            let shouldShow = false;

            if (isIntl) {
                shouldShow = !isIndo;
            } else {
                shouldShow = isIndo;
            }

            if (shouldShow) {
                opt.hidden = false;
                opt.disabled = false;
                if (!firstAvailableOption) firstAvailableOption = opt;
                if (code === recommendedCode) recommendedOption = opt;
                if (opt.selected) hasCurrentValid = true;
            } else {
                opt.hidden = true;
                opt.disabled = true;
            }
        }

        if (forceAutoSelect || !hasCurrentValid) {
            if (recommendedOption) {
                recommendedOption.selected = true;
            } else if (firstAvailableOption) {
                firstAvailableOption.selected = true;
            }
        }

        updateRouteConnectionDisplay();
        renderDestinationAddressPresets();
    }

    // Rekomendasi Alamat Lengkap Tujuan Berdasarkan Negara Tujuan (ASEAN & Domestik)
    const DESTINATION_ADDRESS_PRESETS = {
        'Singapore': [
            { label: '🏢 Jurong Logistics Hub', address: 'Jurong Port Logistics Hub, 21 Jurong Port Road, Singapore 619095' },
            { label: '✈️ Changi Airfreight Centre', address: 'Changi Airfreight Centre, Cargo Complex Building C, Singapore 819466' },
            { label: '⚓ Pasir Panjang Terminal', address: 'Pasir Panjang Terminal Gate 4, Harbor Drive, Singapore 117606' },
            { label: '📦 Tuas Mega Port Hub', address: 'Tuas Logistics Park Block B, Tuas South Ave 3, Singapore 637821' }
        ],
        'Malaysia': [
            { label: '⚓ Port Klang Free Zone', address: 'Port Klang Free Zone (PKFZ), Precinct 2, Jalan FZ 1, 42920 Pulau Indah, Selangor, Malaysia' },
            { label: '🏢 Shah Alam Logistics Centre', address: 'Seksyen 22 Shah Alam Logistics Park, Persiaran Jubli Perak, 40300 Shah Alam, Selangor, Malaysia' },
            { label: '🏙️ KL Sentral Commercial District', address: 'Menara CIMB, Level 15, Jalan Stesen Sentral 2, Kuala Lumpur Sentral, 50470 Kuala Lumpur, Malaysia' },
            { label: '🏭 Johor Port Pasir Gudang', address: 'Johor Port Logistics Warehouse, Jalan Pelabuhan, 81700 Pasir Gudang, Johor, Malaysia' }
        ],
        'Philippines': [
            { label: '⚓ Manila South Harbor Hub', address: 'South Harbor Logistics Centre, Port Area, Manila, 1018 Metro Manila, Philippines' },
            { label: '🏢 Bonifacio Global City (BGC)', address: 'High Street South Corporate Plaza, 26th Street, BGC, Taguig, 1634 Metro Manila, Philippines' },
            { label: '🏭 Laguna Technopark', address: 'Laguna Technopark Phase 4, Santa Rosa, 4026 Laguna, Philippines' },
            { label: '✈️ Pasay Cargo Area (NAIA)', address: 'NAIA International Cargo Terminal, Ninoy Aquino Ave, Pasay, 1300 Metro Manila, Philippines' }
        ],
        'Thailand': [
            { label: '⚓ Laem Chabang Cargo Terminal', address: 'Laem Chabang Port Terminal B4, Sukhumvit Road, Chonburi 20230, Thailand' },
            { label: '🏢 Bangkok Industrial Ring', address: 'Bangna-Trad Logistics Park Km. 19, Bang Phli, Samut Prakan 10540, Thailand' },
            { label: '✈️ Suvarnabhumi Cargo District', address: 'Suvarnabhumi Free Zone Area 2, Bang Phli, Samut Prakan 10540, Thailand' },
            { label: '🏭 Amata City Industrial Park', address: 'Amata City Chonburi Industrial Estate, Moo 5 Bangna-Trad Rd, Chonburi 20000, Thailand' }
        ],
        'Vietnam': [
            { label: '⚓ Cat Lai Port Warehouse', address: 'Cat Lai Port Logistics Complex, Nguyen Thi Dinh Street, District 2, Ho Chi Minh City, Vietnam' },
            { label: '🏢 District 1 Financial Tower', address: 'Bitexco Financial Tower, 2 Hai Trieu, Ben Nghe, District 1, Ho Chi Minh City, Vietnam' },
            { label: '🏭 VSIP Industrial Park', address: 'Vietnam Singapore Industrial Park (VSIP 1), Thuan An, Binh Duong Province, Vietnam' },
            { label: '🚢 Saigon Hi-Tech Park (SHTP)', address: 'Saigon Hi-Tech Park, Hanoi Highway, District 9, Thu Duc City, Vietnam' }
        ],
        'Brunei Darussalam': [
            { label: '⚓ Muara Port Container Yard', address: 'Muara Port International Terminal, Simpang 287, Jalan Muara, Bandar Seri Begawan BT1728, Brunei Darussalam' },
            { label: '🏢 Gadong Commercial Area', address: 'Kompleks Abdul Razak, Jalan Gadong, Bandar Seri Begawan BE3519, Brunei Darussalam' },
            { label: '🏭 Salambigar Industrial Park', address: 'Salambigar Industrial Park, Jalan Muara, Bandar Seri Begawan, Brunei Darussalam' }
        ],
        'Cambodia': [
            { label: '⚓ Phnom Penh Autonomous Port', address: 'Phnom Penh Port Terminal KM6, National Road 5, Russey Keo, Phnom Penh, Cambodia' },
            { label: '🏢 Phnom Penh SEZ', address: 'Phnom Penh Special Economic Zone (PPSEZ), National Road 4, Sangkat Kantouk, Phnom Penh, Cambodia' },
            { label: '🏙️ Daun Penh Commercial Centre', address: 'Vattanac Capital Tower, Preah Monivong Blvd, Daun Penh, Phnom Penh, Cambodia' }
        ],
        'Myanmar': [
            { label: '⚓ Yangon Asia World Port', address: 'Asia World Port Terminal, Strand Road, Ahlone Township, Yangon 11121, Myanmar' },
            { label: '🏢 Dagon Logistics Zone', address: 'East Dagon Industrial Zone, Min Nanda Road, Yangon 11422, Myanmar' },
            { label: '🏭 Thilawa Special Economic Zone', address: 'Thilawa SEZ Zone A, Kyauktan Township, Yangon 11291, Myanmar' }
        ],
        'Timor Leste': [
            { label: '⚓ Port of Dili Terminal', address: 'Porto de Dili Terminal de Carga, Rua Motael, Dili, Timor-Leste' },
            { label: '🏢 Dili Central Logistics Hub', address: 'Avenida Nicolau Lobato, Comoro, Dili, Timor-Leste' },
            { label: '🏭 Tibar Bay Port Logistic Area', address: 'Tibar Bay Deepwater Port, Liquica District, Timor-Leste' }
        ],
        'Laos': [
            { label: '⚓ Vientiane Logistics Park', address: 'Vientiane Logistics Park (Dry Port), Thanaleng Station, Dongphosy Village, Vientiane, Laos' },
            { label: '🏢 Saysettha Development Zone', address: 'Saysettha Comprehensive Development Zone, Vientiane Capital, Laos' },
            { label: '🏙️ Chanthabouly Trade Center', address: 'Lane Xang Avenue, Chanthabouly District, Vientiane, Laos' }
        ],
        'Indonesia': [
            { label: '⚓ Pelabuhan Tanjung Priok (Jakarta)', address: 'Kawasan Pergudangan CDC Banda, Pelabuhan Tanjung Priok, Jakarta Utara 14310' },
            { label: '⚓ Pelabuhan Tanjung Perak (Surabaya)', address: 'Kawasan Pabean Terminal Jamrud Selatan, Tanjung Perak, Surabaya 60165' },
            { label: '🏢 MM2100 Cibitung Logistics', address: 'Kawasan Industri MM2100, Jl. Irian Blok KK, Cikarang Barat, Bekasi 17530' },
            { label: '🏭 Rungkut Industri SIER', address: 'Surabaya Industrial Estate Rungkut (SIER), Jl. Rungkut Industri III, Surabaya 60293' }
        ]
    };

    // Render Preset Alamat Sesuai Negara Tujuan yang Sedang Terpilih
    function renderDestinationAddressPresets() {
        if (!destSelect) return;
        const selectedOpt = destSelect.options[destSelect.selectedIndex];
        const country = selectedOpt?.dataset?.country || 'Singapore';
        const city = selectedOpt?.dataset?.city || '';

        const countryTextEl = document.getElementById('currentDestCountryText');
        const countryLabelEl = document.getElementById('chipsCountryLabel');
        const chipsContainer = document.getElementById('destAddressChipsContainer');

        if (countryTextEl) countryTextEl.innerText = `${country} (${city})`;
        if (countryLabelEl) countryLabelEl.innerText = country;

        if (!chipsContainer) return;
        chipsContainer.innerHTML = '';

        const presets = DESTINATION_ADDRESS_PRESETS[country] || DESTINATION_ADDRESS_PRESETS['Singapore'];

        presets.forEach((item, index) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'px-2.5 py-1 rounded-md bg-white hover:bg-indigo-50 border border-slate-300 hover:border-indigo-400 text-slate-700 hover:text-indigo-800 text-[11px] font-semibold transition-all flex items-center gap-1.5 shadow-2xs text-left cursor-pointer active:scale-95';
            btn.innerHTML = `<span class="font-bold text-slate-800">${item.label}</span> <span class="text-slate-400 text-[10px]">(${item.address.substring(0, 28)}...)</span>`;
            
            btn.onclick = () => {
                const destAddrInput = document.getElementById('destination_address');
                if (destAddrInput) {
                    destAddrInput.value = item.address;
                    destAddrInput.focus();
                    destAddrInput.classList.add('ring-2', 'ring-indigo-500', 'bg-indigo-50/20');
                    setTimeout(() => {
                        destAddrInput.classList.remove('ring-2', 'ring-indigo-500', 'bg-indigo-50/20');
                    }, 800);
                }
                updateSummaryState();
            };

            chipsContainer.appendChild(btn);
        });

        // Jika alamat masih kosong atau sebelumnya default, isi dengan preset pertama
        const destAddrInput = document.getElementById('destination_address');
        if (destAddrInput && (!destAddrInput.value.trim() || destAddrInput.value.includes('Rotterdam'))) {
            if (presets.length > 0) {
                destAddrInput.value = presets[0].address;
            }
        }
    }

    // Perbarui Tampilan Rute Koridor yang Terhubung
    function updateRouteConnectionDisplay() {
        if (!displayOriginToDest) return;
        const originCity = (senderCityInput?.value || '').trim();
        const originPort = getClosestPortForCity(originCity);
        const destText = destSelect ? destSelect.options[destSelect.selectedIndex]?.text || '-' : '-';
        displayOriginToDest.innerText = `${originPort} ➔ ${destText}`;
    }

    function handleDestinationChange() {
        updateRouteConnectionDisplay();
        renderDestinationAddressPresets();
        updateSummaryState();
    }

    // Port coordinates for dynamic Phase 2 estimate
    const PORT_COORDINATES = {
        'Port of Tanjung Priok (Jakarta, IDTPP)': { lat: -6.1033, lng: 106.8827 },
        'Port of Tanjung Perak (Surabaya, IDSUB)': { lat: -7.1995, lng: 112.7303 },
        'Port of Belawan (Medan, IDBLW)': { lat: 3.7842, lng: 98.6833 },
        'Port of Tanjung Emas (Semarang, IDSRG)': { lat: -6.9536, lng: 110.4208 },
        'Port of Makassar (Makassar, IDMAK)': { lat: -5.1213, lng: 119.4116 },
        'Port of Batu Ampar (Batam, IDBTM)': { lat: 1.1578, lng: 103.9961 },
        'Port of Singapore (Pasir Panjang Terminal, SGSIN)': { lat: 1.2842, lng: 103.8010 }
    };

    function calculateHaversineKm(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon / 2) * Math.sin(dLon / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    // Kalkulasi Total Ongkir
    function recalculate() {
        let km = parseFloat(distanceInput ? distanceInput.value : 0) || 0;
        if (km < 0) km = 0;
        let total = km * RATE_PER_KM;

        if (displayDistance) displayDistance.innerText = km.toFixed(1) + ' KM';
        if (displayPhase1Cost) displayPhase1Cost.innerText = formatRupiah(total);
        if (displayTotalNow) displayTotalNow.innerText = formatRupiah(total);

        // Dynamic Phase 2 calculation in form preview
        const displayPhase2El = document.getElementById('displayPhase2Cost');
        if (displayPhase2El && destSelect && destSelect.selectedIndex >= 0) {
            const selectedOpt = destSelect.options[destSelect.selectedIndex];
            const destLat = parseFloat(selectedOpt?.getAttribute('data-lat')) || 0;
            const destLng = parseFloat(selectedOpt?.getAttribute('data-lng')) || 0;
            const originCity = (senderCityInput?.value || '').trim();
            const originPort = getClosestPortForCity(originCity);
            const portCoord = PORT_COORDINATES[originPort] || PORT_COORDINATES['Port of Tanjung Priok (Jakarta, IDTPP)'];

            if (destLat !== 0 && destLng !== 0) {
                const distSeaKm = calculateHaversineKm(portCoord.lat, portCoord.lng, destLat, destLng);
                const weightKg = parseFloat(document.getElementById('weight_kg')?.value) || 10.0;
                const baseFee = 1200000;
                const distFee = distSeaKm * 650;
                const weightFee = Math.max(1, weightKg) * 1500;
                const calcTotal = Math.max(1500000, Math.round((baseFee + distFee + weightFee) / 10000) * 10000);

                displayPhase2El.innerHTML = `${formatRupiah(calcTotal)}<br><span class="text-[10px] font-normal text-slate-500">(Setelah Tiba di Hub)</span>`;
            } else {
                displayPhase2El.innerHTML = `Rp 2.500.000<br><span class="text-[10px] font-normal text-slate-500">(Setelah Tiba di Hub)</span>`;
            }
        }
    }

    // Toggle Jenis Pengiriman Internasional vs Domestik
    function toggleDestinationType() {
        if (!radioInternational || !radioDomestic) return;
        if (radioInternational.checked) {
            if (labelInternational) labelInternational.className = 'cursor-pointer border-2 rounded-xl p-3.5 flex items-start gap-3 transition-all border-cyan-500 bg-cyan-50/40 shadow-xs';
            if (labelDomestic) labelDomestic.className = 'cursor-pointer border-2 rounded-xl p-3.5 flex items-start gap-3 transition-all border-slate-300 bg-white hover:border-slate-400';
            if (phase2Row) phase2Row.style.display = 'flex';
        } else {
            if (labelDomestic) labelDomestic.className = 'cursor-pointer border-2 rounded-xl p-3.5 flex items-start gap-3 transition-all border-emerald-500 bg-emerald-50/40 shadow-xs';
            if (labelInternational) labelInternational.className = 'cursor-pointer border-2 rounded-xl p-3.5 flex items-start gap-3 transition-all border-slate-300 bg-white hover:border-slate-400';
            if (phase2Row) phase2Row.style.display = 'none';
        }

        syncDestinationOptions(true);
        updateSummaryState();
    }

    // Handler Pemilihan Cepat dari Dropdown
    function handleQuickSelectCity(cityName) {
        if (!cityName) return;
        if (senderCityInput) senderCityInput.value = cityName;

        const cityObj = INDONESIA_CITIES.find(c => c.name === cityName);
        const dist = cityObj ? cityObj.dist : 15.0;

        applySelectedCity(cityName, dist, true);
    }

    // Handler Ketik Manual Kota Asal
    function handleCityInput(val) {
        const text = (val || '').trim();
        if (!text) {
            if (quickOriginSelect) quickOriginSelect.value = '';
            updateSummaryState();
            return;
        }

        const lower = text.toLowerCase();
        const match = INDONESIA_CITIES.find(c => {
            const cityNameOnly = c.name.split(',')[0].toLowerCase().trim();
            return lower.includes(cityNameOnly) || cityNameOnly.includes(lower);
        });

        if (match) {
            if (quickOriginSelect) {
                for (let i = 0; i < quickOriginSelect.options.length; i++) {
                    if (quickOriginSelect.options[i].value === match.name) {
                        quickOriginSelect.selectedIndex = i;
                        break;
                    }
                }
            }
            applySelectedCity(text, match.dist, false);
        } else {
            applySelectedCity(text, 15.0, false);
        }
    }

    // Menerapkan Data Kota Asal Terpilih ke Formulir & Kalkulasi
    function applySelectedCity(cityName, defaultDist, notify = true) {
        if (distanceInput) {
            distanceInput.value = parseFloat(defaultDist).toFixed(1);
        }

        syncDestinationOptions(true);
        updateSummaryState();

        if (notify && cityAutoDetectNotice && autoDetectMessage) {
            autoDetectMessage.innerText = `Kota asal "${cityName}" dipilih! Pelabuhan hub dan tujuan otomatis disinkronkan (Estimasi jemput: ${defaultDist} KM).`;
            cityAutoDetectNotice.classList.remove('hidden');
        }
    }

    function setOriginCity(cityName, defaultDist, notify = true) {
        if (senderCityInput) senderCityInput.value = cityName;
        if (quickOriginSelect) {
            for (let i = 0; i < quickOriginSelect.options.length; i++) {
                if (quickOriginSelect.options[i].value === cityName) {
                    quickOriginSelect.selectedIndex = i;
                    break;
                }
            }
        }
        applySelectedCity(cityName, defaultDist, notify);
    }

    function checkCityDistance(val) {
        handleCityInput(val);
    }

    // Perbarui Tampilan Status Ringkasan Biaya (Kosong vs Aktif)
    function updateSummaryState() {
        const cityName = (senderCityInput?.value || '').trim();

        if (!cityName) {
            if (emptyCostSummary) emptyCostSummary.classList.remove('hidden');
            if (activeCostSummary) activeCostSummary.classList.add('hidden');
            if (autoHubInfoCard) autoHubInfoCard.classList.add('hidden');
        } else {
            if (emptyCostSummary) emptyCostSummary.classList.add('hidden');
            if (activeCostSummary) activeCostSummary.classList.remove('hidden');
            if (autoHubInfoCard) autoHubInfoCard.classList.remove('hidden');

            const port = getClosestPortForCity(cityName);
            if (detectedPortName) detectedPortName.innerText = port;
            if (displayClosestPort) displayClosestPort.innerText = port;

            const km = parseFloat(distanceInput ? distanceInput.value : 12.0) || 12.0;
            const total = km * RATE_PER_KM;

            if (autoDistanceBadge) autoDistanceBadge.innerText = km.toFixed(1) + ' KM';
            if (autoCostBadge) autoCostBadge.innerText = formatRupiah(total);
        }

        updateRouteConnectionDisplay();
        recalculate();
    }

    function renderIslandChips(islandKey) {
        const container = document.getElementById('cityChipsContainer');
        if (!container) return;

        let cities = [];
        if (islandKey === 'populer') {
            cities = INDONESIA_CITIES.filter(c => c.popular);
        } else {
            cities = INDONESIA_CITIES.filter(c => c.island === islandKey);
        }

        container.innerHTML = cities.map(c => `
            <button type="button" onclick="setOriginCity('${c.name}', ${c.dist})"
                class="city-chip px-2.5 py-1 rounded-md bg-white hover:bg-cyan-50 hover:border-cyan-400 text-slate-700 hover:text-cyan-700 border border-slate-200 transition-all font-medium text-xs shadow-2xs whitespace-nowrap flex items-center gap-1">
                <i class="fa-solid fa-location-dot text-slate-400 text-[10px]"></i>
                <span>${c.name.split(',')[0]}</span>
                <span class="text-[10px] text-cyan-600 font-bold bg-cyan-50 px-1 rounded">(${c.dist}km)</span>
            </button>
        `).join('');
    }

    function switchIslandTab(islandKey) {
        const tabs = ['populer', 'jawa', 'sumatera', 'kalimantan', 'sulawesi', 'bali_nusra', 'maluku_papua'];
        tabs.forEach(t => {
            const btn = document.getElementById(`tabBtn_${t}`);
            if (btn) {
                if (t === islandKey) {
                    btn.className = "island-tab-btn px-2.5 py-1 rounded-md font-bold text-xs shrink-0 transition-all bg-cyan-600 text-white shadow-sm";
                } else {
                    btn.className = "island-tab-btn px-2.5 py-1 rounded-md font-semibold text-xs shrink-0 transition-all bg-slate-100 text-slate-700 hover:bg-slate-200";
                }
            }
        });
        renderIslandChips(islandKey);
    }

    function openCityModal() {
        const modal = document.getElementById('cityModalBackdrop');
        if (modal) {
            modal.classList.remove('hidden');
            renderModalCities();
            setTimeout(() => {
                const searchInput = document.getElementById('modalCitySearch');
                if (searchInput) searchInput.focus();
            }, 100);
        }
    }

    function closeCityModal() {
        const modal = document.getElementById('cityModalBackdrop');
        if (modal) modal.classList.add('hidden');
    }

    function filterModalByIsland(island) {
        currentModalFilterIsland = island;
        const tabs = ['all', 'jawa', 'sumatera', 'kalimantan', 'sulawesi', 'bali_nusra', 'maluku_papua'];
        tabs.forEach(t => {
            const btn = document.getElementById(`modalTab_${t}`);
            if (btn) {
                if (t === island) {
                    btn.className = "modal-tab-btn px-2.5 py-1 rounded-md font-bold bg-cyan-600 text-white text-xs";
                } else {
                    btn.className = "modal-tab-btn px-2.5 py-1 rounded-md font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs";
                }
            }
        });
        renderModalCities();
    }

    function filterCityModal(query) {
        renderModalCities(query);
    }

    function renderModalCities(query = '') {
        const container = document.getElementById('modalCityListContainer');
        const countEl = document.getElementById('modalCityCount');
        if (!container) return;

        const q = (query || document.getElementById('modalCitySearch')?.value || '').toLowerCase().trim();
        let list = INDONESIA_CITIES;

        if (currentModalFilterIsland !== 'all') {
            list = list.filter(c => c.island === currentModalFilterIsland);
        }

        if (q) {
            list = list.filter(c => c.name.toLowerCase().includes(q) || c.province.toLowerCase().includes(q));
        }

        if (countEl) {
            countEl.innerText = `${list.length} Kota Ditemukan`;
        }

        if (list.length === 0) {
            container.innerHTML = `
                <div class="col-span-full py-8 text-center text-slate-400">
                    <i class="fa-solid fa-city text-2xl mb-2 text-slate-300"></i>
                    <p class="text-xs font-semibold">Tidak menemukan kota dengan kata kunci "${query}".</p>
                    <p class="text-[11px] text-slate-400 mt-1">Anda tetap dapat mengetikkan nama kota secara langsung pada formulir.</p>
                </div>
            `;
            return;
        }

        container.innerHTML = list.map(c => `
            <button type="button" onclick="selectCityFromModal('${c.name}', ${c.dist})"
                class="p-2.5 rounded-xl border border-slate-200 hover:border-cyan-500 bg-white hover:bg-cyan-50/50 text-left transition-all group flex items-start justify-between shadow-2xs">
                <div>
                    <div class="text-xs font-bold text-slate-900 group-hover:text-cyan-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-location-dot text-cyan-600 text-[11px]"></i>
                        <span>${c.name.split(',')[0]}</span>
                    </div>
                    <div class="text-[10px] text-slate-500 font-medium mt-0.5">${c.province}</div>
                </div>
                <div class="text-right shrink-0 ml-2">
                    <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-bold bg-cyan-100 text-cyan-800">
                        ${c.dist} KM
                    </span>
                    <div class="text-[9px] text-slate-400 mt-0.5">${formatRupiah(c.dist * RATE_PER_KM)}</div>
                </div>
            </button>
        `).join('');
    }

    function selectCityFromModal(name, dist) {
        setOriginCity(name, dist);
        closeCityModal();
    }

    function initCityDatalist() {
        const datalist = document.getElementById('citySuggestions');
        if (!datalist) return;
        datalist.innerHTML = INDONESIA_CITIES.map(c => `<option value="${c.name}">`).join('');
    }

    function autoDetectLocation() {
        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung deteksi lokasi otomatis. Silakan pilih dari dropdown kota atau ketik manual.');
            return;
        }

        if (gpsIcon) gpsIcon.className = 'fa-solid fa-spinner fa-spin text-cyan-600';
        if (gpsStatusText) gpsStatusText.innerText = 'Mendeteksi Koordinat...';

        navigator.geolocation.getCurrentPosition(
            async (position) => {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;

                let detectedCity = '';
                let detectedDist = 12.0;

                try {
                    const controller = new AbortController();
                    const timeoutId = setTimeout(() => controller.abort(), 4000);

                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&zoom=14&addressdetails=1`, {
                        signal: controller.signal
                    });
                    clearTimeout(timeoutId);

                    if (res.ok) {
                        const data = await res.json();
                        const addr = data.address || {};
                        const city = addr.city || addr.town || addr.city_district || addr.county || addr.state_district || 'Kota Penjemputan';
                        const state = addr.state || 'Indonesia';
                        detectedCity = `${city}, ${state}`;
                    }
                } catch (e) {
                    console.log('Reverse geocode fallback:', e);
                }

                if (!detectedCity) {
                    const gpsAnchors = [
                        { name: 'Banda Aceh, Aceh', lat: 5.54, lon: 95.32, dist: 15.0 },
                        { name: 'Medan, Sumatera Utara', lat: 3.59, lon: 98.67, dist: 15.0 },
                        { name: 'Pekanbaru, Riau', lat: 0.51, lon: 101.45, dist: 16.0 },
                        { name: 'Batam, Kepulauan Riau', lat: 1.13, lon: 104.05, dist: 10.0 },
                        { name: 'Padang, Sumatera Barat', lat: -0.95, lon: 100.35, dist: 12.0 },
                        { name: 'Palembang, Sumatera Selatan', lat: -2.97, lon: 104.77, dist: 16.0 },
                        { name: 'Jakarta Utara, DKI Jakarta', lat: -6.13, lon: 106.88, dist: 12.0 },
                        { name: 'Bandung, Jawa Barat', lat: -6.91, lon: 107.60, dist: 28.0 },
                        { name: 'Semarang, Jawa Tengah', lat: -6.99, lon: 110.42, dist: 10.5 },
                        { name: 'Yogyakarta, DI Yogyakarta', lat: -7.80, lon: 110.36, dist: 20.0 },
                        { name: 'Surabaya, Jawa Timur', lat: -7.25, lon: 112.75, dist: 14.0 },
                        { name: 'Denpasar, Bali', lat: -8.67, lon: 115.21, dist: 14.0 },
                        { name: 'Banjarmasin, Kalimantan Selatan', lat: -3.31, lon: 114.59, dist: 12.0 },
                        { name: 'Balikpapan, Kalimantan Timur', lat: -1.26, lon: 116.83, dist: 12.0 },
                        { name: 'Makassar, Sulawesi Selatan', lat: -5.14, lon: 119.43, dist: 12.0 },
                        { name: 'Manado, Sulawesi Utara', lat: 1.47, lon: 124.84, dist: 12.0 },
                        { name: 'Ambon, Maluku', lat: -3.69, lon: 128.18, dist: 12.0 },
                        { name: 'Jayapura, Papua', lat: -2.53, lon: 140.71, dist: 14.0 }
                    ];

                    let closest = gpsAnchors[0];
                    let minDiff = Infinity;
                    gpsAnchors.forEach(h => {
                        const d = Math.hypot(h.lat - lat, h.lon - lon);
                        if (d < minDiff) {
                            minDiff = d;
                            closest = h;
                        }
                    });

                    detectedCity = closest.name;
                    detectedDist = closest.dist;
                } else {
                    const lower = detectedCity.toLowerCase();
                    const match = INDONESIA_CITIES.find(c => {
                        const cName = c.name.split(',')[0].toLowerCase().trim();
                        return lower.includes(cName);
                    });
                    detectedDist = match ? match.dist : 15.0;
                }

                setOriginCity(detectedCity, detectedDist, false);

                if (gpsIcon) gpsIcon.className = 'fa-solid fa-circle-check text-emerald-600';
                if (gpsStatusText) gpsStatusText.innerText = '📍 Lokasi Terdeteksi';

                if (cityAutoDetectNotice && autoDetectMessage) {
                    autoDetectMessage.innerText = `Lokasi Anda berhasil terdeteksi via GPS: "${detectedCity}" (Jarak: ${detectedDist} KM)`;
                    cityAutoDetectNotice.classList.remove('hidden');
                }

                setTimeout(() => {
                    if (gpsIcon) gpsIcon.className = 'fa-solid fa-location-crosshairs text-cyan-600';
                    if (gpsStatusText) gpsStatusText.innerText = '📍 Deteksi Lokasi (GPS)';
                }, 4000);
            },
            (error) => {
                console.warn('Geolocation error:', error);
                if (gpsIcon) gpsIcon.className = 'fa-solid fa-circle-exclamation text-rose-500';
                if (gpsStatusText) gpsStatusText.innerText = 'Izin Lokasi Belum Aktif';

                if (cityAutoDetectNotice && autoDetectMessage) {
                    autoDetectMessage.innerText = 'Akses GPS belum diizinkan. Silakan pilih dari dropdown kota asal atau tombol "📋 Semua Kota Indonesia".';
                    cityAutoDetectNotice.className = 'mt-2 p-2.5 rounded-lg bg-amber-50 border border-amber-300 text-amber-900 text-[11px] flex items-center justify-between shadow-sm';
                    cityAutoDetectNotice.classList.remove('hidden');
                }

                setTimeout(() => {
                    if (gpsIcon) gpsIcon.className = 'fa-solid fa-location-crosshairs text-cyan-600';
                    if (gpsStatusText) gpsStatusText.innerText = '📍 Deteksi Lokasi (GPS)';
                }, 4000);
            },
            { enableHighAccuracy: true, timeout: 6000, maximumAge: 30000 }
        );
    }

    // Modal Konfirmasi 1 (Review) & Konfirmasi 2 (Submit Bayar)
    function openReviewConfirmationModal() {
        const form = document.getElementById('pickupForm');
        if (!form) return;

        if (!form.reportValidity()) {
            return;
        }

        const senderName = document.getElementById('sender_name')?.value || '-';
        const senderEmail = document.getElementById('sender_email')?.value || '-';
        const senderCity = document.getElementById('sender_city')?.value || '-';
        const cargoType = document.getElementById('cargo_type')?.value || '-';
        const itemQty = document.getElementById('item_quantity')?.value || '1';
        const weightKg = document.getElementById('weight_kg')?.value || '0';
        const receiverName = document.getElementById('receiver_name')?.value || '-';
        const destAddress = document.getElementById('destination_address')?.value || '-';
        const destLocationText = destSelect ? destSelect.options[destSelect.selectedIndex]?.text : '-';
        const isIntl = radioInternational ? radioInternational.checked : true;
        const km = parseFloat(distanceInput?.value) || 12.0;
        const total = km * RATE_PER_KM;
        const port = getClosestPortForCity(senderCity);

        document.getElementById('revSenderName').innerText = senderName;
        document.getElementById('revSenderEmail').innerText = senderEmail;
        document.getElementById('revSenderCity').innerText = senderCity;
        document.getElementById('revClosestPort').innerText = port;
        document.getElementById('revDistance').innerText = km.toFixed(1) + ' KM';
        document.getElementById('revCargoType').innerText = cargoType;
        document.getElementById('revItemQty').innerText = itemQty + ' Koli / Unit';
        document.getElementById('revWeight').innerText = weightKg + ' KG';
        document.getElementById('revScope').innerText = isIntl ? 'Internasional (Kapal Kargo Luar Negeri)' : 'Domestik (Antar Kota / Dalam Negeri)';
        document.getElementById('revDestLocation').innerText = destLocationText;
        document.getElementById('revReceiverName').innerText = receiverName;
        document.getElementById('revDestAddress').innerText = destAddress;
        document.getElementById('revTotalAmount').innerText = formatRupiah(total);

        const modal = document.getElementById('reviewModalBackdrop');
        if (modal) modal.classList.remove('hidden');
    }

    function closeReviewModal() {
        const modal = document.getElementById('reviewModalBackdrop');
        if (modal) modal.classList.add('hidden');
    }

    function submitToPayment() {
        const form = document.getElementById('pickupForm');
        if (form) {
            form.submit();
        }
    }

    // Inisialisasi saat Halaman Dimuat
    document.addEventListener('DOMContentLoaded', () => {
        initCityDatalist();
        renderIslandChips('populer');
        toggleDestinationType();
        renderDestinationAddressPresets();
        updateSummaryState();
    });

    initCityDatalist();
    renderIslandChips('populer');
    toggleDestinationType();
    renderDestinationAddressPresets();
    updateSummaryState();
</script>
@endsection
