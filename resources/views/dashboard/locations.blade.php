@extends('layouts.dashboard')

@section('title', 'Locations & Hubs')
@section('header_title', 'Master Data: Ports, Warehouses & Hub Locations')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-[#0B1957]/10 shadow-xl flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#0B1957] flex items-center gap-2">
                <i class="fa-solid fa-warehouse text-[#0B1957]"></i>
                <span>Titik Pelabuhan, Gudang & Hub Logistik</span>
            </h2>
            <p class="text-xs text-[#0B1957]/60 font-medium mt-0.5">Daftar lokasi origin, destination, dan koordinat geospasial GPS.</p>
        </div>
        @if(auth()->user()->role === 'admin')
            <button onclick="document.getElementById('createLocationModal').classList.remove('hidden')" class="px-5 py-2.5 rounded-full bg-[#0B1957] text-white text-xs font-bold hover:bg-[#162770] transition flex items-center gap-2 shadow-md">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah Lokasi</span>
            </button>
        @endif
    </div>

    <!-- Locations Table -->
    <div class="bg-white p-7 rounded-3xl border border-[#0B1957]/10 shadow-xl overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#0B1957]/10 text-[#0B1957]/60 font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">Kode Hub</th>
                        <th class="py-3 px-4">Nama Fasilitas</th>
                        <th class="py-3 px-4">Tipe Fasilitas</th>
                        <th class="py-3 px-4">Kota & Negara</th>
                        <th class="py-3 px-4">Koordinat GPS</th>
                        <th class="py-3 px-4">Alamat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#0B1957]/5 font-medium">
                    @forelse($locations as $loc)
                        <tr class="hover:bg-[#F8F3EA]/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#0B1957]">
                                <span class="px-2.5 py-1 rounded-lg bg-[#D1E8FF] border border-[#0B1957]/10">{{ $loc->code }}</span>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-[#0B1957]">
                                {{ $loc->name }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $loc->type === 'port' ? 'bg-[#0B1957] text-[#D1E8FF]' : ($loc->type === 'warehouse' ? 'bg-[#9ECCFA] text-[#0B1957]' : 'bg-[#D1E8FF] text-[#0B1957]') }}">
                                    {{ $loc->type }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-[#0B1957]">
                                {{ $loc->city }}, <strong class="font-mono">{{ $loc->country_code }}</strong>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-[11px] text-[#4379F2]">
                                @if($loc->latitude && $loc->longitude)
                                    <i class="fa-solid fa-location-crosshairs mr-1"></i> {{ $loc->latitude }}, {{ $loc->longitude }}
                                @else
                                    <span class="text-slate-400">N/A</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-[#0B1957]/70 text-[11px] max-w-xs truncate">
                                {{ $loc->address }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-[#0B1957]/50">Belum ada data lokasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Location Modal -->
    <div id="createLocationModal" class="hidden fixed inset-0 z-50 bg-[#0B1957]/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-[32px] p-8 max-w-lg w-full border-2 border-[#0B1957] shadow-2xl">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-[#0B1957]/10">
                <h3 class="text-base font-black text-[#0B1957]">Tambah Titik Lokasi / Hub</h3>
                <button onclick="document.getElementById('createLocationModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <form action="{{ route('dashboard.locations.store') }}" method="POST" class="space-y-3 text-xs font-semibold text-[#0B1957]">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block mb-1">Kode Unik *</label>
                        <input type="text" name="code" required placeholder="IDJKT-CGK" class="w-full py-2 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 font-mono text-[#0B1957]">
                    </div>
                    <div>
                        <label class="block mb-1">Tipe Fasilitas *</label>
                        <select name="type" class="w-full py-2 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957]">
                            <option value="port">Port (Pelabuhan Laut)</option>
                            <option value="warehouse">Warehouse (Gudang)</option>
                            <option value="hub">Hub (Distribusi)</option>
                            <option value="checkpoint">Checkpoint</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block mb-1">Nama Fasilitas *</label>
                    <input type="text" name="name" required placeholder="contoh: Soekarno-Hatta Cargo Terminal" class="w-full py-2 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block mb-1">Kota *</label>
                        <input type="text" name="city" required placeholder="Tangerang" class="w-full py-2 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957]">
                    </div>
                    <div>
                        <label class="block mb-1">Kode Negara *</label>
                        <input type="text" name="country_code" value="ID" required class="w-full py-2 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957] font-mono">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block mb-1">Latitude</label>
                        <input type="number" step="0.0000001" name="latitude" placeholder="-6.1255" class="w-full py-2 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957] font-mono">
                    </div>
                    <div>
                        <label class="block mb-1">Longitude</label>
                        <input type="number" step="0.0000001" name="longitude" placeholder="106.6558" class="w-full py-2 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957] font-mono">
                    </div>
                </div>
                <div>
                    <label class="block mb-1">Alamat Lengkap *</label>
                    <textarea name="address" rows="2" required placeholder="Jl. Bandara..." class="w-full py-2 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957]"></textarea>
                </div>
                <div class="pt-3 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('createLocationModal').classList.add('hidden')" class="px-5 py-2.5 rounded-full border border-[#0B1957]/20 text-[#0B1957] font-bold">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#0B1957] text-white font-bold hover:bg-[#162770]">Simpan Lokasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
