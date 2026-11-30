@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ __('cargo.audit_title') }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ __('cargo.audit_subtitle') }}</p>
        </div>
        <span class="text-[10px] font-bold uppercase tracking-wider bg-purple-100 text-purple-800 border border-purple-200 px-2 py-1 rounded">
            {{ __('cargo.admin_only') }}
        </span>
    </div>

    <!-- Filter Card -->
    <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
        <form method="GET" action="{{ route('audit_logs.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">{{ __('cargo.filter_action') }}</label>
                <select name="action" class="w-full py-1.5 px-3 bg-slate-50 border border-slate-200 rounded-lg">
                    <option value="">{{ __('cargo.filter_all_actions') }}</option>
                    @foreach ($actions as $act)
                        <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ $act }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">{{ __('cargo.filter_entity') }}</label>
                <input type="text" name="entity_type" value="{{ request('entity_type') }}" placeholder="{{ __('cargo.filter_entity_ph') }}" class="w-full py-1.5 px-3 bg-slate-50 border border-slate-200 rounded-lg">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">{{ __('cargo.filter_keywords') }}</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('cargo.filter_keywords_ph') }}" class="w-full py-1.5 px-3 bg-slate-50 border border-slate-200 rounded-lg">
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-medium py-1.5 px-3 rounded-lg transition-colors">
                    {{ __('cargo.filter_logs') }}
                </button>
                <a href="{{ route('audit_logs.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-medium py-1.5 px-3 rounded-lg transition-colors">
                    {{ __('cargo.reset_filters') }}
                </a>
            </div>
        </form>
    </div>

    <!-- Audit Logs Table -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase tracking-wider font-semibold border-b border-slate-200">
                        <th class="py-3 px-4">{{ __('cargo.col_timestamp') }}</th>
                        <th class="py-3 px-4">{{ __('cargo.col_actor') }}</th>
                        <th class="py-3 px-4">{{ __('cargo.col_action') }}</th>
                        <th class="py-3 px-4">{{ __('cargo.col_entity') }}</th>
                        <th class="py-3 px-4">{{ __('cargo.col_entity_id') }}</th>
                        <th class="py-3 px-4">{{ __('cargo.col_ip') }}</th>
                        <th class="py-3 px-4">{{ __('cargo.col_data_changes') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 font-mono text-[11px] text-slate-500 whitespace-nowrap">
                                {{ $log->created_at?->format('d M Y H:i:s') }}
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-900">
                                {{ $log->user?->name ?? __('cargo.system_anon') }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-800 border border-slate-200">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-600 text-[11px]">
                                {{ class_basename($log->entity_type) }}
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-marine-700">
                                #{{ $log->entity_id }}
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-500 text-[11px]">
                                {{ $log->ip_address ?? '-' }}
                            </td>
                            <td class="py-3 px-4">
                                @if ($log->old_values || $log->new_values)
                                    <details class="cursor-pointer">
                                        <summary class="text-marine-600 hover:underline font-semibold text-[11px]">{{ __('cargo.view_json_diff') }}</summary>
                                        <div class="mt-2 p-2 bg-slate-900 text-slate-200 rounded text-[10px] font-mono max-w-sm overflow-x-auto">
                                            @if ($log->old_values)
                                                <div class="text-rose-400 font-bold mb-1">{{ __('cargo.old_values') }}</div>
                                                <pre class="mb-2">{{ json_encode($log->old_values, JSON_PRETTY_PRINT) }}</pre>
                                            @endif
                                            @if ($log->new_values)
                                                <div class="text-emerald-400 font-bold mb-1">{{ __('cargo.new_values') }}</div>
                                                <pre>{{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}</pre>
                                            @endif
                                        </div>
                                    </details>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                {{ __('cargo.no_audit_logs') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="p-4 border-t border-slate-200 bg-slate-50">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
