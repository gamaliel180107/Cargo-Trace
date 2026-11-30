@extends('layouts.guest')

@section('content')
<h3 class="text-lg font-bold text-white mb-6 text-center">{{ __('cargo.register_title') }}</h3>

@if ($errors->any())
    <div class="mb-4 text-xs text-rose-400 bg-rose-950/40 border border-rose-800 p-3 rounded-lg">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf

    <div>
        <label for="name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">{{ __('cargo.name') }}</label>
        <input id="name" name="name" type="text" required value="{{ old('name') }}"
            placeholder="e.g. PT Nusantara Global Tech"
            class="w-full bg-slate-800/80 border border-slate-700 rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors">
    </div>

    <div>
        <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">{{ __('cargo.email') }}</label>
        <input id="email" name="email" type="email" required value="{{ old('email') }}"
            placeholder="operations@company.com"
            class="w-full bg-slate-800/80 border border-slate-700 rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors">
    </div>

    <div>
        <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">{{ __('cargo.password') }}</label>
        <input id="password" name="password" type="password" required
            class="w-full bg-slate-800/80 border border-slate-700 rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors">
    </div>

    <div>
        <label for="password_confirmation" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">{{ __('cargo.confirm_password') }}</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required
            class="w-full bg-slate-800/80 border border-slate-700 rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors">
    </div>

    <button type="submit" class="w-full mt-4 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-semibold py-2.5 px-4 rounded-lg shadow-lg shadow-cyan-600/20 transition-all text-sm">
        {{ __('cargo.register_btn') }}
    </button>
</form>

<div class="mt-6 text-center text-xs text-slate-400">
    {{ __('cargo.already_have_acc') }} 
    <a href="{{ route('login') }}" class="font-medium text-cyan-400 hover:underline">{{ __('cargo.sign_in_link') ?? __('cargo.login_btn') }}</a>
</div>
@endsection
