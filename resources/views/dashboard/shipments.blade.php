@extends('layouts.dashboard')

@section('title', 'Shipments Management')
@section('header_title', 'All Shipments & Cargo Logs')

@section('content')
<div class="space-y-6">
    
    <!-- Top Action & Multi-filter Bar -->
    <div class="bg-white p-6 rounded-3xl border border-[#0B1957]/10 shadow-xl">
        <form action="{{ route('dashboard.shipments') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 text-xs">
            <!-- Search -->
            <div class="md:col-span-4">
                <label class="block text-[#0B1957] font-bold uppercase tracking-wider text-[10px] mb-1">Cari Kargo / Resi</label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-[#0B1957]/40"></i>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="No. Resi, Pengirim, Penerima..." 
                        class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-[#F8F3EA]/70 border border-[#0B1957]/20 text-[#0B1957] placeholder-[#0B1957]/40 focus:outline-none focus:border-[#0B1957] focus:ring-1 focus:ring-[#9ECCFA]"
                    />
                </div>
            </div>

            <!-- Status Filter -->
            <div class="md:col-span-2">
                <label class="block text-[#0B1957] font-bold uppercase tracking-wider text-[10px] mb-1">Status Kargo</label>
                <select name="status" class="w-full py-2.5 px-3 rounded-2xl bg-[#F8F3EA]/70 border border-[#0B1957]/20 text-[#0B1957] focus:outline-none focus:border-[#0B1957]">
                    <option value="">Semua Status</option>
                    @foreach(['created', 'booked', 'picked_up', 'in_transit', 'out_for_delivery', 'exception', 'delivered', 'cancelled'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                            {{ strtoupper(str_replace('_', ' ', $st)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Carrier Filter -->
            <div class="md:col-span-2">
                <label class="block text-[#0B1957] font-bold uppercase tracking-wider text-[10px] mb-1">Carrier</label>
                <select name="carrier_id" class="w-full py-2.5 px-3 rounded-2xl bg-[#F8F3EA]/70 border border-[#0B1957]/20 text-[#0B1957] focus:outline-none focus:border-[#0B1957]">
                    <option value="">Semua Carrier</option>
                    @foreach($carriers as $c)
                        <option value="{{ $c->id }}" {{ request('carrier_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Delay Filter -->
            <div class="md:col-span-2">
                <label class="block text-[#0B1957] font-bold uppercase tracking-wider text-[10px] mb-1">Kondisi Delay</label>
                <select name="is_delayed" class="w-full py-2.5 px-3 rounded-2xl bg-[#F8F3EA]/70 border border-[#0B1957]/20 text-[#0B1957] focus:outline-none focus:border-[#0B1957]">
                    <option value="">Semua</option>
                    <option value="1" {{ request('is_delayed') === '1' ? 'selected' : '' }}>Hanya Delayed</option>
                    <option value="0" {{ request('is_delayed') === '0' ? 'selected' : '' }}>Hanya On-Time</option>
                </select>
            </div>

            <!-- Submit Button -->
            <div class="md:col-span-2 flex items-end">
                <button type="submit" class="w-full py-2.5 px-4 rounded-full bg-[#0B1957] hover:bg-[#162770] text-white font-bold transition flex items-center justify-center gap-1.5 shadow-md">
                    <i class="fa-solid fa-filter text-xs"></i>
                    <span>Filter</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Shipments Table Card -->
    <div class="bg-white p-7 rounded-3xl border border-[#0B1957]/10 shadow-xl overflow-hidden">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-base font-bold text-[#0B1957] flex items-center gap-2">
                <i class="fa-solid fa-boxes-packing text-[#0B1957]"></i> Data Manifest Pengiriman Kargo
            </h3>
            @if(in_array(auth()->user()->role, ['admin', 'operator']))
                <a href="{{ route('dashboard.shipments.create') }}" class="px-5 py-2.5 rounded-full bg-[#0B1957] hover:bg-[#162770] text-white text-xs font-bold transition flex items-center gap-2 shadow-md">
                    <i class="fa-solid fa-plus"></i>
                    <span>Booking Baru</span>
                </a>
            @endif
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#0B1957]/10 text-[#0B1957]/60 font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-4">Tracking Number</th>
                        <th class="py-3.5 px-4">Rute (Origin &rarr; Dest)</th>
                        <th class="py-3.5 px-4">Carrier & Servis</th>
                        <th class="py-3.5 px-4">Berat & Volume</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">ETA & Delay</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#0B1957]/5 font-medium">
                    @forelse($shipments as $s)
                        <tr class="hover:bg-[#F8F3EA]/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#0B1957]">
                                <a href="{{ route('dashboard.shipments.show', $s->id) }}" class="text-[#4379F2] hover:underline">
                                    {{ $s->tracking_number }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-[#0B1957] block">{{ $s->sender_name }}</span>
                                <span class="text-[#0B1957]/60 text-[11px]">&rarr; {{ $s->recipient_name }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-[#0B1957]">
                                <span class="block">{{ $s->carrier->name ?? 'N/A' }}</span>
                                <span class="text-[#0B1957]/60 text-[11px] uppercase font-mono">{{ $s->service_type }}</span>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-[#0B1957]">
                                <span>{{ $s->total_weight }} kg</span>
                                <span class="block text-[11px] text-[#4379F2]">{{ $s->total_volume }} m&sup3;</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-block whitespace-nowrap px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $s->status === 'delivered' ? 'bg-emerald-100 text-emerald-800' : ($s->status === 'exception' ? 'bg-rose-100 text-rose-800' : 'bg-[#D1E8FF] text-[#0B1957]') }}">
                                    {{ str_replace('_', ' ', $s->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($s->is_delayed)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 font-mono">
                                        DELAY {{ $s->delay_hours }}h ({{ $s->delay_severity }})
                                    </span>
                                @else
                                    <span class="text-emerald-600 font-bold text-[11px] flex items-center gap-1 font-mono">
                                        <i class="fa-solid fa-check"></i> On-Time
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('dashboard.shipments.show', $s->id) }}" class="px-3.5 py-1.5 rounded-full bg-[#0B1957] text-white hover:bg-[#162770] transition font-bold text-[11px] inline-flex items-center gap-1">
                                    <i class="fa-solid fa-eye text-[10px]"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-10 text-[#0B1957]/50 font-medium">Tidak ada kargo yang cocok dengan filter pencarian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 pt-4 border-t border-[#0B1957]/10">
            {{ $shipments->appends(request()->query())->links() }}
        </div>
    </div>

</div>
@endsection
