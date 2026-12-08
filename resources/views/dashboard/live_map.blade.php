@extends('layouts.dashboard')

@section('title', 'Live Cargo & Fleet Map')
@section('header_title', 'Global Fleet & Cargo Live Tracking Map')

@section('content')
<div class="space-y-6">
    
    <!-- Top Action & Overview Summary Bar -->
    <div class="bg-white p-6 rounded-3xl border border-[#0B1957]/10 shadow-xl flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="text-[10px] uppercase font-bold tracking-wider text-[#0B1957]/50 block">Peta Pemantauan Geospasial</span>
            <h2 class="text-xl font-black text-[#0B1957] flex items-center gap-2 mt-0.5">
                <i class="fa-solid fa-earth-asia text-[#0B1957]"></i>
                <span>Live Fleet Geolocation & Maritime Routes</span>
            </h2>
        </div>

        <!-- Legend / Quick Stats Pill -->
        <div class="flex flex-wrap items-center gap-3 text-xs font-semibold">
            <div class="px-4 py-2 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/10 flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-[#0B1957]"></span>
                <span class="text-[#0B1957]">Rute Normal / On-Time</span>
            </div>
            <div class="px-4 py-2 rounded-2xl bg-rose-50 border border-rose-200 flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-rose-600 animate-ping"></span>
                <span class="text-rose-800">Delayed / Exception</span>
            </div>
            <div class="px-4 py-2 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-emerald-600"></span>
                <span class="text-emerald-800">Delivered</span>
            </div>
        </div>
    </div>

    <!-- Main Grid: Full Leaflet Map (Col 8) & Sidebar Cargo Selector (Col 4) -->
    <div class="grid grid-cols-12 gap-6 items-start">
        
        <!-- Live Map Canvas (Col 8) -->
        <div class="col-span-12 lg:col-span-8 bg-white rounded-3xl overflow-hidden border border-[#0B1957]/10 shadow-2xl flex flex-col">
            <div class="p-4 border-b border-[#0B1957]/10 flex flex-wrap items-center justify-between gap-3 bg-[#D1E8FF]/20">
                <div class="flex items-center gap-2 text-sm font-bold text-[#0B1957]">
                    <i class="fa-solid fa-satellite text-[#0B1957]"></i>
                    <span>Peta Seluruh Rute Aktif & Titik Checkpoint</span>
                </div>
                <div class="flex items-center gap-2.5 text-xs font-bold text-[#0B1957]">
                    <!-- Layer Switcher (2D Default OSM vs Satelit) -->
                    <div class="inline-flex rounded-xl border border-[#0B1957]/20 p-0.5 bg-white shadow-sm">
                        <button id="btnFleetDef" onclick="switchFleetLayer('default')" class="px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1 bg-[#0B1957] text-white">
                            <i class="fa-solid fa-map text-[10px] text-[#9ECCFA]"></i>
                            <span>Default OSM</span>
                        </button>
                        <button id="btnFleetSat" onclick="switchFleetLayer('satellite')" class="px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1 text-[#0B1957] hover:bg-[#D1E8FF]">
                            <i class="fa-solid fa-satellite text-[10px]"></i>
                            <span>Satelit</span>
                        </button>
                    </div>

                    <button onclick="resetMapView()" class="px-3 py-1 rounded-xl bg-white hover:bg-[#F8F3EA] border border-[#0B1957]/10 text-[#0B1957] font-bold transition shadow-sm flex items-center gap-1.5">
                        <i class="fa-solid fa-arrows-rotate text-[10px]"></i>
                        <span>Reset Zoom</span>
                    </button>
                </div>
            </div>

            <!-- Leaflet Container -->
            <div id="fleetMap" class="w-full h-[540px] z-10"></div>

            <!-- Bottom Map Bar -->
            <div class="p-4 bg-[#F8F3EA] border-t border-[#0B1957]/10 text-xs font-semibold text-[#0B1957] flex flex-wrap items-center justify-between gap-4">
                <span>Klik pada garis rute atau marker kargo untuk melihat detail manifest & status real-time.</span>
                <span class="text-[#0B1957]/60 font-mono">{{ count($fleetRoutes) }} Kargo Terpantau</span>
            </div>
        </div>

        <!-- Sidebar Cargo Selector List (Col 4) -->
        <div class="col-span-12 lg:col-span-4 space-y-4">
            
            <div class="bg-white p-6 rounded-3xl border border-[#0B1957]/10 shadow-xl">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#0B1957]/10">
                    <h3 class="text-sm font-black text-[#0B1957] flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-[#0B1957]"></i>
                        <span>Daftar Kargo di Peta</span>
                    </h3>
                    <span class="text-xs px-2.5 py-0.5 rounded-full bg-[#D1E8FF] font-bold text-[#0B1957]">
                        {{ count($fleetRoutes) }} Unit
                    </span>
                </div>

                <div class="space-y-3 max-h-[460px] overflow-y-auto custom-scrollbar pr-1">
                    @forelse($fleetRoutes as $idx => $r)
                        <div 
                            id="fleet-card-{{ $idx }}"
                            data-fleet-index="{{ $idx }}"
                            onclick="focusShipment({{ $idx }})" 
                            class="fleet-cargo-card p-4 rounded-2xl border transition cursor-pointer hover:shadow-md {{ $r['is_delayed'] ? 'bg-rose-50/50 border-rose-200 hover:border-rose-400' : 'bg-[#F8F3EA]/60 border-[#0B1957]/10 hover:border-[#0B1957]' }}"
                        >
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <span class="font-mono font-bold text-xs text-[#0B1957] flex items-center gap-2 truncate">
                                    <span 
                                        data-cargo-swatch="{{ $idx }}" 
                                        class="w-3.5 h-3.5 rounded-full shrink-0 border-2 border-white shadow ring-1 ring-[#0B1957]/20 inline-block"
                                        title="Warna Ikon Kapal"
                                    ></span>
                                    <i class="fa-solid fa-ship text-[11px] {{ $r['is_delayed'] ? 'text-rose-600' : 'text-[#0B1957]' }} shrink-0"></i>
                                    <span class="truncate">{{ $r['tracking_number'] }}</span>
                                </span>
                                <span class="shrink-0 whitespace-nowrap px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider {{ $r['status'] === 'delivered' ? 'bg-emerald-100 text-emerald-800' : ($r['status'] === 'exception' ? 'bg-rose-100 text-rose-800' : 'bg-[#D1E8FF] text-[#0B1957]') }}">
                                    {{ str_replace('_', ' ', $r['status']) }}
                                </span>
                            </div>

                            <p class="text-xs text-[#0B1957] font-semibold truncate">
                                {{ $r['origin'] }} &rarr; {{ $r['destination'] }}
                            </p>

                            <div class="flex items-center justify-between text-[11px] text-[#0B1957]/60 mt-2 pt-2 border-t border-[#0B1957]/5">
                                <span>{{ $r['carrier'] }}</span>
                                @if($r['is_delayed'])
                                    <span class="text-rose-700 font-bold font-mono">DELAY {{ $r['delay_hours'] }}h</span>
                                @else
                                    <span class="text-emerald-700 font-bold font-mono">ON-TIME</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-xs text-[#0B1957]/50 font-medium">
                            Tidak ada rute kargo aktif.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
    const fleetData = @json($fleetRoutes);
    const fleetColorMap = CargoTraceMap.buildColorMap(fleetData);
    let map;
    let allPolylines = [];
    let shipMarkers = [];
    let allBounds = [];
    let activeFleetIndex = null;

    function getShipmentColor(shipment, index) {
        const key = shipment?.tracking_number || String(shipment?.id || index);
        return fleetColorMap[key] || CargoTraceMap.getDeterministicColor(shipment?.tracking_number, shipment?.id);
    }

    function buildShipmentPopupHtml(shipment, cargoColor) {
        const isDelayed = shipment.is_delayed;
        return `
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; color: #0B1957; min-width: 195px;">
                <div style="display:flex; align-items:center; gap:6px; margin-bottom:3px;">
                    <span style="width:10px; height:10px; border-radius:9999px; background:${cargoColor}; border:1.5px solid #0B1957; display:inline-block;"></span>
                    <strong style="font-size: 13px;">${shipment.tracking_number}</strong>
                </div>
                <span style="font-size: 11px; color: #64748b; display:block;">Carrier: ${shipment.carrier}</span>
                <div style="margin-top: 6px; padding-top: 6px; border-top: 1px solid #e2e8f0;">
                    <div><strong>Rute:</strong> ${shipment.origin} &rarr; ${shipment.destination}</div>
                    <div style="margin-top: 2px;"><strong>Status:</strong> ${shipment.status.toUpperCase()}</div>
                    ${isDelayed ? `<div style="color: #e11d48; font-weight: bold; margin-top: 2px;">Keterlambatan: ${shipment.delay_hours} Jam (${shipment.delay_severity})</div>` : '<div style="color: #059669; font-weight: bold; margin-top: 2px;">Kondisi: ON-TIME</div>'}
                </div>
                <a href="/dashboard/shipments/${shipment.id}" style="display:inline-block; margin-top: 8px; background: #0B1957; color: white; padding: 4px 10px; border-radius: 9999px; text-decoration: none; font-size: 10px; font-weight: bold;">Buka Detail Kargo</a>
            </div>
        `;
    }

    function highlightFleetItem(index) {
        document.querySelectorAll('.fleet-cargo-card').forEach((card) => {
            card.style.boxShadow = '';
            card.style.borderColor = '';
        });
        shipMarkers.forEach((m) => {
            if (m && m.getElement()) {
                const wrap = m.getElement().querySelector('[data-ship-wrap]');
                if (wrap) wrap.classList.remove('is-highlighted');
            }
        });

        activeFleetIndex = index;
        if (index === null || index === undefined) return;

        const color = getShipmentColor(fleetData[index], index);
        const card = document.getElementById(`fleet-card-${index}`);
        if (card) {
            card.style.borderColor = color;
            card.style.boxShadow = `0 0 0 2px ${color}`;
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        const marker = shipMarkers[index];
        if (marker && marker.getElement()) {
            const wrap = marker.getElement().querySelector('[data-ship-wrap]');
            if (wrap) wrap.classList.add('is-highlighted');
        }
    }

    // Layers
    const satTile = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: '&copy; Esri &bull; OpenStreetMap contributors',
        maxZoom: 18,
    });
    const labelTile = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 18,
    });
    const osmTile = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18,
    });

    function switchFleetLayer(mode) {
        const btnSat = document.getElementById('btnFleetSat');
        const btnDef = document.getElementById('btnFleetDef');

        if (mode === 'satellite') {
            if (map.hasLayer(osmTile)) map.removeLayer(osmTile);
            satTile.addTo(map);
            labelTile.addTo(map);

            btnSat.className = "px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1 bg-[#0B1957] text-white";
            btnDef.className = "px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1 text-[#0B1957] hover:bg-[#D1E8FF]";
        } else {
            if (map.hasLayer(satTile)) map.removeLayer(satTile);
            if (map.hasLayer(labelTile)) map.removeLayer(labelTile);
            osmTile.addTo(map);

            btnDef.className = "px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1 bg-[#0B1957] text-white";
            btnSat.className = "px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1 text-[#0B1957] hover:bg-[#D1E8FF]";
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Initialize Map (2D OpenStreetMap Default)
        map = L.map('fleetMap').setView([-5.5, 108.5], 5);

        // Default: OpenStreetMap 2D
        osmTile.addTo(map);

        // Render each shipment route & custom cargo ship marker
        fleetData.forEach((shipment, index) => {
            const isDelayed = shipment.is_delayed;
            const cargoColor = getShipmentColor(shipment, index);

            // Sync bright swatch color to sidebar card
            const swatch = document.querySelector(`[data-cargo-swatch="${index}"]`);
            if (swatch) {
                swatch.style.backgroundColor = cargoColor;
            }

            const popupHtml = buildShipmentPopupHtml(shipment, cargoColor);

            // Draw Linear Polyline: Origin -> Checkpoints -> Destination
            let poly = null;
            if (shipment.polyline && shipment.polyline.length > 1) {
                poly = L.polyline(shipment.polyline, {
                    color: cargoColor,
                    weight: isDelayed ? 4 : 3.5,
                    opacity: 0.92,
                    dashArray: isDelayed ? '6, 6' : '8, 8',
                    lineJoin: 'round'
                }).addTo(map);

                poly.bindPopup(popupHtml);
                poly.on('click', () => highlightFleetItem(index));

                allBounds.push(poly.getBounds());
            }
            allPolylines[index] = poly;

            // Resolve ship vessel position & bearing using shared helper
            const pts = Array.isArray(shipment.points) ? shipment.points : [];
            const { vesselPoint, bearing } = CargoTraceMap.resolveVesselPositionAndBearing(pts, shipment.polyline, shipment.status);

            // Draw smaller port/checkpoint dots
            pts.forEach(point => {
                if (vesselPoint && point.latitude === vesselPoint.latitude && point.longitude === vesselPoint.longitude) {
                    return;
                }
                const portMarker = L.circleMarker([point.latitude, point.longitude], {
                    radius: point.type === 'checkpoint' ? 4.5 : 6,
                    fillColor: point.type === 'destination' ? '#059669' : cargoColor,
                    color: '#ffffff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.95
                }).addTo(map);

                portMarker.bindPopup(`
                    <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; color: #0B1957;">
                        <span style="font-size: 10px; font-weight: bold; color: #64748b; text-transform: uppercase;">${shipment.tracking_number} &bull; ${point.type.toUpperCase()}</span>
                        <strong style="display:block; margin-top: 2px;">${point.title}</strong>
                        <span style="font-size: 11px;">${point.location || ''}</span>
                        ${point.time ? `<div style="font-size: 10px; color: #64748b; margin-top: 4px;">${point.time}</div>` : ''}
                    </div>
                `);
            });

            // Draw Custom Cargo Vessel Marker at vesselPoint
            if (vesselPoint) {
                const shipMarker = L.marker([vesselPoint.latitude, vesselPoint.longitude], {
                    icon: CargoTraceMap.createShipSvgIcon(cargoColor, bearing, false),
                    zIndexOffset: 500
                }).addTo(map);

                shipMarker.bindPopup(popupHtml);
                shipMarker.on('click', () => highlightFleetItem(index));
                shipMarkers[index] = shipMarker;

                if (!poly) {
                    allBounds.push(L.latLngBounds([[vesselPoint.latitude, vesselPoint.longitude]]));
                }
            } else {
                shipMarkers[index] = null;
            }
        });

        // Auto Fit all routes
        resetMapView();
    });

    function resetMapView() {
        highlightFleetItem(null);
        if (allBounds.length > 0) {
            let combinedBounds = allBounds[0];
            for (let i = 1; i < allBounds.length; i++) {
                combinedBounds = combinedBounds.extend(allBounds[i]);
            }
            map.fitBounds(combinedBounds, { padding: [50, 50] });
        }
    }

    function focusShipment(index) {
        highlightFleetItem(index);
        if (allPolylines[index]) {
            map.fitBounds(allPolylines[index].getBounds(), { padding: [60, 60], maxZoom: 8 });
        } else if (shipMarkers[index]) {
            map.setView(shipMarkers[index].getLatLng(), 7);
        }
        if (shipMarkers[index]) {
            shipMarkers[index].openPopup();
        } else if (allPolylines[index]) {
            allPolylines[index].openPopup();
        }
    }
</script>
@endsection

