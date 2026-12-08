@extends('layouts.dashboard')

@section('title', 'Analytics Dashboard')
@section('header_title', 'Operational & Visibility Analytics')

@section('content')
<div class="space-y-8">
    
    <!-- Top KPI Cards Row (#0B1957, #9ECCFA, #D1E8FF, #F8F3EA) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-5">
        
        <!-- Total Shipments (Navy Pill Card) -->
        <div class="bg-[#0B1957] text-white p-6 rounded-3xl shadow-xl flex items-center justify-between border border-[#9ECCFA]/20">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#9ECCFA] block">Total Kargo</span>
                <span class="text-3xl font-black font-serif-title mt-1 block">{{ $totalShipments }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#9ECCFA] text-[#0B1957] flex items-center justify-center text-xl shadow">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
        </div>

        <!-- In Transit (Sky Blue Card) -->
        <div class="bg-white p-6 rounded-3xl shadow-xl border-2 border-[#0B1957]/10 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#0B1957]/60 block">Dalam Perjalanan</span>
                <span class="text-3xl font-black font-serif-title text-[#0B1957] mt-1 block">{{ $inTransitShipments }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#D1E8FF] text-[#0B1957] flex items-center justify-center text-xl">
                <i class="fa-solid fa-ship"></i>
            </div>
        </div>

        <!-- Delayed Shipments (Rose Warning Card) -->
        <div class="bg-white p-6 rounded-3xl shadow-xl border-2 border-rose-200 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-rose-600 block">Keterlambatan</span>
                <span class="text-3xl font-black font-serif-title text-rose-600 mt-1 block">{{ $delayedShipments }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
        </div>

        <!-- Open Exceptions (Amber Alert Card) -->
        <div class="bg-white p-6 rounded-3xl shadow-xl border-2 border-amber-200 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600 block">Kendala Aktif</span>
                <span class="text-3xl font-black font-serif-title text-amber-600 mt-1 block">{{ $openExceptions }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>

        <!-- Delivered Shipments (Emerald Card) -->
        <div class="bg-white p-6 rounded-3xl shadow-xl border-2 border-emerald-200 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 block">Terkirim Sukses</span>
                <span class="text-3xl font-black font-serif-title text-emerald-600 mt-1 block">{{ $deliveredShipments }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

    </div>

    <!-- Chart.js Visualizations Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Chart 1: Status Lifecycle Breakdown (Col 5) -->
        <div class="lg:col-span-5 bg-white p-7 rounded-3xl border border-[#0B1957]/10 shadow-xl">
            <h3 class="text-base font-bold text-[#0B1957] mb-1 flex items-center gap-2">
                <i class="fa-solid fa-chart-pie text-[#4379F2]"></i> Distribusi Status Pengiriman
            </h3>
            <p class="text-xs text-[#0B1957]/60 mb-6 font-medium">Metrik status kargo aktif berdasarkan database</p>
            <div class="relative h-64 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Shipments by Carrier (Col 7) -->
        <div class="lg:col-span-7 bg-white p-7 rounded-3xl border border-[#0B1957]/10 shadow-xl">
            <h3 class="text-base font-bold text-[#0B1957] mb-1 flex items-center gap-2">
                <i class="fa-solid fa-chart-column text-[#0B1957]"></i> Kargo per Mitra Ekspedisi (Carrier)
            </h3>
            <p class="text-xs text-[#0B1957]/60 mb-6 font-medium">Alokasi armada Maersk, DHL, Samudera Indonesia</p>
            <div class="relative h-64">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Shipments Table -->
    <div class="bg-white p-7 rounded-3xl border border-[#0B1957]/10 shadow-xl">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-base font-bold text-[#0B1957] flex items-center gap-2">
                    <i class="fa-solid fa-table-list text-[#0B1957]"></i> Pengiriman Terbaru
                </h3>
                <p class="text-xs text-[#0B1957]/60 font-medium">Daftar muatan kargo terkini di platform</p>
            </div>
            <a href="{{ route('dashboard.shipments') }}" class="px-4 py-2 rounded-full bg-[#D1E8FF] text-[#0B1957] hover:bg-[#9ECCFA] transition font-bold text-xs flex items-center gap-1.5">
                <span>Lihat Semua</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#0B1957]/10 text-[#0B1957]/60 font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">No. Resi</th>
                        <th class="py-3 px-4">Rute (Origin &rarr; Dest)</th>
                        <th class="py-3 px-4">Carrier</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Kondisi ETA</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#0B1957]/5 font-medium">
                    @forelse($recentShipments as $s)
                        <tr class="hover:bg-[#F8F3EA]/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#0B1957]">
                                {{ $s->tracking_number }}
                            </td>
                            <td class="py-3.5 px-4 text-[#0B1957]">
                                {{ $s->originLocation->name ?? $s->sender_name }} 
                                <span class="text-[#0B1957]/40 font-mono">&rarr;</span> 
                                {{ $s->destinationLocation->name ?? $s->recipient_name }}
                            </td>
                            <td class="py-3.5 px-4 text-[#0B1957]/70">
                                {{ $s->carrier->name ?? 'N/A' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-block whitespace-nowrap px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $s->status === 'delivered' ? 'bg-emerald-100 text-emerald-800' : ($s->status === 'exception' ? 'bg-rose-100 text-rose-800' : 'bg-[#D1E8FF] text-[#0B1957]') }}">
                                    {{ str_replace('_', ' ', $s->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($s->is_delayed)
                                    <span class="text-rose-600 font-bold text-[11px] flex items-center gap-1 font-mono">
                                        <i class="fa-solid fa-clock-rotate-left"></i> Delay {{ $s->delay_hours }}h ({{ $s->delay_severity }})
                                    </span>
                                @else
                                    <span class="text-emerald-600 font-bold text-[11px] flex items-center gap-1">
                                        <i class="fa-solid fa-check"></i> On-Time
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('dashboard.shipments.show', $s->id) }}" class="px-3.5 py-1.5 rounded-full bg-[#0B1957] text-white hover:bg-[#162770] transition font-bold text-[11px]">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-[#0B1957]/50 font-medium">Belum ada pengiriman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Doughnut Chart: Status
        const ctxStatus = document.getElementById('statusChart').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: @json($statusLabels),
                datasets: [{
                    data: @json($statusCounts),
                    backgroundColor: [
                        '#D1E8FF', // created
                        '#9ECCFA', // picked_up
                        '#0B1957', // in_transit
                        '#4379F2', // out_for_delivery
                        '#f43f5e', // exception
                        '#10b981', // delivered
                        '#94a3b8'  // cancelled
                    ],
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#0B1957', font: { family: 'Plus Jakarta Sans', size: 10 }, boxWidth: 12 }
                    }
                }
            }
        });

        // 2. Bar Chart: Carrier Allocation (Styled with #0B1957 & #9ECCFA)
        const ctxCarrier = document.getElementById('carrierChart').getContext('2d');
        new Chart(ctxCarrier, {
            type: 'bar',
            data: {
                labels: @json($carriers->pluck('name')),
                datasets: [{
                    label: 'Jumlah Kargo Aktif',
                    data: @json($carriers->pluck('shipments_count')),
                    backgroundColor: '#0B1957',
                    hoverBackgroundColor: '#9ECCFA',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { ticks: { color: '#0B1957', font: { family: 'Plus Jakarta Sans', size: 10 } }, grid: { display: false } },
                    y: { ticks: { color: '#0B1957', stepSize: 1, font: { family: 'Plus Jakarta Sans', size: 10 } }, grid: { color: 'rgba(11, 25, 87, 0.06)' } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endsection
