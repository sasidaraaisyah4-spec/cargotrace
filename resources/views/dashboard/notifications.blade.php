@extends('layouts.dashboard')

@section('title', 'Notifikasi Saya')
@section('header_title', 'In-App Operational Notifications')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white p-8 sm:p-10 rounded-[32px] border border-[#0B1957]/10 shadow-xl">
        <div class="flex items-center justify-between mb-6 border-b border-[#0B1957]/10 pb-4">
            <div>
                <h3 class="text-base font-bold text-[#0B1957] flex items-center gap-2">
                    <i class="fa-solid fa-bell text-[#0B1957]"></i> Pemberitahuan Kargo
                </h3>
                <p class="text-xs text-[#0B1957]/60 font-medium">Notifikasi status, penundaan cuaca, dan tindak lanjut exception</p>
            </div>
            <span class="text-xs text-[#0B1957] font-bold font-mono px-3 py-1 bg-[#D1E8FF] rounded-full">{{ $notifications->total() }} Notifikasi</span>
        </div>

        <div class="space-y-3.5">
            @forelse($notifications as $n)
                <div class="p-5 rounded-2xl border transition flex items-start justify-between gap-4 {{ $n->is_read ? 'bg-[#F8F3EA]/50 border-[#0B1957]/5 opacity-70' : 'bg-white border-[#0B1957]/20 shadow-md' }}">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-2xl flex items-center justify-center shrink-0 text-base {{ $n->type === 'delay' || $n->type === 'exception' ? 'bg-rose-100 text-rose-600' : ($n->type === 'success' ? 'bg-emerald-100 text-emerald-600' : 'bg-[#D1E8FF] text-[#0B1957]') }}">
                            <i class="fa-solid {{ $n->type === 'delay' || $n->type === 'exception' ? 'fa-triangle-exclamation' : ($n->type === 'success' ? 'fa-check' : 'fa-info') }}"></i>
                        </div>
                        <div>
                            <span class="font-bold text-sm text-[#0B1957] block">{{ $n->title }}</span>
                            <p class="text-xs text-[#0B1957]/80 mt-1 leading-relaxed font-medium">{{ $n->message }}</p>
                            <span class="text-[10px] text-[#0B1957]/50 font-mono block mt-1.5">{{ $n->created_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    @if(!$n->is_read)
                        <form action="{{ route('dashboard.notifications.read', $n->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-full bg-[#0B1957] text-white hover:bg-[#162770] text-[11px] font-bold transition shadow-sm whitespace-nowrap">
                                Tandai Dibaca
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="text-center py-12 text-[#0B1957]/50 text-xs font-medium">
                    Tidak ada notifikasi saat ini.
                </div>
            @endforelse
        </div>

        <div class="mt-4 pt-4 border-t border-[#0B1957]/10">
            {{ $notifications->links() }}
        </div>
    </div>
</div>
@endsection
