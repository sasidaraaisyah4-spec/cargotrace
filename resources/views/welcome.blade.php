<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CargoTrace — Global Shipment Visibility & Tracking Platform</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#F8F3EA',
                        navy: '#0B1957',
                        sky: '#9ECCFA',
                        baby: '#D1E8FF',
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- MapLibre GL JS v5+ (3D Globe Projection with HD Raster Tiles, Free CDN) -->
    <link rel="stylesheet" href="https://unpkg.com/maplibre-gl@5.1.0/dist/maplibre-gl.css" />
    <script src="https://unpkg.com/maplibre-gl@5.1.0/dist/maplibre-gl.js"></script>
    <!-- Leaflet.js (Used for Single Shipment Detail Map) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    @include('partials.map-helpers')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,700&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F3EA;
            color: #0B1957;
            scroll-behavior: smooth;
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
        }

        input, textarea, select {
            user-select: text;
            -webkit-user-select: text;
            -moz-user-select: text;
            -ms-user-select: text;
        }

        .font-serif-title {
            font-family: 'Playfair Display', Georgia, serif;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #F8F3EA; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #9ECCFA; border-radius: 9999px; }

        /* MapLibre GL Globe Popup Styling */
        .maplibregl-popup-content {
            border-radius: 16px !important;
            padding: 12px 14px !important;
            border: 2px solid #0B1957 !important;
            box-shadow: 0 20px 25px -5px rgba(11, 25, 87, 0.25) !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        .maplibregl-popup-close-button {
            font-size: 16px !important;
            color: #0B1957 !important;
            padding: 4px 8px !important;
        }
        .cargo-globe-marker {
            cursor: pointer;
        }
        .cargo-globe-marker > svg {
            display: block;
            transform-box: view-box;
            transform-origin: center;
            transform: rotate(calc(var(--ship-bearing) - var(--globe-bearing, 0deg)));
            filter: drop-shadow(0 0 3px rgba(11, 25, 87, 0.75));
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-[#0B1957] selection:text-white relative overflow-x-hidden">

    <!-- Top Navigation Header -->
    <header class="w-full max-w-7xl mx-auto px-6 py-6 flex items-center justify-between z-50">
        <a href="/" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-[#0B1957] text-[#9ECCFA] flex items-center justify-center font-black text-xl shadow-md">
                <i class="fa-solid fa-ship text-base"></i>
            </div>
            <div>
                <span class="text-2xl font-black tracking-tight text-[#0B1957]">Cargo<span class="text-[#4379F2]">Trace</span></span>
                <span class="hidden md:block text-[11px] text-[#0B1957]/60 font-medium">Global Visibility Platform</span>
            </div>
        </a>

        <!-- Center Nav items (Tautan aktif mengarah langsung ke section / dashboard) -->
        <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-[#0B1957]/80">
            <a href="/" class="text-[#0B1957] hover:text-[#4379F2] transition">Tracking</a>
            <a href="#globalLiveMapSection" class="hover:text-[#4379F2] transition flex items-center gap-1.5 font-bold text-[#0B1957]">
                <i class="fa-solid fa-earth-asia text-[#4379F2]"></i>
                <span>Live Map Dunia</span>
            </a>
            <a href="#shipmentNetworkSection" class="hover:text-[#4379F2] transition">Shipment Network</a>
            <a href="/api/shipments" target="_blank" class="hover:text-[#4379F2] transition flex items-center gap-1.5">
                <span>API Docs</span>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
            </a>
        </nav>

        <!-- Right Action Button -->
        <div class="flex items-center gap-3 text-sm">
            @auth
                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-full bg-[#0B1957] text-white font-bold transition hover:bg-[#0B1957]/90 shadow-md flex items-center gap-2">
                    <i class="fa-solid fa-gauge text-xs"></i>
                    <span>Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full border border-[#0B1957] text-[#0B1957] font-bold hover:bg-[#0B1957] hover:text-white transition">
                    Log In
                </a>
                <a href="{{ route('register') }}" class="hidden sm:inline-block px-5 py-2.5 rounded-full bg-[#0B1957] text-white font-bold transition hover:bg-[#0B1957]/90 shadow-md">
                    Register
                </a>
            @endauth
        </div>
    </header>

    <!-- Main Content -->
    <main class="w-full max-w-7xl mx-auto px-6 py-4 flex-1 space-y-16">
        
        <!-- SECTION 1: HERO SECTION -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center pt-2 pb-6 relative">
            
            <!-- Left Column: Typography, Tag, Search Form & Live Counter -->
            <div class="lg:col-span-7 space-y-6 z-10">
                
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#D1E8FF] text-[#0B1957] text-xs font-bold tracking-wide">
                    <span class="w-2 h-2 rounded-full bg-[#0B1957] animate-pulse"></span>
                    <span>Maritime, Air & Terrestrial Logistics &bull; UAS 2026</span>
                </div>

                <h1 class="text-4xl sm:text-6xl lg:text-[68px] font-black leading-[1.08] tracking-tight text-[#0B1957]">
                    End-to-End <br>
                    <span class="font-serif-title italic font-normal text-[#4379F2]">Shipment</span><br>
                    Visibility.
                </h1>

                <p class="text-base sm:text-lg text-[#0B1957]/70 font-medium max-w-xl leading-relaxed">
                    Pantau posisi kargo maritim dan darat pada <strong>Peta Dunia Live</strong> dengan data cuaca Open-Meteo API dan deteksi keterlambatan deterministik.
                </p>

                <!-- Search Input Bar -->
                <form action="{{ route('tracking.home') }}" method="GET" class="pt-2 max-w-xl">
                    <div class="relative flex items-center bg-white rounded-full p-2 border-2 border-[#0B1957] shadow-xl shadow-[#0B1957]/5">
                        <i class="fa-solid fa-magnifying-glass text-[#0B1957]/40 ml-4 mr-2 text-lg"></i>
                        <input 
                            type="text" 
                            name="tracking_number" 
                            value="{{ $trackingNumber ?? '' }}"
                            placeholder="Masukkan nomor resi kargo..." 
                            class="w-full bg-transparent border-0 text-[#0B1957] font-semibold placeholder-[#0B1957]/40 focus:outline-none text-sm sm:text-base px-2 py-1"
                            required
                        />
                        <button type="submit" class="bg-[#0B1957] hover:bg-[#162770] text-white font-bold px-7 py-3 rounded-full transition shadow-md whitespace-nowrap text-sm flex items-center gap-2">
                            <span>Lacak</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </button>
                    </div>

                    <!-- Quick Demo Resi Pills -->
                    <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-[#0B1957]/70 font-medium">
                        <span class="font-bold text-[#0B1957]">Coba Resi Demo:</span>
                        <a href="/?tracking_number=CT-20261107-JKTSBY001" class="px-3 py-1 rounded-full bg-[#D1E8FF] hover:bg-[#9ECCFA] text-[#0B1957] font-bold transition">
                            CT-20261107-JKTSBY001 (On-Time)
                        </a>
                        <a href="/?tracking_number=CT-20261108-SGSUB999" class="px-3 py-1 rounded-full bg-[#0B1957] text-[#D1E8FF] hover:text-white font-bold transition">
                            CT-20261108-SGSUB999 (Weather Delay)
                        </a>
                        <a href="/?tracking_number=CT-20261101-JKTSUB888" class="px-3 py-1 rounded-full bg-white border border-[#0B1957]/20 text-[#0B1957] font-bold hover:bg-[#F8F3EA] transition">
                            CT-20261101-JKTSUB888 (Delivered)
                        </a>
                    </div>
                </form>

                <!-- Live Metrics Counter -->
                <div class="pt-6 border-t border-[#0B1957]/10 flex items-center gap-8">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#0B1957]/50 block">Operational ETA</span>
                        <span class="text-3xl sm:text-4xl font-serif-title font-bold text-[#0B1957]">99.8%</span>
                        <span class="text-[11px] text-[#0B1957]/70 block font-medium">On-Time Reliability</span>
                    </div>
                    <div class="h-10 w-[1px] bg-[#0B1957]/15"></div>
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#0B1957]/50 block">Active Ports</span>
                        <span class="text-3xl sm:text-4xl font-serif-title font-bold text-[#0B1957]">24/7</span>
                        <span class="text-[11px] text-[#0B1957]/70 block font-medium">Live Telemetry</span>
                    </div>
                    <div class="h-10 w-[1px] bg-[#0B1957]/15"></div>
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#0B1957]/50 block">Delay Threshold</span>
                        <span class="text-3xl sm:text-4xl font-serif-title font-bold text-[#0B1957]">12h</span>
                        <span class="text-[11px] text-[#0B1957]/70 block font-medium">Deterministic Rule</span>
                    </div>
                </div>

            </div>

            <!-- Right Column: Pill-Shaped Visual Composition -->
            <div class="lg:col-span-5 relative flex justify-center items-center min-h-[440px]">
                
                <div class="absolute -top-4 left-10 text-[#0B1957] opacity-80">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"/>
                    </svg>
                </div>
                <div class="absolute bottom-6 left-6 text-[#9ECCFA]">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"/>
                    </svg>
                </div>

                <div class="relative w-full h-[460px] flex items-center justify-center">
                    <div class="w-56 h-[380px] bg-[#9ECCFA] rounded-[110px] overflow-hidden shadow-2xl border-4 border-[#F8F3EA] relative z-20 flex flex-col items-center justify-end">
                        <img 
                            src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?q=80&w=800&auto=format&fit=crop" 
                            alt="Container Vessel" 
                            class="w-full h-full object-cover"
                        />
                        <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur rounded-2xl p-3 text-center shadow-lg">
                            <span class="text-[10px] uppercase font-bold text-[#0B1957]/60 block tracking-wider">Maritime Corridor</span>
                            <span class="text-xs font-black text-[#0B1957]">Java Sea Logistics</span>
                        </div>
                    </div>

                    <div class="w-44 h-[260px] bg-[#0B1957] rounded-[90px] overflow-hidden shadow-xl border-4 border-[#F8F3EA] absolute -top-2 right-2 z-10">
                        <img 
                            src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=600&auto=format&fit=crop" 
                            alt="Logistics Warehouse" 
                            class="w-full h-full object-cover opacity-90"
                        />
                        <div class="absolute bottom-3 left-3 text-white">
                            <span class="text-[9px] uppercase font-bold text-[#9ECCFA] block">Air Cargo</span>
                            <span class="text-xs font-bold">Express Air Hub</span>
                        </div>
                    </div>

                    <div class="w-44 h-[250px] bg-[#D1E8FF] rounded-[90px] overflow-hidden shadow-xl border-4 border-[#F8F3EA] absolute -bottom-4 right-4 z-30">
                        <img 
                            src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?q=80&w=600&auto=format&fit=crop" 
                            alt="Port Crane" 
                            class="w-full h-full object-cover"
                        />
                        <div class="absolute bottom-3 left-3 right-3 bg-[#0B1957] text-white rounded-xl py-1.5 px-2.5 text-center shadow">
                            <span class="text-[10px] font-bold text-[#D1E8FF]">Tanjung Priok Hub</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- SECTION 1.5: SPECIFIC TRACKING RESULT (If searched, placed immediately under Hero for direct visibility) -->
        @if($searched)
            <div id="trackingResultSection" class="pt-2 pb-6">
                @if($shipment)
                    <div class="space-y-6">
                        
                        <div class="bg-white rounded-3xl p-6 border-2 border-[#0B1957] shadow-xl flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <span class="text-xs uppercase font-bold tracking-wider text-[#0B1957]/60 block">Hasil Pelacakan Nomor Resi</span>
                                <div class="flex flex-wrap items-center gap-3 mt-1">
                                    <span id="singleTrackingSwatch" class="w-4 h-4 rounded-full shrink-0 border-2 border-white shadow ring-1 ring-[#0B1957]/20 inline-block" title="Warna Ikon Kapal"></span>
                                    <h2 class="text-2xl sm:text-3xl font-black text-[#0B1957] font-mono">{{ $shipment->tracking_number }}</h2>
                                    <span class="shrink-0 whitespace-nowrap px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $shipment->status === 'delivered' ? 'bg-emerald-600 text-white' : ($shipment->status === 'exception' ? 'bg-rose-500 text-white' : 'bg-[#0B1957] text-[#D1E8FF]') }}">
                                        {{ str_replace('_', ' ', $shipment->status) }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-4 text-xs font-medium">
                                <div class="bg-[#F8F3EA] px-4 py-2.5 rounded-2xl border border-[#0B1957]/10">
                                    <span class="text-[#0B1957]/60 block text-[10px] uppercase font-bold">Carrier</span>
                                    <span class="font-bold text-[#0B1957] text-sm">{{ $shipment->carrier->name ?? 'CargoTrace' }}</span>
                                </div>
                                <div class="bg-[#F8F3EA] px-4 py-2.5 rounded-2xl border border-[#0B1957]/10">
                                    <span class="text-[#0B1957]/60 block text-[10px] uppercase font-bold">Layanan</span>
                                    <span class="font-bold text-[#0B1957] text-sm uppercase">{{ $shipment->service_type }}</span>
                                </div>
                                <div class="bg-[#F8F3EA] px-4 py-2.5 rounded-2xl border border-[#0B1957]/10">
                                    <span class="text-[#0B1957]/60 block text-[10px] uppercase font-bold">Kondisi ETA</span>
                                    @if($shipment->is_delayed)
                                        <span class="font-bold text-rose-600 text-sm">DELAY {{ $shipment->delay_hours }}h ({{ $shipment->delay_severity }})</span>
                                    @else
                                        <span class="font-bold text-emerald-600 text-sm">ON-TIME</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- 12-Col Responsive Grid for Results -->
                        <div class="grid grid-cols-12 gap-6 items-start">
                            
                            <!-- Single Shipment Map (Col 8) -->
                            <div class="col-span-12 lg:col-span-8 bg-white rounded-3xl overflow-hidden border border-[#0B1957]/10 shadow-xl flex flex-col">
                                <div class="p-5 border-b border-[#0B1957]/10 flex items-center justify-between bg-[#D1E8FF]/20">
                                    <div class="flex items-center gap-2">
                                        <i class="fa-solid fa-map-location-dot text-[#0B1957] text-lg"></i>
                                        <span class="font-bold text-[#0B1957] text-base">Rute Khusus Resi {{ $shipment->tracking_number }}</span>
                                    </div>
                                    <span class="text-xs text-[#0B1957]/60 font-medium">OpenStreetMap &bull; Leaflet.js</span>
                                </div>
                                <div id="shipmentMap" class="w-full h-[380px] z-10"></div>
                            </div>

                            <!-- Weather Card (Col 4) -->
                            <div class="col-span-12 lg:col-span-4 bg-white p-6 rounded-3xl border border-[#0B1957]/10 shadow-xl space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#0B1957]/60 flex items-center gap-1.5">
                                        <i class="fa-solid fa-cloud-sun text-[#4379F2]"></i> Cuaca di Lokasi Kargo
                                    </span>
                                    <span class="text-[10px] px-2.5 py-0.5 rounded-full font-bold {{ $weatherData['status'] === 'online' ? 'bg-[#D1E8FF] text-[#0B1957]' : 'bg-slate-200 text-slate-700' }}">
                                        {{ $weatherData['status'] === 'online' ? 'Open-Meteo' : 'Fallback' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between pt-2">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-2xl bg-[#D1E8FF] flex items-center justify-center text-[#0B1957] text-2xl">
                                            <i class="fa-solid {{ $weatherData['icon'] }} text-[#0B1957]"></i>
                                        </div>
                                        <div>
                                            <span class="text-3xl font-black text-[#0B1957] font-serif-title">{{ $weatherData['temperature'] }}&deg;C</span>
                                            <p class="text-xs font-semibold text-[#0B1957]/80">{{ $weatherData['condition'] }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right text-xs text-[#0B1957]/70 font-medium">
                                        <p><i class="fa-solid fa-wind mr-1"></i> {{ $weatherData['windspeed'] }} km/h</p>
                                        <p class="mt-0.5 text-[11px]">Arah: {{ $weatherData['winddirection'] }}&deg;</p>
                                    </div>
                                </div>

                                <!-- Parties -->
                                <div class="border-t border-[#0B1957]/10 pt-3 space-y-2 text-xs">
                                    <div>
                                        <span class="text-[10px] uppercase font-bold text-[#0B1957]/50 block">Pengirim:</span>
                                        <span class="font-bold text-[#0B1957]">{{ $shipment->sender_name }} ({{ $shipment->sender_address }})</span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] uppercase font-bold text-[#0B1957]/50 block">Penerima:</span>
                                        <span class="font-bold text-[#0B1957]">{{ $shipment->recipient_name }} ({{ $shipment->recipient_address }})</span>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                @else
                    <div class="bg-white p-10 rounded-3xl border-2 border-rose-300 shadow-xl max-w-lg mx-auto text-center space-y-3">
                        <div class="w-14 h-14 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto text-2xl">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <h3 class="text-xl font-bold text-[#0B1957]">Resi Tidak Ditemukan</h3>
                        <p class="text-xs text-[#0B1957]/70 leading-relaxed">
                            Nomor resi <strong class="font-mono text-rose-600 font-bold">{{ $trackingNumber }}</strong> belum terdaftar di sistem.
                        </p>
                    </div>
                @endif
            </div>
        @endif

        <!-- SECTION 2: DEDICATED GLOBAL LIVE MAP DUNIA (Always Visible & Interactive) -->
        <div id="globalLiveMapSection" class="pt-8">
            <div class="bg-white rounded-[32px] p-8 border-2 border-[#0B1957] shadow-2xl space-y-6">
                
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#0B1957]/10 pb-5">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#0B1957]/60">Live Telemetry & Geospatial Tracking</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#0B1957] mt-1">
                            Peta Dunia Live Pergerakan Kargo
                        </h2>
                        <p class="text-xs text-[#0B1957]/70 font-medium mt-1">
                            Visualisasi seluruh jalur maritim dan darat kargo aktif antar pelabuhan internasional & domestik.
                        </p>
                    </div>

                    <!-- Legend & Controls -->
                    <div class="flex flex-wrap items-center gap-2.5 text-xs font-bold">
                        <div class="px-3.5 py-1.5 rounded-2xl bg-[#0B1957] text-white flex items-center gap-2 shadow-sm">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#9ECCFA]"></span>
                            <span>On-Time</span>
                        </div>
                        <div class="px-3.5 py-1.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-600 animate-ping"></span>
                            <span>Delayed</span>
                        </div>

                        <!-- Mode Switcher: Peta Standar vs Satelit (3D Globe) -->
                        <div class="inline-flex rounded-2xl border-2 border-[#0B1957] p-0.5 bg-[#F8F3EA] shadow-sm">
                            <button id="btnDefault" onclick="switchMapLayer('default')" class="px-3 py-1 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-[#0B1957] text-white shadow">
                                <i class="fa-solid fa-earth-asia text-[11px] text-[#9ECCFA]"></i>
                                <span>Default OSM</span>
                            </button>
                            <button id="btnSatellite" onclick="switchMapLayer('satellite')" class="px-3 py-1 rounded-xl text-xs font-bold transition flex items-center gap-1.5 text-[#0B1957] hover:bg-[#D1E8FF]">
                                <i class="fa-solid fa-satellite text-[11px]"></i>
                                <span>Satelit</span>
                            </button>
                        </div>

                        <button onclick="resetGlobalMapView()" class="px-3.5 py-1.5 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957] hover:bg-[#D1E8FF] transition flex items-center gap-1.5">
                            <i class="fa-solid fa-arrows-rotate text-xs"></i>
                            <span>Reset Zoom</span>
                        </button>
                    </div>
                </div>

                <!-- Global 3D HD Globe Container (MapLibre GL Globe Projection, Height 520px) -->
                <div class="rounded-2xl overflow-hidden border-2 border-[#0B1957]/20 shadow-inner relative bg-[#050A24]">
                    <div id="globalWorldMap" class="w-full h-[520px] relative"></div>

                    <!-- Floating Info Badge Bottom-Left -->
                    <div id="layerIndicatorBadge" class="absolute bottom-3 left-3 z-20 bg-white/95 backdrop-blur px-3 py-1.5 rounded-xl border border-[#0B1957]/20 text-[11px] font-bold text-[#0B1957] shadow flex items-center gap-2 pointer-events-none">
                        <i id="layerIndicatorIcon" class="fa-solid fa-earth-asia text-[#0B1957]"></i>
                        <span id="layerIndicatorText">Globe 3D HD: OpenStreetMap &bull; MapLibre GL</span>
                    </div>

                    <!-- Floating Hint Top-Right -->
                    <div class="absolute top-3 right-3 z-20 bg-[#0B1957]/85 backdrop-blur text-[#D1E8FF] px-3 py-1.5 rounded-xl border border-[#9ECCFA]/30 text-[10px] font-semibold pointer-events-none hidden sm:flex items-center gap-1.5">
                        <i class="fa-solid fa-hand-pointer text-[#9ECCFA]"></i>
                        <span>Drag untuk putar &bull; Scroll untuk zoom &bull; Klik kapal untuk detail</span>
                    </div>
                </div>

                <!-- Map Info & Quick Active Cargo Links (Click card to focus on 3D Globe) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                    @foreach($globalMapRoutes as $idx => $gr)
                        <div 
                            id="world-card-{{ $idx }}"
                            onclick="focusGlobeCargo({{ $idx }})"
                            class="world-cargo-card p-4 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/10 hover:border-[#0B1957] hover:shadow-md transition cursor-pointer flex items-center justify-between gap-3 text-xs"
                        >
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <span data-world-swatch="{{ $idx }}" class="w-3.5 h-3.5 rounded-full shrink-0 border-2 border-white shadow ring-1 ring-[#0B1957]/20 inline-block" title="Warna Ikon Kapal"></span>
                                    <span class="font-mono font-bold text-[#0B1957] block truncate">{{ $gr['tracking_number'] }}</span>
                                </div>
                                <span class="text-[11px] text-[#0B1957]/70 block leading-snug mt-0.5">{{ $gr['origin'] }} &rarr; {{ $gr['destination'] }}</span>
                            </div>
                            <a href="/?tracking_number={{ $gr['tracking_number'] }}" onclick="event.stopPropagation()" class="shrink-0 whitespace-nowrap px-4 py-2 rounded-full bg-[#0B1957] text-white font-bold hover:bg-[#162770] transition text-[11px] inline-flex items-center gap-1.5 shadow-sm">
                                <span>Lacak Ini</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>

        <!-- SECTION 2: DEDICATED GLOBAL LIVE MAP DUNIA (Always Visible & Interactive) -->

        <!-- SECTION 4: NETWORK SUMMARY -->
        <div id="shipmentNetworkSection" class="pt-8 pb-12">
            <div class="bg-[#0B1957] text-[#D1E8FF] rounded-[32px] p-8 border-4 border-[#9ECCFA] shadow-2xl">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6 pb-4 border-b border-[#D1E8FF]/10">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#9ECCFA]">Fleet & Port Connectivity</span>
                        <h3 class="text-2xl font-black text-white mt-1">Jaringan Logistik Internasional & Domestik</h3>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="/login" class="px-5 py-2.5 rounded-full bg-[#9ECCFA] text-[#0B1957] font-bold text-xs hover:bg-white transition">
                            Masuk ke Dashboard
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-xs">
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                        <span class="text-[#9ECCFA] font-bold block mb-1">Port of Tanjung Priok</span>
                        <p class="text-[11px] text-[#D1E8FF]/70">Hub Jakarta Utara &bull; Gate Maritim Utama</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                        <span class="text-[#9ECCFA] font-bold block mb-1">Port of Tanjung Perak</span>
                        <p class="text-[11px] text-[#D1E8FF]/70">Surabaya Hub &bull; Gerbang Maritim Indonesia Timur</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                        <span class="text-[#9ECCFA] font-bold block mb-1">PSA Singapore Terminal</span>
                        <p class="text-[11px] text-[#D1E8FF]/70">Tanjong Pagar Terminal &bull; Global Transshipment Hub</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                        <span class="text-[#9ECCFA] font-bold block mb-1">Surabaya Distribution Center</span>
                        <p class="text-[11px] text-[#D1E8FF]/70">Rungkut Industrial Area &bull; Land Distribution</p>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="w-full bg-[#0B1957] text-[#D1E8FF] py-8 border-t-4 border-[#9ECCFA]">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-3">
                <span class="font-black text-white text-base">Cargo<span class="text-[#9ECCFA]">Trace</span></span>
                <span>&copy; 2026 Academic Portfolio Platform &bull; UAS Web Programming 2</span>
            </div>
            <div class="text-[#D1E8FF]/60 flex items-center gap-4">
                <span>Color Palette: #F8F3EA, #0B1957, #9ECCFA, #D1E8FF</span>
            </div>
        </div>
    </footer>

    <!-- 3D Globe HD (MapLibre GL JS v5+) & Leaflet Single Map Script -->
    <script>
        const globalMapRoutes = @json($globalMapRoutes);
        const globalColorMap = CargoTraceMap.buildColorMap(globalMapRoutes);
        let worldMap = null;
        let currentLayer = 'default';
        let globeVessels = [];
        let globePopups = [];

        const DEFAULT_CENTER = [110.0, -2.5];
        const DEFAULT_ZOOM = 2.4;

        function switchMapLayer(mode) {
            currentLayer = mode;
            const btnSat = document.getElementById('btnSatellite');
            const btnDef = document.getElementById('btnDefault');
            const badgeIcon = document.getElementById('layerIndicatorIcon');
            const badgeText = document.getElementById('layerIndicatorText');

            if (worldMap && worldMap.getLayer('osm-layer')) {
                const isSatellite = mode === 'satellite';
                worldMap.setLayoutProperty('osm-layer', 'visibility', isSatellite ? 'none' : 'visible');
                worldMap.setLayoutProperty('esri-sat-layer', 'visibility', isSatellite ? 'visible' : 'none');
                worldMap.setLayoutProperty('esri-label-layer', 'visibility', isSatellite ? 'visible' : 'none');
            }

            if (mode === 'satellite') {
                btnSat.className = "px-3 py-1 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-[#0B1957] text-white shadow";
                btnDef.className = "px-3 py-1 rounded-xl text-xs font-bold transition flex items-center gap-1.5 text-[#0B1957] hover:bg-[#D1E8FF]";
                badgeIcon.className = "fa-solid fa-satellite text-[#0B1957]";
                badgeText.innerText = "Globe 3D HD: Citra Satelit & Label • MapLibre GL";
            } else {
                btnDef.className = "px-3 py-1 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-[#0B1957] text-white shadow";
                btnSat.className = "px-3 py-1 rounded-xl text-xs font-bold transition flex items-center gap-1.5 text-[#0B1957] hover:bg-[#D1E8FF]";
                badgeIcon.className = "fa-solid fa-earth-asia text-[#0B1957]";
                badgeText.innerText = "Globe 3D HD: OpenStreetMap • MapLibre GL";
            }
        }

        function buildGlobeRouteGeometry(coordinates) {
            const segments = [];
            let segment = [coordinates[0]];

            for (let i = 1; i < coordinates.length; i++) {
                const [lng, lat] = coordinates[i];
                const [prevLng, prevLat] = coordinates[i - 1];
                const delta = lng - prevLng;
                if (Math.abs(delta) > 180) {
                    const edge = delta > 0 ? -180 : 180;
                    const unwrappedLng = lng + 2 * edge;
                    const fraction = unwrappedLng === prevLng ? 0 : (edge - prevLng) / (unwrappedLng - prevLng);
                    const edgeLat = prevLat + fraction * (lat - prevLat);

                    segment.push([edge, edgeLat]);
                    segments.push(segment);
                    segment = [[-edge, edgeLat]];
                }
                segment.push(coordinates[i]);
            }
            segments.push(segment);

            return segments.length === 1
                ? { type: 'LineString', coordinates }
                : { type: 'MultiLineString', coordinates: segments };
        }

        function buildGlobePopupHtml(route, cargoColor) {
            const isDelayed = route.is_delayed;
            return `
                <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; color: #0B1957; min-width: 195px;">
                    <div style="display:flex; align-items:center; gap:6px; margin-bottom:4px;">
                        <span style="width:11px; height:11px; border-radius:9999px; background:${cargoColor}; border:1.5px solid #0B1957; display:inline-block;"></span>
                        <strong style="font-size: 13px; font-family: monospace;">${route.tracking_number}</strong>
                    </div>
                    <div style="font-size: 11px; color: #475569; margin-bottom: 6px;">Carrier: <b style="color:#0B1957;">${route.carrier}</b></div>
                    <div style="font-size: 11px; border-top: 1px solid #e2e8f0; padding-top: 6px; line-height: 1.5;">
                        <div><b>Rute:</b> ${route.origin} &rarr; ${route.destination}</div>
                        <div><b>Status:</b> ${String(route.status || '').toUpperCase().replace(/_/g, ' ')}</div>
                        ${isDelayed
                            ? `<div style="color: #e11d48; font-weight: bold;">DELAY: ${route.delay_hours} Jam (${route.delay_severity})</div>`
                            : `<div style="color: #059669; font-weight: bold;">Kondisi: ON-TIME</div>`}
                    </div>
                    <a href="/?tracking_number=${route.tracking_number}" style="display:inline-flex; align-items:center; gap:5px; margin-top: 8px; background: #0B1957; color: white; padding: 5px 12px; border-radius: 9999px; text-decoration: none; font-size: 10px; font-weight: bold;">
                        <span>Lacak Kargo Ini</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            `;
        }

        function highlightWorldCard(index, color) {
            document.querySelectorAll('.world-cargo-card').forEach((el) => {
                el.style.boxShadow = '';
                el.style.borderColor = '';
            });
            if (index === null || index === undefined) return;
            const activeCard = document.getElementById(`world-card-${index}`);
            if (activeCard && color) {
                activeCard.style.borderColor = color;
                activeCard.style.boxShadow = `0 0 0 2px ${color}`;
            }
        }

        function focusGlobeCargo(index) {
            const vessel = globeVessels.find(v => v.index === index);
            if (!vessel || !worldMap) return;

            // Close all open popups first
            globePopups.forEach(p => { if (p && p.isOpen()) p.remove(); });

            worldMap.flyTo({
                center: vessel.coordinates,
                zoom: 5.2,
                speed: 1.15,
                essential: true
            });

            if (globePopups[index]) {
                globePopups[index].setLngLat(vessel.coordinates).addTo(worldMap);
            }
            highlightWorldCard(index, vessel.color);
        }

        function resetGlobalMapView() {
            globePopups.forEach(p => { if (p && p.isOpen()) p.remove(); });
            highlightWorldCard(null, null);
            if (worldMap) {
                worldMap.flyTo({
                    center: DEFAULT_CENTER,
                    zoom: DEFAULT_ZOOM,
                    pitch: 0,
                    bearing: 0,
                    speed: 1.2,
                    essential: true
                });
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Prepare GeoJSON features & vessel markers
            const routeFeatures = [];
            const portFeatures = [];
            globeVessels = [];

            globalMapRoutes.forEach((route, index) => {
                const isDelayed = route.is_delayed;
                const key = route.tracking_number || String(route.id || index);
                const cargoColor = globalColorMap[key] || CargoTraceMap.getDeterministicColor(route.tracking_number, route.id);

                // Sync bright swatch color to card below globe
                const swatch = document.querySelector(`[data-world-swatch="${index}"]`);
                if (swatch) {
                    swatch.style.backgroundColor = cargoColor;
                }

                const points = route.points;
                const coordinates = points.map(p => [p.longitude, p.latitude]);
                const current = route.current_position;
                const currentPointIndex = current
                    ? coordinates.map(([lng, lat]) => lng === current.longitude && lat === current.latitude).lastIndexOf(true)
                    : -1;
                if (coordinates.length > 1) {
                    routeFeatures.push({
                        type: 'Feature',
                        properties: {
                            index: index,
                            tracking_number: route.tracking_number,
                            color: cargoColor,
                            isDelayed: Boolean(isDelayed)
                        },
                        geometry: buildGlobeRouteGeometry(coordinates)
                    });
                }

                points.forEach((p, pointIndex) => {
                    portFeatures.push({
                        type: 'Feature',
                        properties: {
                            title: p.title,
                            location: p.location || '',
                            color: p.type === 'destination' ? '#10b981' : cargoColor,
                            isCurrent: pointIndex === currentPointIndex
                        },
                        geometry: {
                            type: 'Point',
                            coordinates: coordinates[pointIndex]
                        }
                    });
                });

                if (currentPointIndex !== -1) {
                    const next = points[currentPointIndex + 1];
                    const from = next ? current : points[currentPointIndex - 1] || current;
                    const to = next || current;
                    globeVessels.push({
                        index: index,
                        coordinates: coordinates[currentPointIndex],
                        bearing: CargoTraceMap.calculateBearing(from.latitude, from.longitude, to.latitude, to.longitude),
                        color: cargoColor,
                        route: route
                    });
                }
            });

            // 1. Initialize 3D Interactive HD Globe with MapLibre GL JS v5+
            const globeEl = document.getElementById('globalWorldMap');
            if (globeEl && typeof maplibregl !== 'undefined') {
                worldMap = new maplibregl.Map({
                    container: 'globalWorldMap',
                    center: DEFAULT_CENTER,
                    zoom: DEFAULT_ZOOM,
                    interactive: true,
                    dragPan: true,
                    dragRotate: true,
                    scrollZoom: true,
                    touchZoomRotate: true,
                    cooperativeGestures: false,
                    pixelRatio: Math.min(window.devicePixelRatio || 1, 2),
                    style: {
                        version: 8,
                        projection: { type: 'globe' },
                        sky: {
                            'sky-color': '#050A24',
                            'horizon-color': '#0B1957',
                            'fog-color': '#0B1957',
                            'sky-horizon-blend': 0.85,
                            'atmosphere-blend': ['interpolate', ['linear'], ['zoom'], 0, 1, 5, 0.75, 7, 0]
                        },
                        sources: {
                            'osm-tiles': {
                                type: 'raster',
                                tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],
                                tileSize: 256,
                                maxzoom: 19,
                                attribution: '&copy; OpenStreetMap contributors'
                            },
                            'esri-sat-tiles': {
                                type: 'raster',
                                tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'],
                                tileSize: 256,
                                maxzoom: 18,
                                attribution: '&copy; Esri'
                            },
                            'esri-label-tiles': {
                                type: 'raster',
                                tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}'],
                                tileSize: 256,
                                maxzoom: 18
                            }
                        },
                        layers: [
                            {
                                id: 'osm-layer',
                                type: 'raster',
                                source: 'osm-tiles',
                                layout: { visibility: 'visible' }
                            },
                            {
                                id: 'esri-sat-layer',
                                type: 'raster',
                                source: 'esri-sat-tiles',
                                layout: { visibility: 'none' }
                            },
                            {
                                id: 'esri-label-layer',
                                type: 'raster',
                                source: 'esri-label-tiles',
                                layout: { visibility: 'none' }
                            }
                        ]
                    }
                });

                worldMap.addControl(new maplibregl.NavigationControl({ visualizePitch: true }), 'top-left');
                worldMap.on('rotate', () => {
                    globeEl.style.setProperty('--globe-bearing', `${worldMap.getBearing()}deg`);
                });

                // Cancel the camera transition before MapLibre starts handling the gesture.
                const canvasContainer = worldMap.getCanvasContainer();
                const interruptCamera = (event) => {
                    if ((!event.touches || event.touches.length === 1) && worldMap.isEasing()) {
                        worldMap.stop();
                    }
                };
                canvasContainer.addEventListener('mousedown', interruptCamera, { capture: true, passive: true });
                canvasContainer.addEventListener('touchstart', interruptCamera, { capture: true, passive: true });

                worldMap.once('style.load', () => {
                    switchMapLayer(currentLayer);

                    // Add Cargo Routes GeoJSON Layer
                    worldMap.addSource('cargo-routes', {
                        type: 'geojson',
                        tolerance: 0,
                        data: {
                            type: 'FeatureCollection',
                            features: routeFeatures
                        }
                    });

                    worldMap.addLayer({
                        id: 'cargo-routes-layer',
                        type: 'line',
                        source: 'cargo-routes',
                        layout: {
                            'line-join': 'round',
                            'line-cap': 'round'
                        },
                        paint: {
                            'line-color': ['get', 'color'],
                            'line-width': ['case', ['get', 'isDelayed'], 3.5, 3],
                            'line-dasharray': [4, 3],
                            'line-opacity': 0.92
                        }
                    });

                    // Add Port Points GeoJSON Layer
                    worldMap.addSource('cargo-ports', {
                        type: 'geojson',
                        data: {
                            type: 'FeatureCollection',
                            features: portFeatures
                        }
                    });

                    worldMap.addLayer({
                        id: 'cargo-ports-layer',
                        type: 'circle',
                        source: 'cargo-ports',
                        paint: {
                            'circle-radius': ['case', ['get', 'isCurrent'], 6, 5],
                            'circle-color': ['get', 'color'],
                            'circle-stroke-width': 2,
                            'circle-stroke-color': '#FFFFFF'
                        }
                    });

                    // Route line click interaction
                    worldMap.on('mouseenter', 'cargo-routes-layer', () => {
                        worldMap.getCanvas().style.cursor = 'pointer';
                    });
                    worldMap.on('mouseleave', 'cargo-routes-layer', () => {
                        worldMap.getCanvas().style.cursor = '';
                    });
                    worldMap.on('click', 'cargo-routes-layer', (e) => {
                        const feature = e.features && e.features[0];
                        if (!feature) return;
                        const idx = feature.properties.index;
                        focusGlobeCargo(idx);
                    });

                    // Add Sharp SVG Cargo Ship Markers (maplibregl.Marker)
                    globeVessels.forEach((v) => {
                        const el = document.createElement('div');
                        el.className = 'cargo-globe-marker';
                        el.title = `${v.route.tracking_number} (${v.route.origin} → ${v.route.destination})`;
                        el.innerHTML = `
                            <svg width="32" height="32" viewBox="0 -0.25 36 36" style="--ship-bearing: ${v.bearing}deg" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 2.5 C21.5 6.5 24.5 11.5 24.5 17.5 L24.5 29.5 C24.5 31.4 22.9 33 21 33 L15 33 C13.1 33 11.5 31.4 11.5 29.5 L11.5 17.5 C11.5 11.5 14.5 6.5 18 2.5 Z"
                                      fill="${v.color}" stroke="#FFFFFF" stroke-width="2.2" stroke-linejoin="round"/>
                                <rect x="14" y="13" width="8" height="4.2" rx="1" fill="#0B1957" fill-opacity="0.72" stroke="#FFFFFF" stroke-width="0.8"/>
                                <rect x="14" y="18.2" width="8" height="4.2" rx="1" fill="#0B1957" fill-opacity="0.72" stroke="#FFFFFF" stroke-width="0.8"/>
                                <rect x="13.5" y="24.2" width="9" height="4.5" rx="1.2" fill="#FFFFFF" stroke="#0B1957" stroke-width="1"/>
                                <circle cx="18" cy="8.8" r="1.4" fill="#FFFFFF"/>
                            </svg>
                        `;

                        const popup = new maplibregl.Popup({ offset: 18, maxWidth: '260px' })
                            .setHTML(buildGlobePopupHtml(v.route, v.color));

                        el.addEventListener('click', (ev) => {
                            ev.stopPropagation();
                            globePopups.forEach(p => { if (p && p !== popup && p.isOpen()) p.remove(); });
                            popup.setLngLat(v.coordinates).addTo(worldMap);
                            highlightWorldCard(v.index, v.color);
                        });

                        new maplibregl.Marker({
                            element: el,
                            anchor: 'center',
                            subpixelPositioning: true
                        })
                            .setLngLat(v.coordinates)
                            .addTo(worldMap);

                        globePopups[v.index] = popup;
                    });
                });
            }

            // 2. Initialize Single Shipment Map if searched (Flat 2D OSM)
            @if($searched && $shipment && $mapData)
                const singleMapData = @json($mapData);
                const singleTracking = @json($shipment->tracking_number);
                const singleStatus = @json($shipment->status);
                const singleColor = globalColorMap[singleTracking] || CargoTraceMap.getDeterministicColor(singleTracking, {{ $shipment->id }});

                const singleSwatch = document.getElementById('singleTrackingSwatch');
                if (singleSwatch) {
                    singleSwatch.style.backgroundColor = singleColor;
                }

                const singleMap = L.map('shipmentMap').setView([singleMapData.current_position.latitude, singleMapData.current_position.longitude], 6);

                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                    maxZoom: 18,
                }).addTo(singleMap);

                if (singleMapData.polyline && singleMapData.polyline.length > 1) {
                    const singlePoly = L.polyline(singleMapData.polyline, {
                        color: singleColor,
                        weight: 4,
                        opacity: 0.92,
                        dashArray: '8, 8'
                    }).addTo(singleMap);
                    singleMap.fitBounds(singlePoly.getBounds(), { padding: [40, 40] });
                }

                const singlePts = Array.isArray(singleMapData.points) ? singleMapData.points : [];
                const singleVessel = CargoTraceMap.resolveVesselPositionAndBearing(singlePts, singleMapData.polyline, singleStatus);

                singlePts.forEach(p => {
                    if (singleVessel.vesselPoint && p.latitude === singleVessel.vesselPoint.latitude && p.longitude === singleVessel.vesselPoint.longitude) {
                        return;
                    }
                    L.circleMarker([p.latitude, p.longitude], {
                        radius: p.type === 'checkpoint' ? 4.5 : 6,
                        fillColor: p.type === 'destination' ? '#059669' : singleColor,
                        color: '#ffffff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.95
                    }).addTo(singleMap).bindPopup(`<strong>${p.title}</strong><br>${p.location || ''}`);
                });

                if (singleVessel.vesselPoint) {
                    L.marker([singleVessel.vesselPoint.latitude, singleVessel.vesselPoint.longitude], {
                        icon: CargoTraceMap.createShipSvgIcon(singleColor, singleVessel.bearing, true),
                        zIndexOffset: 500
                    }).addTo(singleMap).bindPopup(`<strong>${singleTracking}</strong><br>${singleVessel.vesselPoint.title || ''}`);
                }
            @endif
        });

        // Auto-scroll to tracking result if searched
        @if($searched)
            setTimeout(() => {
                const resultSection = document.getElementById('trackingResultSection');
                if (resultSection) {
                    resultSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }, 300);
        @endif
    </script>

</body>
</html>
