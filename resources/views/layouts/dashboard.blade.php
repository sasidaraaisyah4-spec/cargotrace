<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — CargoTrace Platform</title>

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
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Leaflet.js -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    @include('partials.map-helpers')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,700&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F3EA;
            color: #0B1957;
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
    </style>
    @yield('styles')
</head>
<body class="min-h-screen flex antialiased selection:bg-[#0B1957] selection:text-white flex-col">

    @php
        $isCustomer = auth()->user()->role === 'customer';
        $unreadCount = auth()->user()->unreadNotifications()->count();
    @endphp

    @if($isCustomer)
        <!-- ============================================================= -->
        <!-- CUSTOMER TOPBAR LAYOUT (Tanpa Sidebar Kiri, Lebih Bersih & Luas) -->
        <!-- ============================================================= -->
        <header class="w-full bg-[#0B1957] text-[#D1E8FF] sticky top-0 z-50 shadow-xl border-b-2 border-[#9ECCFA]">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                
                <!-- Brand Logo -->
                <div class="flex items-center gap-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#9ECCFA] text-[#0B1957] flex items-center justify-center font-black text-xl shadow-md">
                            <i class="fa-solid fa-ship text-base"></i>
                        </div>
                        <div>
                            <span class="text-xl font-black tracking-tight text-white">Cargo<span class="text-[#9ECCFA]">Trace</span></span>
                            <span class="hidden sm:block text-[10px] text-[#D1E8FF]/60 font-semibold tracking-wider uppercase">Customer Portal</span>
                        </div>
                    </a>

                    <!-- Topbar Navigation Links -->
                    <nav class="hidden md:flex items-center gap-2 text-xs font-bold">
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-full transition flex items-center gap-2 {{ request()->routeIs('dashboard') ? 'bg-[#9ECCFA] text-[#0B1957] shadow-sm' : 'text-[#D1E8FF] hover:bg-white/10 hover:text-white' }}">
                            <i class="fa-solid fa-chart-pie"></i>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('dashboard.shipments') }}" class="px-4 py-2 rounded-full transition flex items-center gap-2 {{ request()->routeIs('dashboard.shipments*') ? 'bg-[#9ECCFA] text-[#0B1957] shadow-sm' : 'text-[#D1E8FF] hover:bg-white/10 hover:text-white' }}">
                            <i class="fa-solid fa-boxes-packing"></i>
                            <span>Kargo Saya</span>
                        </a>

                        <a href="{{ route('dashboard.livemap') }}" class="px-4 py-2 rounded-full transition flex items-center gap-2 {{ request()->routeIs('dashboard.livemap') ? 'bg-[#9ECCFA] text-[#0B1957] shadow-sm' : 'text-[#D1E8FF] hover:bg-white/10 hover:text-white' }}">
                            <i class="fa-solid fa-earth-asia"></i>
                            <span>Live Map</span>
                        </a>

                        <a href="{{ route('tracking.home') }}" target="_blank" class="px-4 py-2 rounded-full text-[#D1E8FF] hover:bg-white/10 hover:text-white transition flex items-center gap-2">
                            <i class="fa-solid fa-satellite-dish text-[#9ECCFA]"></i>
                            <span>Lacak Publik</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-[#D1E8FF]/50"></i>
                        </a>
                    </nav>
                </div>

                <!-- Right Topbar Items: Notifications, Profile Pill & Logout -->
                <div class="flex items-center gap-4 text-xs">
                    
                    <!-- Notification Bell Button -->
                    <a href="{{ route('dashboard.notifications') }}" class="relative w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-[#D1E8FF] hover:text-white transition" title="Notifikasi">
                        <i class="fa-solid fa-bell text-sm"></i>
                        @if($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-[#9ECCFA] text-[#0B1957] font-black text-[10px] flex items-center justify-center shadow-md animate-bounce">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Customer Profile Pill -->
                    <div class="flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-white/10 border border-white/10">
                        <div class="w-7 h-7 rounded-full bg-[#9ECCFA] text-[#0B1957] font-black text-xs flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="font-bold text-white max-w-[130px] truncate hidden sm:inline">{{ auth()->user()->name }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase bg-[#D1E8FF] text-[#0B1957]">Customer</span>
                    </div>

                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-full bg-white/10 hover:bg-rose-600 text-white font-bold transition flex items-center gap-1.5 text-xs shadow-sm" title="Keluar">
                            <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>

            </div>
        </header>

        <!-- Customer Main Container (No left sidebar margin) -->
        <div class="w-full max-w-7xl mx-auto flex-1 flex flex-col">
            <!-- Flash Messages -->
            <div class="px-6 pt-6">
                @if(session('success'))
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-semibold flex items-center gap-3 shadow-sm">
                        <i class="fa-solid fa-circle-check text-base text-emerald-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('warning'))
                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-300 text-amber-800 text-xs font-semibold flex items-center gap-3 shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation text-base text-amber-600"></i>
                        <span>{{ session('warning') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-300 text-rose-800 text-xs font-semibold flex items-center gap-3 shadow-sm">
                        <i class="fa-solid fa-circle-xmark text-base text-rose-600"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif
            </div>

            <!-- Page Body Content -->
            <main class="p-6 flex-1">
                @yield('content')
            </main>
        </div>

    @else
        <!-- ============================================================= -->
        <!-- STAFF / ADMIN SIDEBAR LAYOUT (Khusus Operator & Administrator) -->
        <!-- ============================================================= -->
        <aside class="w-64 bg-[#0B1957] text-[#D1E8FF] flex flex-col justify-between fixed inset-y-0 z-40 shadow-2xl border-r border-[#9ECCFA]/20">
            <div>
                <div class="p-6 border-b border-[#D1E8FF]/10 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-[#9ECCFA] text-[#0B1957] flex items-center justify-center font-black text-xl shadow-md">
                        <i class="fa-solid fa-ship text-base"></i>
                    </div>
                    <div>
                        <span class="text-xl font-black tracking-tight text-white">Cargo<span class="text-[#9ECCFA]">Trace</span></span>
                        <span class="block text-[11px] text-[#D1E8FF]/60 font-medium uppercase font-mono">{{ auth()->user()->role }} Console</span>
                    </div>
                </div>

                <nav class="p-4 space-y-1.5 text-sm font-semibold">
                    <div class="px-3 py-2 text-[10px] font-black uppercase tracking-wider text-[#9ECCFA]/70">Staff Menu</div>
                    
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->routeIs('dashboard') ? 'bg-[#9ECCFA] text-[#0B1957] font-bold shadow-md' : 'text-[#D1E8FF] hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-chart-pie w-5"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('dashboard.shipments') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->routeIs('dashboard.shipments*') ? 'bg-[#9ECCFA] text-[#0B1957] font-bold shadow-md' : 'text-[#D1E8FF] hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-boxes-packing w-5"></i>
                        <span>All Shipments</span>
                    </a>

                    <a href="{{ route('dashboard.shipments.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->routeIs('dashboard.shipments.create') ? 'bg-[#9ECCFA] text-[#0B1957] font-bold shadow-md' : 'text-[#D1E8FF] hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-circle-plus w-5"></i>
                        <span>New Shipment</span>
                    </a>

                    <a href="{{ route('dashboard.livemap') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->routeIs('dashboard.livemap') ? 'bg-[#9ECCFA] text-[#0B1957] font-bold shadow-md' : 'text-[#D1E8FF] hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-earth-asia w-5"></i>
                        <span>Live Fleet Map</span>
                    </a>

                    <div class="pt-4 px-3 py-2 text-[10px] font-black uppercase tracking-wider text-[#9ECCFA]/70">Master Data</div>

                    <a href="{{ route('dashboard.carriers') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->routeIs('dashboard.carriers*') ? 'bg-[#9ECCFA] text-[#0B1957] font-bold shadow-md' : 'text-[#D1E8FF] hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-truck-plane w-5"></i>
                        <span>Carriers</span>
                    </a>

                    <a href="{{ route('dashboard.locations') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->routeIs('dashboard.locations*') ? 'bg-[#9ECCFA] text-[#0B1957] font-bold shadow-md' : 'text-[#D1E8FF] hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-warehouse w-5"></i>
                        <span>Locations Hub</span>
                    </a>

                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('dashboard.auditlogs') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->routeIs('dashboard.auditlogs') ? 'bg-[#9ECCFA] text-[#0B1957] font-bold shadow-md' : 'text-[#D1E8FF] hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-shield-halved w-5"></i>
                        <span>Audit Trail Logs</span>
                    </a>
                    @endif

                    <div class="pt-4 px-3 py-2 text-[10px] font-black uppercase tracking-wider text-[#9ECCFA]/70">Tracking & Alerts</div>

                    <a href="{{ route('tracking.home') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-[#D1E8FF] hover:bg-white/10 hover:text-white transition">
                        <i class="fa-solid fa-satellite-dish w-5 text-[#9ECCFA]"></i>
                        <span>Public Tracker</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px] ml-auto text-[#D1E8FF]/50"></i>
                    </a>

                    <a href="{{ route('dashboard.notifications') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->routeIs('dashboard.notifications') ? 'bg-[#9ECCFA] text-[#0B1957] font-bold shadow-md' : 'text-[#D1E8FF] hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-bell w-5 text-[#9ECCFA]"></i>
                        <span>Notifications</span>
                        @if($unreadCount > 0)
                            <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-black bg-[#9ECCFA] text-[#0B1957]">{{ $unreadCount }}</span>
                        @endif
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-[#D1E8FF]/10 bg-[#07113D]">
                <div class="flex items-center justify-between mb-3 px-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full bg-[#9ECCFA] text-[#0B1957] flex items-center justify-center font-black text-xs shadow">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-xs font-bold text-white truncate max-w-[110px]">{{ auth()->user()->name }}</p>
                            <span class="text-[10px] px-2 py-0.5 rounded-full uppercase font-bold tracking-wider bg-[#D1E8FF] text-[#0B1957]">
                                {{ auth()->user()->role }}
                            </span>
                        </div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-xs font-bold flex items-center justify-center gap-2 py-2 px-3 rounded-xl bg-white/10 hover:bg-rose-500 text-white transition">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content for Admin/Staff -->
        <div class="ml-64 flex-1 flex flex-col min-h-screen">
            <header class="h-16 border-b border-[#0B1957]/10 bg-[#F8F3EA]/90 backdrop-blur sticky top-0 z-30 px-8 flex items-center justify-between">
                <h1 class="text-lg font-black text-[#0B1957] tracking-tight flex items-center gap-2">
                    @yield('header_title', 'CargoTrace Management')
                </h1>
                <div class="flex items-center gap-4 text-xs font-semibold">
                    <span class="px-3.5 py-1.5 rounded-full bg-[#D1E8FF] text-[#0B1957] border border-[#0B1957]/15 flex items-center gap-2 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                        Staff Console Aktif
                    </span>
                </div>
            </header>

            <div class="px-8 pt-6">
                @if(session('success'))
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-semibold flex items-center gap-3 shadow-sm">
                        <i class="fa-solid fa-circle-check text-base text-emerald-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('warning'))
                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-300 text-amber-800 text-xs font-semibold flex items-center gap-3 shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation text-base text-amber-600"></i>
                        <span>{{ session('warning') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-300 text-rose-800 text-xs font-semibold flex items-center gap-3 shadow-sm">
                        <i class="fa-solid fa-circle-xmark text-base text-rose-600"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif
            </div>

            <main class="p-8 flex-1">
                @yield('content')
            </main>
        </div>
    @endif

    <!-- Shared Footer -->
    <footer class="border-t border-[#0B1957]/10 py-6 px-8 text-xs text-[#0B1957]/60 flex items-center justify-between font-medium bg-[#F8F3EA]">
        <span>&copy; 2026 CargoTrace — Global Shipment Visibility & Tracking Platform (UAS Web Programming 2)</span>
        <span>Palette: #F8F3EA &bull; #0B1957 &bull; #9ECCFA &bull; #D1E8FF</span>
    </footer>

    @yield('scripts')
</body>
</html>
