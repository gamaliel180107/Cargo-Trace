@extends('layouts.guest')

@section('content')
<h3 class="text-lg font-bold text-white mb-6 text-center">{{ __('cargo.login_title') }}</h3>

@if (session('status'))
    <div class="mb-4 text-xs font-medium text-emerald-400 bg-emerald-950/40 border border-emerald-800 p-3 rounded-lg">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 text-xs text-rose-400 bg-rose-950/40 border border-rose-800 p-3 rounded-lg">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf

    <div>
        <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">{{ __('cargo.email') }}</label>
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                <i class="fa-regular fa-envelope text-xs"></i>
            </span>
            <input id="email" name="email" type="email" required autocomplete="email" autofocus
                value="{{ old('email', 'admin@cargotrace.com') }}"
                class="w-full bg-slate-800/80 border border-slate-700 rounded-lg pl-9 pr-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors">
        </div>
    </div>

    <div>
        <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">{{ __('cargo.password') }}</label>
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                <i class="fa-solid fa-lock text-xs"></i>
            </span>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                value="password123"
                class="w-full bg-slate-800/80 border border-slate-700 rounded-lg pl-9 pr-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors">
        </div>
    </div>

    <div class="flex items-center justify-between text-xs text-slate-400 pt-1">
        <label class="flex items-center cursor-pointer">
            <input type="checkbox" name="remember" class="w-3.5 h-3.5 rounded bg-slate-800 border-slate-700 text-cyan-600 focus:ring-cyan-500">
            <span class="ml-2">{{ __('cargo.remember_me') }}</span>
        </label>
    </div>

    <button type="submit" class="w-full mt-2 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-semibold py-2.5 px-4 rounded-lg shadow-lg shadow-cyan-600/20 transition-all text-sm">
        {{ __('cargo.login_btn') }}
    </button>
</form>

<!-- Demo Accounts Helper -->
<div class="mt-6 pt-6 border-t border-slate-800">
    <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2 text-center">{{ __('cargo.demo_creds') }}</div>
    <div class="grid grid-cols-3 gap-2">
        <button type="button" onclick="fillCreds('admin@cargotrace.com')" class="text-[11px] bg-slate-800 hover:bg-slate-700 text-slate-300 py-1.5 px-2 rounded border border-slate-700 transition text-center truncate">
            Admin
        </button>
        <button type="button" onclick="fillCreds('operator1@cargotrace.com')" class="text-[11px] bg-slate-800 hover:bg-slate-700 text-slate-300 py-1.5 px-2 rounded border border-slate-700 transition text-center truncate">
            Operator
        </button>
        <button type="button" onclick="fillCreds('customer1@cargotrace.com')" class="text-[11px] bg-slate-800 hover:bg-slate-700 text-slate-300 py-1.5 px-2 rounded border border-slate-700 transition text-center truncate">
            Customer
        </button>
    </div>
</div>

<div class="mt-6 text-center text-xs text-slate-400">
    {{ __('cargo.need_account') }} 
    <a href="{{ route('register') }}" class="font-medium text-cyan-400 hover:underline">{{ __('cargo.nav_register') }}</a>
</div>

<script>
    function fillCreds(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password123';
    }
</script>
@endsection
