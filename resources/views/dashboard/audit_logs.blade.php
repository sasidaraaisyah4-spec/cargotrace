@extends('layouts.dashboard')

@section('title', 'Audit Trail Logs')
@section('header_title', 'System Security: Audit Trail & Integrity Logs')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-[#0B1957]/10 shadow-xl flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#0B1957] flex items-center gap-2">
                <i class="fa-solid fa-shield-halved text-[#0B1957]"></i>
                <span>Audit Trail & Activity Log</span>
            </h2>
            <p class="text-xs text-[#0B1957]/60 font-medium mt-0.5">Catatan seluruh aksi, perubahan status kargo, aktor, waktu, dan IP address.</p>
        </div>
        <div class="px-4 py-2 rounded-2xl bg-[#D1E8FF] text-[#0B1957] text-xs font-bold font-mono">
            {{ $logs->total() }} Log Recorded
        </div>
    </div>

    <!-- Audit Logs Table -->
    <div class="bg-white p-7 rounded-3xl border border-[#0B1957]/10 shadow-xl overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#0B1957]/10 text-[#0B1957]/60 font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">Waktu (WIB)</th>
                        <th class="py-3 px-4">Aktor Pengubah</th>
                        <th class="py-3 px-4">Aksi (Action)</th>
                        <th class="py-3 px-4">Target Entitas</th>
                        <th class="py-3 px-4">Perubahan Nilai (Old &rarr; New)</th>
                        <th class="py-3 px-4">IP & Client</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#0B1957]/5 font-medium">
                    @forelse($logs as $log)
                        <tr class="hover:bg-[#F8F3EA]/70 transition">
                            <td class="py-3.5 px-4 font-mono text-[11px] text-[#0B1957]/80 whitespace-nowrap">
                                {{ $log->created_at->isoFormat('D MMM Y, HH:mm:ss') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-[#0B1957] block">{{ $log->user->name ?? 'System' }}</span>
                                <span class="text-[10px] text-[#0B1957]/50 uppercase font-mono">{{ $log->user->role ?? 'Console' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase font-mono bg-[#D1E8FF] text-[#0B1957]">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-[11px] text-[#0B1957]">
                                <span class="block font-bold">{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</span>
                            </td>
                            <td class="py-3.5 px-4 max-w-xs text-[11px]">
                                @if($log->new_values)
                                    <pre class="bg-[#F8F3EA] p-2 rounded-xl text-[10px] font-mono overflow-x-auto text-[#0B1957] border border-[#0B1957]/10">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                @else
                                    <span class="text-slate-400">None</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-mono text-[10px] text-[#0B1957]/60">
                                <span class="block font-bold text-[#0B1957]">{{ $log->ip_address ?? '127.0.0.1' }}</span>
                                <span class="truncate block max-w-[120px]">{{ $log->user_agent }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-[#0B1957]/50">Belum ada audit log.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 pt-4 border-t border-[#0B1957]/10">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
