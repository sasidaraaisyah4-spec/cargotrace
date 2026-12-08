@extends('layouts.dashboard')

@section('title', 'Live Cargo & Fleet Map')
@section('header_title', 'Global Fleet & Cargo Live Tracking Map')

@section('styles')
<style>
    .cargo-ship-div-icon {
        background: transparent;
        border: none;
    }
    .cargo-ship-marker-wrap {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: transform 0.25s ease;
    }
    .cargo-ship-marker-wrap:hover,
    .cargo-ship-marker-wrap.is-highlighted {
        transform: scale(1.22);
        z-index: 900 !important;
    }
    .cargo-ship-pulse {
        position: absolute;
        inset: -2px;
        border-radius: 9999px;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s ease;
    }
    .cargo-ship-marker-wrap.is-highlighted .cargo-ship-pulse {
        opacity: 0.45;
        animation: shipHighlightPulse 1.5s ease-out infinite;
    }
    @keyframes shipHighlightPulse {
        0% { transform: scale(0.85); opacity: 0.7; }
        100% { transform: scale(1.65); opacity: 0; }
    }
    .cargo-ship-svg {
        filter: drop-shadow(0 2px 5px rgba(11, 25, 87, 0.75));
    }
</style>
@endsection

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
    let map;
    let allPolylines = [];
    let shipMarkers = [];
    let allBounds = [];
    let activeFleetIndex = null;

    // High-visibility bright color palette (contrast on both OSM & Satellite)
    const BRIGHT_CARGO_PALETTE = [
        '#FF2E93', // Bright Magenta
        '#00E5FF', // Bright Cyan
        '#FFE600', // Bright Yellow
        '#FF6D00', // Bright Orange
        '#76FF03', // Bright Lime
        '#D500F9', // Bright Purple
        '#00FFA3', // Bright Mint
        '#FF1744', // Bright Red
        '#00B0FF', // Sky Neon Blue
        '#FFEA00', // Vivid Gold
        '#FF9100', // Vivid Amber
        '#1DE9B6'  // Teal Neon
    ];

    function getCargoColor(shipmentId, index) {
        if (index < BRIGHT_CARGO_PALETTE.length) {
            return BRIGHT_CARGO_PALETTE[index];
        }
        // Golden-angle fallback for >12 cargos: always bright, saturated & distinct
        const seed = Number(shipmentId) || (index + 1);
        const hue = Math.round(((index * 137.508) + (seed * 29)) % 360);
        return `hsl(${hue}, 96%, 56%)`;
    }

    function calculateBearing(lat1, lon1, lat2, lon2) {
        if (lat1 == null || lon1 == null || lat2 == null || lon2 == null) return 0;
        if (Math.abs(lat1 - lat2) < 0.00001 && Math.abs(lon1 - lon2) < 0.00001) return 0;
        const toRad = (deg) => (deg * Math.PI) / 180;
        const toDeg = (rad) => (rad * 180) / Math.PI;
        const phi1 = toRad(lat1);
        const phi2 = toRad(lat2);
        const dLambda = toRad(lon2 - lon1);
        const y = Math.sin(dLambda) * Math.cos(phi2);
        const x = Math.cos(phi1) * Math.sin(phi2) - Math.sin(phi1) * Math.cos(phi2) * Math.cos(dLambda);
        return (toDeg(Math.atan2(y, x)) + 360) % 360;
    }

    function createShipSvgIcon(color, bearingDeg, isHighlighted) {
        const safeColor = color || '#00E5FF';
        const rotation = Number.isFinite(bearingDeg) ? bearingDeg : 0;
        const html = `
            <div class="cargo-ship-marker-wrap ${isHighlighted ? 'is-highlighted' : ''}" data-ship-wrap>
                <div class="cargo-ship-pulse" style="background-color: ${safeColor};"></div>
                <svg class="cargo-ship-svg" width="34" height="34" viewBox="0 0 36 36" style="transform: rotate(${rotation.toFixed(1)}deg);" xmlns="http://www.w3.org/2000/svg">
                    <!-- Cargo Vessel Hull (pointing North / up at 0 deg) -->
                    <path d="M18 2.5 C21.5 6.5 24.5 11.5 24.5 17.5 L24.5 29.5 C24.5 31.4 22.9 33 21 33 L15 33 C13.1 33 11.5 31.4 11.5 29.5 L11.5 17.5 C11.5 11.5 14.5 6.5 18 2.5 Z"
                          fill="${safeColor}" stroke="#FFFFFF" stroke-width="2.2" stroke-linejoin="round"/>
                    <!-- Container Deck Slots -->
                    <rect x="14" y="13" width="8" height="4.2" rx="1" fill="#0B1957" fill-opacity="0.72" stroke="#FFFFFF" stroke-width="0.8"/>
                    <rect x="14" y="18.2" width="8" height="4.2" rx="1" fill="#0B1957" fill-opacity="0.72" stroke="#FFFFFF" stroke-width="0.8"/>
                    <!-- Bridge / Cabin -->
                    <rect x="13.5" y="24.2" width="9" height="4.5" rx="1.2" fill="#FFFFFF" stroke="#0B1957" stroke-width="1"/>
                    <!-- Bow Heading Indicator -->
                    <circle cx="18" cy="8.8" r="1.4" fill="#FFFFFF"/>
                </svg>
            </div>
        `;
        return L.divIcon({
            className: 'cargo-ship-div-icon',
            html: html,
            iconSize: [38, 38],
            iconAnchor: [19, 19],
            popupAnchor: [0, -18]
        });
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
        // Reset previous highlights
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

        const color = getCargoColor(fleetData[index]?.id, index);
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
            const isDelivered = shipment.status === 'delivered';
            const cargoColor = getCargoColor(shipment.id, index);

            // Sync bright swatch color to sidebar card
            const swatch = document.querySelector(`[data-cargo-swatch="${index}"]`);
            if (swatch) {
                swatch.style.backgroundColor = cargoColor;
            }

            // Route line color (uses cargoColor for clear visual pairing, dashed when delayed)
            const routeColor = cargoColor;
            const popupHtml = buildShipmentPopupHtml(shipment, cargoColor);

            // Draw Linear Polyline: Origin -> Checkpoints -> Destination
            let poly = null;
            if (shipment.polyline && shipment.polyline.length > 1) {
                poly = L.polyline(shipment.polyline, {
                    color: routeColor,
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

            // Determine ship vessel position & bearing along route
            const pts = Array.isArray(shipment.points) ? shipment.points : [];
            const checkpoints = pts.filter(p => p.type === 'checkpoint');
            const originPt = pts.find(p => p.type === 'origin');
            const destPt = pts.find(p => p.type === 'destination');

            let vesselPoint = null;
            if (isDelivered && destPt) {
                vesselPoint = destPt;
            } else if (checkpoints.length > 0) {
                vesselPoint = checkpoints[checkpoints.length - 1];
            } else if (originPt) {
                vesselPoint = originPt;
            } else if (pts.length > 0) {
                vesselPoint = pts[0];
            }

            // Calculate bearing from polyline or origin->destination
            let bearing = 0;
            const line = Array.isArray(shipment.polyline) ? shipment.polyline : [];
            if (line.length >= 2) {
                if (isDelivered) {
                    const prev = line[line.length - 2];
                    const curr = line[line.length - 1];
                    bearing = calculateBearing(prev[0], prev[1], curr[0], curr[1]);
                } else if (checkpoints.length > 0 && line.length >= 2) {
                    // Find segment around latest checkpoint
                    const idxInLine = Math.min(checkpoints.length, line.length - 1);
                    const nextIdx = Math.min(idxInLine + 1, line.length - 1);
                    if (nextIdx > idxInLine) {
                        bearing = calculateBearing(line[idxInLine][0], line[idxInLine][1], line[nextIdx][0], line[nextIdx][1]);
                    } else {
                        const prevIdx = Math.max(0, idxInLine - 1);
                        bearing = calculateBearing(line[prevIdx][0], line[prevIdx][1], line[idxInLine][0], line[idxInLine][1]);
                    }
                } else {
                    bearing = calculateBearing(line[0][0], line[0][1], line[1][0], line[1][1]);
                }
            } else if (originPt && destPt) {
                bearing = calculateBearing(originPt.latitude, originPt.longitude, destPt.latitude, destPt.longitude);
            }

            // Draw smaller port/checkpoint dots
            pts.forEach(point => {
                // Skip drawing dot right under the vessel if it's the active vessel point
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
                    icon: createShipSvgIcon(cargoColor, bearing, false),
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

