@extends('layouts.dashboard')

@section('title', 'Shipment ' . $shipment->tracking_number)
@section('header_title', 'Shipment Visibility: ' . $shipment->tracking_number)

@section('content')
<div class="space-y-6">
    
    <!-- Top Action Row -->
    <div class="flex items-center justify-between">
        <a href="{{ route('dashboard.shipments') }}" class="text-xs font-bold text-[#0B1957] hover:text-[#4379F2] flex items-center gap-1.5 transition">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
        <div class="flex items-center gap-2">
            <a href="/?tracking_number={{ $shipment->tracking_number }}" target="_blank" class="px-4 py-2 rounded-full bg-[#D1E8FF] text-[#0B1957] hover:bg-[#9ECCFA] text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-share-nodes"></i> Link Tracker Publik
            </a>
        </div>
    </div>

    <!-- Main Grid: Map & Details -->
    <div class="grid grid-cols-12 gap-6 items-start">
        
        <!-- Left: Map & Timeline (Col 8) -->
        <div class="col-span-12 lg:col-span-8 space-y-6">
            
            <!-- Leaflet.js Map Card -->
            <div class="bg-white rounded-3xl overflow-hidden border border-[#0B1957]/10 shadow-xl">
                <div class="p-4 border-b border-[#0B1957]/10 flex items-center justify-between bg-[#D1E8FF]/20">
                    <div class="flex items-center gap-2 text-sm font-bold text-[#0B1957]">
                        <i class="fa-solid fa-map-location-dot text-[#0B1957]"></i>
                        <span>Peta Rute & Titik Checkpoint</span>
                    </div>
                    <span class="text-[11px] text-[#0B1957]/60 font-semibold">OpenStreetMap &bull; Leaflet.js</span>
                </div>
                <div id="shipmentDetailMap" class="w-full h-80 z-10"></div>
            </div>

            <!-- Chronological Timeline -->
            <div class="bg-white p-7 rounded-3xl border border-[#0B1957]/10 shadow-xl">
                <div class="flex items-center justify-between mb-6 border-b border-[#0B1957]/10 pb-4">
                    <h3 class="text-base font-bold text-[#0B1957] flex items-center gap-2">
                        <i class="fa-solid fa-timeline text-[#0B1957]"></i> Riwayat Perjalanan Kargo
                    </h3>
                    <span class="text-xs text-[#0B1957]/60 font-bold font-mono">{{ count($shipment->trackingEvents) }} Events</span>
                </div>

                <div class="relative border-l-2 border-[#0B1957]/20 ml-4 space-y-6">
                    @forelse($shipment->trackingEvents as $idx => $ev)
                        <div class="relative pl-6">
                            <div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full {{ $ev->status === 'exception' ? 'bg-rose-500' : ($idx === 0 ? 'bg-[#0B1957] ring-4 ring-[#D1E8FF]' : 'bg-[#9ECCFA]') }} border-2 border-white"></div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-sm text-[#0B1957]">{{ $ev->event_title }}</span>
                                    <span class="text-[11px] text-[#0B1957]/60 font-mono">&bull; {{ $ev->occurred_at->isoFormat('D MMM Y, HH:mm') }} WIB</span>
                                </div>
                                <p class="text-xs text-[#0B1957]/80 mt-1 leading-relaxed">{{ $ev->description }}</p>
                                @if($ev->latitude && $ev->longitude)
                                    <span class="text-[10px] text-[#4379F2] font-mono block mt-0.5">GPS: {{ $ev->latitude }}, {{ $ev->longitude }}</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-[#0B1957]/60">Belum ada riwayat tracking.</p>
                    @endforelse
                </div>
            </div>

            <!-- Operator Action Panels (Append-Only Event & Report Exception) -->
            @if(in_array(auth()->user()->role, ['admin', 'operator']) && !in_array($shipment->status, ['delivered', 'cancelled']))
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Form 1: Add Tracking Event -->
                    <div class="bg-white p-6 rounded-3xl border border-[#0B1957]/10 shadow-xl">
                        <h4 class="text-xs font-black text-[#0B1957] uppercase tracking-wider mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-circle-plus text-[#4379F2]"></i> Tambah Tracking Event
                        </h4>
                        <form action="{{ route('dashboard.shipments.tracking', $shipment->id) }}" method="POST" class="space-y-3 text-xs">
                            @csrf
                            <div>
                                <label class="block text-[#0B1957] font-semibold mb-1">Status Baru</label>
                                <select name="status" class="w-full py-2 px-3 rounded-xl bg-[#F8F3EA]/70 border border-[#0B1957]/20 text-[#0B1957]">
                                    <option value="in_transit">IN_TRANSIT (Dalam Perjalanan)</option>
                                    <option value="arrived_at_facility">ARRIVED_AT_FACILITY (Tiba di Fasilitas)</option>
                                    <option value="out_for_delivery">OUT_FOR_DELIVERY (Sedang Diantar)</option>
                                    <option value="delivered">DELIVERED (Terkirim)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[#0B1957] font-semibold mb-1">Judul Event</label>
                                <input type="text" name="event_title" placeholder="contoh: Tiba di Pelabuhan Tanjung Perak" required class="w-full py-2 px-3 rounded-xl bg-[#F8F3EA]/70 border border-[#0B1957]/20 text-[#0B1957]">
                            </div>
                            <div>
                                <label class="block text-[#0B1957] font-semibold mb-1">Deskripsi Tambahan</label>
                                <textarea name="description" rows="2" placeholder="Kondisi kargo, verifikasi manifest..." class="w-full py-2 px-3 rounded-xl bg-[#F8F3EA]/70 border border-[#0B1957]/20 text-[#0B1957]"></textarea>
                            </div>
                            <button type="submit" class="w-full py-2.5 rounded-full bg-[#0B1957] hover:bg-[#162770] text-white font-bold transition shadow-md">
                                Simpan Event Tracking
                            </button>
                        </form>
                    </div>

                    <!-- Form 2: Report Exception -->
                    <div class="bg-white p-6 rounded-3xl border border-rose-200 shadow-xl">
                        <h4 class="text-xs font-black text-rose-600 uppercase tracking-wider mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-triangle-exclamation"></i> Laporkan Kendala / Exception
                        </h4>
                        <form action="{{ route('dashboard.shipments.exceptions', $shipment->id) }}" method="POST" class="space-y-3 text-xs">
                            @csrf
                            <div>
                                <label class="block text-[#0B1957] font-semibold mb-1">Jenis Kendala (UAS Type)</label>
                                <select name="exception_type" class="w-full py-2 px-3 rounded-xl bg-[#F8F3EA]/70 border border-[#0B1957]/20 text-[#0B1957]">
                                    <option value="customs_hold">Customs Hold (Tertahan Bea Cukai)</option>
                                    <option value="weather_delay">Weather Delay (Cuaca Buruk / Gelombang)</option>
                                    <option value="port_congestion">Port Congestion (Kepadatan Pelabuhan)</option>
                                    <option value="damaged">Damaged (Kerusakan Barang)</option>
                                    <option value="misrouted">Misrouted (Salah Rute)</option>
                                    <option value="documentation_issue">Documentation Issue (Kendala Dokumen)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[#0B1957] font-semibold mb-1">Severity</label>
                                <select name="severity" class="w-full py-2 px-3 rounded-xl bg-[#F8F3EA]/70 border border-[#0B1957]/20 text-[#0B1957]">
                                    <option value="low">LOW</option>
                                    <option value="medium" selected>MEDIUM</option>
                                    <option value="high">HIGH</option>
                                    <option value="critical">CRITICAL</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[#0B1957] font-semibold mb-1">Alasan Kendala</label>
                                <textarea name="reason" rows="2" required placeholder="Jelaskan alasan kendala..." class="w-full py-2 px-3 rounded-xl bg-[#F8F3EA]/70 border border-[#0B1957]/20 text-[#0B1957]"></textarea>
                            </div>
                            <button type="submit" class="w-full py-2.5 rounded-full bg-rose-600 hover:bg-rose-700 text-white font-bold transition shadow-md">
                                Laporkan Exception
                            </button>
                        </form>
                    </div>

                </div>
            @endif

        </div>

        <!-- Right: Status, Weather & Items (Col 4) -->
        <div class="col-span-12 lg:col-span-4 space-y-6">
            
            <!-- Status & Metrics Card -->
            <div class="bg-white p-6 rounded-3xl border border-[#0B1957]/10 shadow-xl">
                <span class="text-[10px] uppercase font-bold tracking-wider text-[#0B1957]/50 block mb-1">Status Kargo</span>
                <div class="flex items-center justify-between gap-3 mb-4">
                    <span class="text-lg xl:text-xl font-black text-[#0B1957] font-mono leading-tight flex items-center gap-2 min-w-0">
                        <span id="detailTrackingSwatch" class="w-3.5 h-3.5 rounded-full shrink-0 border-2 border-white shadow ring-1 ring-[#0B1957]/20 inline-block" title="Warna Ikon Kapal"></span>
                        <span class="truncate">{{ $shipment->tracking_number }}</span>
                    </span>
                    <span class="shrink-0 whitespace-nowrap px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $shipment->status === 'delivered' ? 'bg-emerald-100 text-emerald-800' : ($shipment->status === 'exception' ? 'bg-rose-100 text-rose-800' : 'bg-[#D1E8FF] text-[#0B1957]') }}">
                        {{ str_replace('_', ' ', $shipment->status) }}
                    </span>
                </div>

                <div class="space-y-2.5 text-xs text-[#0B1957] bg-[#F8F3EA] p-4 rounded-2xl border border-[#0B1957]/5 font-medium">
                    <div class="flex justify-between">
                        <span class="text-[#0B1957]/60">Carrier:</span>
                        <span class="font-bold">{{ $shipment->carrier->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#0B1957]/60">Jenis Layanan:</span>
                        <span class="font-bold uppercase font-mono">{{ $shipment->service_type }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#0B1957]/60">Berat & Volume:</span>
                        <span class="font-bold font-mono">{{ $shipment->total_weight }} kg &bull; {{ $shipment->total_volume }} m&sup3;</span>
                    </div>
                    <div class="border-t border-[#0B1957]/10 pt-2 flex justify-between items-center">
                        <span class="text-[#0B1957]/60">Kondisi ETA:</span>
                        @if($shipment->is_delayed)
                            <span class="text-rose-600 font-bold font-mono">DELAY {{ $shipment->delay_hours }}h ({{ $shipment->delay_severity }})</span>
                        @else
                            <span class="text-emerald-600 font-bold font-mono">ON-TIME</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Live Weather Widget (Open-Meteo) -->
            <div class="bg-white p-6 rounded-3xl border border-[#0B1957]/10 shadow-xl">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-[#0B1957]/60 uppercase tracking-wider">
                        <i class="fa-solid fa-cloud-sun text-[#4379F2] mr-1"></i> Cuaca di Posisi Kargo
                    </span>
                    <span class="text-[10px] px-2.5 py-0.5 rounded-full font-bold {{ $weatherData['status'] === 'online' ? 'bg-[#D1E8FF] text-[#0B1957]' : 'bg-slate-200 text-slate-700' }}">
                        {{ $weatherData['status'] === 'online' ? 'Open-Meteo' : 'Fallback' }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-[#D1E8FF] flex items-center justify-center text-[#0B1957] text-2xl">
                            <i class="fa-solid {{ $weatherData['icon'] }}"></i>
                        </div>
                        <div>
                            <span class="text-2xl font-black text-[#0B1957] font-serif-title">{{ $weatherData['temperature'] }}&deg;C</span>
                            <p class="text-xs font-semibold text-[#0B1957]/80">{{ $weatherData['condition'] }}</p>
                        </div>
                    </div>
                    <div class="text-right text-xs text-[#0B1957]/70 font-medium">
                        <p><i class="fa-solid fa-wind mr-1"></i> {{ $weatherData['windspeed'] }} km/h</p>
                    </div>
                </div>
            </div>

            <!-- Resolve Exception Box if Any Active -->
            @php $activeExceptions = $shipment->exceptions->where('status', '!=', 'resolved'); @endphp
            @if($activeExceptions->count() > 0 && in_array(auth()->user()->role, ['admin', 'operator']))
                <div class="bg-white p-6 rounded-3xl border-2 border-amber-300 shadow-xl">
                    <h4 class="text-xs font-black text-amber-600 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-wrench"></i> Resolusi Kendala Aktif
                    </h4>
                    @foreach($activeExceptions as $actExc)
                        <div class="p-3.5 bg-amber-50 rounded-2xl mb-3 text-xs border border-amber-200">
                            <span class="font-bold text-rose-700 uppercase block mb-1">{{ str_replace('_', ' ', $actExc->exception_type) }}</span>
                            <p class="text-amber-900 mb-2">{{ $actExc->reason }}</p>
                            <form action="{{ route('dashboard.exceptions.resolve', $actExc->id) }}" method="POST" class="space-y-2">
                                @csrf
                                <input type="hidden" name="status" value="resolved">
                                <input type="text" name="resolution_notes" placeholder="Catatan resolusi..." required class="w-full py-2 px-3 rounded-xl bg-white border border-amber-300 text-[#0B1957] text-xs">
                                <button type="submit" class="w-full py-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition text-xs shadow-md">
                                    Selesaikan Kendala & Lanjutkan Kargo
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Items List -->
            <div class="bg-white p-6 rounded-3xl border border-[#0B1957]/10 shadow-xl">
                <h4 class="text-xs font-bold text-[#0B1957]/60 uppercase tracking-wider mb-3">Manifest Barang</h4>
                <div class="space-y-2 text-xs">
                    @foreach($shipment->items as $it)
                        <div class="p-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/5 flex justify-between items-center font-medium">
                            <div>
                                <span class="font-bold text-[#0B1957] block">{{ $it->item_name }}</span>
                                <span class="text-[10px] text-[#0B1957]/60">{{ $it->item_category }}</span>
                            </div>
                            <div class="text-right">
                                <span class="font-mono text-[#0B1957] font-bold">{{ $it->quantity }}x</span>
                                <span class="block text-[10px] text-[#0B1957]/60">{{ $it->weight }} kg</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mapData = @json($mapData);
        const trackingNumber = @json($shipment->tracking_number);
        const shipmentStatus = @json($shipment->status);
        const cargoColor = CargoTraceMap.getDeterministicColor(trackingNumber, {{ $shipment->id }});

        const detailSwatch = document.getElementById('detailTrackingSwatch');
        if (detailSwatch) {
            detailSwatch.style.backgroundColor = cargoColor;
        }

        const map = L.map('shipmentDetailMap').setView([mapData.current_position.latitude, mapData.current_position.longitude], 6);

        // Flat 2D OpenStreetMap Layer
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 18,
        }).addTo(map);

        if (mapData.polyline && mapData.polyline.length > 1) {
            const polyline = L.polyline(mapData.polyline, {
                color: cargoColor,
                weight: 4,
                opacity: 0.92,
                dashArray: '8, 8'
            }).addTo(map);
            map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
        }

        const pts = Array.isArray(mapData.points) ? mapData.points : [];
        const vessel = CargoTraceMap.resolveVesselPositionAndBearing(pts, mapData.polyline, shipmentStatus);

        pts.forEach(point => {
            if (vessel.vesselPoint && point.latitude === vessel.vesselPoint.latitude && point.longitude === vessel.vesselPoint.longitude) {
                return;
            }
            const markerColor = point.type === 'destination' ? '#059669' : cargoColor;
            const marker = L.circleMarker([point.latitude, point.longitude], {
                radius: point.type === 'checkpoint' ? 4.5 : 6,
                fillColor: markerColor,
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.95
            }).addTo(map);

            marker.bindPopup(`<strong>${point.title}</strong><br><span style="font-size: 11px;">${point.location || ''}</span>`);
        });

        if (vessel.vesselPoint) {
            const shipMarker = L.marker([vessel.vesselPoint.latitude, vessel.vesselPoint.longitude], {
                icon: CargoTraceMap.createShipSvgIcon(cargoColor, vessel.bearing, true),
                zIndexOffset: 500
            }).addTo(map);
            shipMarker.bindPopup(`<strong>${trackingNumber}</strong><br><span style="font-size: 11px;">${vessel.vesselPoint.title || ''}</span>`);
        }
    });
</script>
@endsection
