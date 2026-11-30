<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CargoTrace') }} — Global Shipment Visibility</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        marine: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0284c7',
                            600: '#0369a1',
                            700: '#075985',
                            800: '#0c4a6e',
                            900: '#0f172a',
                        }
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Leaflet.js CDN -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        .leaflet-container {
            font-family: 'Inter', sans-serif;
            border-radius: 0.75rem;
            z-index: 10;
        }
    </style>
</head>
<body class="relative min-h-screen flex flex-col font-sans antialiased text-slate-800 bg-slate-950">
    <!-- Global Logistics Cinematic Background Image -->
    <div class="fixed inset-0 z-0 bg-cover bg-center bg-no-repeat pointer-events-none"
         style="background-image: url('{{ asset('images/global-logistics-bg.jpg') }}'); background-attachment: fixed;">
    </div>

    <!-- Soft Overlay Gradient to ensure contrast, clarity, and crisp blocks -->
    <div class="fixed inset-0 z-0 bg-slate-950/70 backdrop-blur-[2px] pointer-events-none"></div>

    <div class="relative z-10 flex flex-col min-h-screen">
        <!-- Navigation Bar -->
        @include('layouts.navigation')

        <!-- Flash Notification Banners -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
            @if (session('success'))
                <div class="rounded-xl bg-emerald-950/80 border-2 border-emerald-500/80 backdrop-blur-md p-4 mb-4 flex items-center justify-between shadow-lg">
                    <div class="flex items-center space-x-3 text-emerald-200">
                        <i class="fa-solid fa-circle-check text-emerald-400 text-lg"></i>
                        <span class="text-sm font-semibold">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-200">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl bg-rose-950/80 border-2 border-rose-500/80 backdrop-blur-md p-4 mb-4 flex items-center justify-between shadow-lg">
                    <div class="flex items-center space-x-3 text-rose-200">
                        <i class="fa-solid fa-triangle-exclamation text-rose-400 text-lg"></i>
                        <span class="text-sm font-semibold">{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-400 hover:text-rose-200">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl bg-rose-950/80 border-2 border-rose-500/80 backdrop-blur-md p-4 mb-4 shadow-lg">
                    <div class="flex items-center space-x-2 text-rose-200 mb-2">
                        <i class="fa-solid fa-circle-exclamation text-rose-400"></i>
                        <span class="text-sm font-bold">Periksa kesalahan input berikut:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs text-rose-300 space-y-1">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Main Content Body -->
        <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-6">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-slate-900/90 backdrop-blur-md border-t border-slate-700/80 py-6 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-300 space-y-2 sm:space-y-0">
                <div class="flex items-center space-x-2">
                    <span class="font-bold text-cyan-400 tracking-tight flex items-center gap-1.5">
                        <i class="fa-solid fa-anchor text-cyan-400"></i> CargoTrace
                    </span>
                    <span>— Global Shipment Visibility Platform</span>
                </div>
                <div>
                    Koridor Maritim & Darat &bull; Asia Tenggara &rarr; Eropa
                </div>
            </div>
        </footer>
    </div>
            </div>
            <div>
                Data & Map attribution: &copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" class="hover:underline text-marine-600">OpenStreetMap</a> contributors | Weather: <a href="https://open-meteo.com" target="_blank" class="hover:underline text-marine-600">Open-Meteo</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
