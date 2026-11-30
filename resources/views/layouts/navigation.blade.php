<nav class="bg-marine-900 border-b border-marine-800 text-white sticky top-0 z-50 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Brand & Primary Nav -->
            <div class="flex items-center space-x-6 sm:space-x-8">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 group">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-ship text-white text-base"></i>
                    </div>
                    <span class="font-extrabold text-lg tracking-tight bg-gradient-to-r from-white via-slate-100 to-cyan-300 bg-clip-text text-transparent">
                        CargoTrace
                    </span>
                    <span class="text-[10px] font-semibold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 px-1.5 py-0.5 rounded tracking-wider uppercase hidden sm:inline-block">
                        SE-Asia &rarr; Europe
                    </span>
                </a>

                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-marine-800 text-white' : 'text-slate-300 hover:bg-marine-800 hover:text-white' }} transition-colors">
                        <i class="fa-solid fa-chart-line mr-1.5 text-xs text-cyan-400"></i> {{ __('cargo.nav_dashboard') }}
                    </a>
                    <a href="{{ route('shipments.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('shipments.*') ? 'bg-marine-800 text-white' : 'text-slate-300 hover:bg-marine-800 hover:text-white' }} transition-colors">
                        <i class="fa-solid fa-boxes-packing mr-1.5 text-xs text-cyan-400"></i> {{ __('cargo.nav_shipments') }}
                    </a>
                    <a href="{{ route('tracking.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('tracking.*') ? 'bg-marine-800 text-white' : 'text-slate-300 hover:bg-marine-800 hover:text-white' }} transition-colors">
                        <i class="fa-solid fa-location-crosshairs mr-1.5 text-xs text-cyan-400"></i> {{ __('cargo.nav_tracking') }}
                    </a>
                    @if (auth()->check() && auth()->user()->isCustomer())
                        <a href="{{ route('pickup.create') }}" class="px-3 py-2 rounded-md text-sm font-semibold {{ request()->routeIs('pickup.create') || request()->routeIs('pickup.payment') ? 'bg-cyan-500 text-white shadow-sm' : 'text-cyan-300 hover:bg-marine-800 hover:text-white border border-cyan-500/40 bg-cyan-950/30' }} transition-colors">
                            <i class="fa-solid fa-truck-ramp-box mr-1.5 text-xs"></i> {{ __('cargo.nav_pickup') }}
                        </a>
                    @endif
                    @if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isOperator()))
                        <a href="{{ route('operator.queue') }}" class="px-3 py-2 rounded-md text-sm font-semibold {{ request()->routeIs('operator.queue') ? 'bg-amber-500 text-slate-900 shadow-sm' : 'text-amber-300 hover:bg-marine-800 hover:text-white border border-amber-500/30' }} transition-colors">
                            <i class="fa-solid fa-truck-fast mr-1.5 text-xs"></i> {{ __('cargo.nav_operator_queue') }}
                        </a>
                    @endif
                    @if (auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('admin.finance') }}" class="px-3 py-2 rounded-md text-sm font-semibold {{ request()->routeIs('admin.finance') ? 'bg-emerald-500 text-white shadow-sm' : 'text-emerald-300 hover:bg-marine-800 hover:text-white border border-emerald-500/30' }} transition-colors">
                            <i class="fa-solid fa-file-invoice-dollar mr-1.5 text-xs"></i> {{ __('cargo.nav_admin_finance') }}
                        </a>
                        <a href="{{ route('audit_logs.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('audit_logs.*') ? 'bg-marine-800 text-white' : 'text-slate-300 hover:bg-marine-800 hover:text-white' }} transition-colors">
                            <i class="fa-solid fa-clipboard-check mr-1.5 text-xs text-cyan-400"></i> {{ __('cargo.nav_audit_logs') }}
                        </a>
                    @endif
                </div>
            </div>

            <!-- Right Controls: Language Toggle, Notifications & User -->
            <div class="flex items-center space-x-3 sm:space-x-4">
                <!-- Language Switcher (ID / EN) -->
                <div class="flex items-center bg-marine-800/90 rounded-lg p-0.5 border border-marine-700/80 text-xs font-semibold shadow-inner">
                    <a href="{{ route('lang.switch', 'id') }}" 
                       class="px-2 py-1 rounded {{ app()->getLocale() === 'id' ? 'bg-cyan-500 text-white font-bold shadow-sm' : 'text-slate-300 hover:text-white' }} transition-all flex items-center gap-1"
                       title="Bahasa Indonesia">
                        <span>🇮🇩</span> <span class="text-[11px]">ID</span>
                    </a>
                    <a href="{{ route('lang.switch', 'en') }}" 
                       class="px-2 py-1 rounded {{ app()->getLocale() === 'en' ? 'bg-cyan-500 text-white font-bold shadow-sm' : 'text-slate-300 hover:text-white' }} transition-all flex items-center gap-1"
                       title="English">
                        <span>🇬🇧</span> <span class="text-[11px]">EN</span>
                    </a>
                </div>

                @auth
                    <!-- Notifications Link with dynamic unread count -->
                    @php
                        $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                    @endphp
                    <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-full text-slate-300 hover:text-white hover:bg-marine-800 transition-colors" title="{{ __('cargo.nav_notifications') }}">
                        <i class="fa-regular fa-bell text-lg"></i>
                        @if ($unreadCount > 0)
                            <span class="absolute top-1 right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-rose-500 text-[9px] font-bold text-white items-center justify-center">
                                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                </span>
                            </span>
                        @endif
                    </a>

                    <!-- User Profile & Role Badge -->
                    <div class="flex items-center space-x-3 pl-2 border-l border-marine-800">
                        <div class="text-right hidden sm:block">
                            <div class="text-xs font-semibold text-white leading-tight">{{ auth()->user()->name }}</div>
                            <div class="flex items-center justify-end mt-0.5">
                                @if (auth()->user()->isAdmin())
                                    <span class="text-[10px] font-bold uppercase tracking-wider bg-purple-500/20 text-purple-300 border border-purple-500/40 px-1.5 py-0.2 rounded">{{ __('cargo.role_admin') }}</span>
                                @elseif (auth()->user()->isOperator())
                                    <span class="text-[10px] font-bold uppercase tracking-wider bg-blue-500/20 text-blue-300 border border-blue-500/40 px-1.5 py-0.2 rounded">{{ __('cargo.role_operator') }}</span>
                                @else
                                    <span class="text-[10px] font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 px-1.5 py-0.2 rounded">{{ __('cargo.role_customer') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Logout Form -->
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-rose-300 hover:bg-marine-800 transition-colors" title="{{ __('cargo.nav_logout') }}">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-300 hover:text-white">{{ __('cargo.nav_login') }}</a>
                    <a href="{{ route('register') }}" class="text-sm font-medium bg-cyan-600 hover:bg-cyan-500 text-white px-3 py-1.5 rounded-lg transition-colors">{{ __('cargo.nav_register') }}</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
