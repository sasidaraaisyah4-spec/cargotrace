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

<script>
    window.CargoTraceMap = (function () {
        const BRIGHT_CARGO_PALETTE = [
            '#FF2E93', // Bright Magenta
            '#00E5FF', // Bright Cyan
            '#FFE600', // Bright Yellow
            '#FF6D00', // Bright Orange
            '#76FF03', // Bright Lime
            '#D500F9', // Bright Purple
            '#00FFA3', // Bright Mint
            '#FF1744', // Bright Red
            '#00B0FF', // Bright Sky Blue
            '#FFEA00', // Vivid Gold
            '#FF9100', // Vivid Amber
            '#1DE9B6'  // Teal Neon
        ];

        function hashKey(str) {
            const input = String(str || 'CARGOTRACE');
            let hash = 2166136261;
            for (let i = 0; i < input.length; i++) {
                hash ^= input.charCodeAt(i);
                hash += (hash << 1) + (hash << 4) + (hash << 7) + (hash << 8) + (hash << 24);
            }
            return Math.abs(hash >>> 0);
        }

        function getDeterministicColor(trackingNumber, fallbackId) {
            const key = trackingNumber || fallbackId || 'default';
            const idx = hashKey(key) % BRIGHT_CARGO_PALETTE.length;
            return BRIGHT_CARGO_PALETTE[idx];
        }

        function buildColorMap(shipments) {
            const usedColors = new Set();
            const map = {};
            if (!Array.isArray(shipments)) return map;

            shipments.forEach((s, index) => {
                const key = s.tracking_number || String(s.id || index);
                let baseIdx = hashKey(key) % BRIGHT_CARGO_PALETTE.length;
                let chosen = null;

                // Try base deterministic slot first, then probe remaining bright palette slots
                for (let offset = 0; offset < BRIGHT_CARGO_PALETTE.length; offset++) {
                    const candidate = BRIGHT_CARGO_PALETTE[(baseIdx + offset) % BRIGHT_CARGO_PALETTE.length];
                    if (!usedColors.has(candidate)) {
                        chosen = candidate;
                        break;
                    }
                }

                // Fallback HSL bright color if shipments exceed palette size
                if (!chosen) {
                    const hue = Math.round(((index * 137.508) + (hashKey(key) % 360)) % 360);
                    chosen = `hsl(${hue}, 96%, 56%)`;
                }

                usedColors.add(chosen);
                map[key] = chosen;
            });

            return map;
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

        function resolveVesselPositionAndBearing(points, polyline, status) {
            const pts = Array.isArray(points) ? points : [];
            const line = Array.isArray(polyline) ? polyline : [];
            const isDelivered = status === 'delivered';
            const checkpoints = pts.filter((p) => p.type === 'checkpoint');
            const originPt = pts.find((p) => p.type === 'origin');
            const destPt = pts.find((p) => p.type === 'destination');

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

            let bearing = 0;
            if (line.length >= 2) {
                if (isDelivered) {
                    const prev = line[line.length - 2];
                    const curr = line[line.length - 1];
                    bearing = calculateBearing(prev[0], prev[1], curr[0], curr[1]);
                } else if (checkpoints.length > 0) {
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

            return { vesselPoint, bearing };
        }

        function createShipSvgIcon(color, bearingDeg, isHighlighted) {
            const safeColor = color || '#00E5FF';
            const rotation = Number.isFinite(bearingDeg) ? bearingDeg : 0;
            const html = `
                <div class="cargo-ship-marker-wrap ${isHighlighted ? 'is-highlighted' : ''}" data-ship-wrap>
                    <div class="cargo-ship-pulse" style="background-color: ${safeColor};"></div>
                    <svg class="cargo-ship-svg" width="34" height="34" viewBox="0 0 36 36" style="transform: rotate(${rotation.toFixed(1)}deg);" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 2.5 C21.5 6.5 24.5 11.5 24.5 17.5 L24.5 29.5 C24.5 31.4 22.9 33 21 33 L15 33 C13.1 33 11.5 31.4 11.5 29.5 L11.5 17.5 C11.5 11.5 14.5 6.5 18 2.5 Z"
                              fill="${safeColor}" stroke="#FFFFFF" stroke-width="2.2" stroke-linejoin="round"/>
                        <rect x="14" y="13" width="8" height="4.2" rx="1" fill="#0B1957" fill-opacity="0.72" stroke="#FFFFFF" stroke-width="0.8"/>
                        <rect x="14" y="18.2" width="8" height="4.2" rx="1" fill="#0B1957" fill-opacity="0.72" stroke="#FFFFFF" stroke-width="0.8"/>
                        <rect x="13.5" y="24.2" width="9" height="4.5" rx="1.2" fill="#FFFFFF" stroke="#0B1957" stroke-width="1"/>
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

        return {
            BRIGHT_CARGO_PALETTE,
            getDeterministicColor,
            buildColorMap,
            calculateBearing,
            resolveVesselPositionAndBearing,
            createShipSvgIcon
        };
    })();
</script>
