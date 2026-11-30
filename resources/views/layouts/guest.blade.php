<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'CargoTrace') }} — Authentication</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="relative min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 font-sans text-slate-100 antialiased overflow-x-hidden">
    <!-- Global Logistics Full-Screen Background Image -->
    <div class="fixed inset-0 z-0 bg-cover bg-center bg-no-repeat transform scale-105" 
         style="background-image: url('{{ asset('images/global-logistics-bg.jpg') }}');">
    </div>

    <!-- Multi-Layer Dark Gradient & Backdrop Overlay for Crisp Readability -->
    <div class="fixed inset-0 z-0 bg-slate-950/75 backdrop-blur-[3px] bg-gradient-to-t from-slate-950 via-slate-950/70 to-slate-900/60 pointer-events-none"></div>

    <!-- Header / Logo -->
    <div class="relative z-10 sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="inline-flex w-14 h-14 rounded-2xl bg-gradient-to-tr from-cyan-500 to-blue-600 items-center justify-center shadow-2xl mb-4 border border-cyan-300/30 shadow-cyan-500/20">
            <i class="fa-solid fa-ship text-2xl text-white"></i>
        </div>
        <h2 class="text-2xl font-extrabold tracking-tight text-white drop-shadow-md">
            CargoTrace
        </h2>
        <p class="mt-1 text-xs text-slate-300 font-medium drop-shadow">
            Global Shipment Visibility & Tracking Platform
        </p>
    </div>

    <!-- Auth Card Form with Glassmorphism and Distinct Borders -->
    <div class="relative z-10 mt-6 sm:mx-auto sm:w-full sm:max-w-md px-4 sm:px-0">
        <div class="bg-slate-900/85 backdrop-blur-xl py-8 px-6 sm:px-10 shadow-2xl rounded-2xl border border-slate-700/80 shadow-black/60 ring-1 ring-white/10">
            @yield('content')
        </div>
    </div>
</body>
</html>
