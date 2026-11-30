@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ __('cargo.notif_title') }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ __('cargo.notif_subtitle') }}</p>
        </div>
        @if ($notifications->isNotEmpty())
            <form method="POST" action="{{ route('notifications.markAllRead') }}">
                @csrf
                <button type="submit" class="text-xs font-semibold text-marine-600 hover:text-marine-800 bg-marine-50 hover:bg-marine-100 px-3 py-1.5 rounded-lg border border-marine-200 transition-colors">
                    {{ __('cargo.mark_all_read') }}
                </button>
            </form>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden divide-y divide-slate-100">
        @forelse ($notifications as $notification)
            <div class="p-4 flex items-start justify-between gap-4 {{ $notification->is_read ? 'bg-white' : 'bg-cyan-50/40' }} transition-colors">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 {{ $notification->is_read ? 'bg-slate-100 text-slate-400' : 'bg-marine-100 text-marine-600' }}">
                        <i class="fa-regular fa-bell text-xs"></i>
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="text-xs font-bold text-slate-900">{{ $notification->title }}</span>
                            @if (!$notification->is_read)
                                <span class="w-2 h-2 rounded-full bg-cyan-500"></span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-600 mt-0.5">{{ $notification->message }}</p>
                        <div class="text-[10px] text-slate-400 mt-1 flex items-center space-x-2">
                            <span>{{ $notification->created_at?->diffForHumans() }}</span>
                            @if ($notification->shipment)
                                <span>&bull;</span>
                                <a href="{{ route('shipments.show', $notification->shipment_id) }}" class="text-marine-600 hover:underline font-mono">
                                    {{ $notification->shipment->shipment_number }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                @if (!$notification->is_read)
                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                        @csrf
                        <button type="submit" class="text-[11px] text-slate-400 hover:text-slate-600 py-1 px-2 border border-slate-200 rounded hover:bg-slate-50 transition">
                            {{ __('cargo.mark_read') }}
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="p-12 text-center text-slate-400 text-xs">
                <i class="fa-regular fa-bell text-2xl text-slate-300 mb-2 block"></i>
                {{ __('cargo.no_notifications') }}
            </div>
        @endforelse
    </div>

    @if ($notifications->hasPages())
        <div>
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
