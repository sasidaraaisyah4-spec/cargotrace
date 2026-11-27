@extends('layouts.dashboard')

@section('title', 'Carriers Management')
@section('header_title', 'Master Data: Logistics Carriers & Partners')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-[#0B1957]/10 shadow-xl flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#0B1957] flex items-center gap-2">
                <i class="fa-solid fa-truck-plane text-[#0B1957]"></i>
                <span>Mitra Ekspedisi & Shipping Lines</span>
            </h2>
            <p class="text-xs text-[#0B1957]/60 font-medium mt-0.5">Kelola data penyedia jasa transportasi udara, maritim, dan darat.</p>
        </div>
        @if(auth()->user()->role === 'admin')
            <button onclick="document.getElementById('createCarrierModal').classList.remove('hidden')" class="px-5 py-2.5 rounded-full bg-[#0B1957] text-white text-xs font-bold hover:bg-[#162770] transition flex items-center gap-2 shadow-md">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah Carrier</span>
            </button>
        @endif
    </div>

    <!-- Carriers Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($carriers as $c)
            <div class="bg-white p-6 rounded-3xl border border-[#0B1957]/10 shadow-xl flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase font-mono bg-[#D1E8FF] text-[#0B1957] border border-[#0B1957]/10">
                            {{ $c->code }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $c->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $c->status }}
                        </span>
                    </div>
                    <h3 class="text-base font-black text-[#0B1957]">{{ $c->name }}</h3>
                    <p class="text-xs text-[#0B1957]/70 mt-1 font-medium"><i class="fa-solid fa-user-tie text-[10px] mr-1 text-[#0B1957]/50"></i> {{ $c->contact_person ?? 'Operational Dispatch' }}</p>
                </div>

                <div class="border-t border-[#0B1957]/10 pt-3 space-y-1.5 text-xs text-[#0B1957]/70 font-medium">
                    <p><i class="fa-solid fa-phone mr-1.5 text-[10px] text-[#0B1957]/50"></i> {{ $c->phone ?? 'N/A' }}</p>
                    <p><i class="fa-solid fa-envelope mr-1.5 text-[10px] text-[#0B1957]/50"></i> {{ $c->email ?? 'N/A' }}</p>
                    <div class="pt-2 flex justify-between items-center text-[11px] font-bold text-[#0B1957]">
                        <span>Kargo Tertaut:</span>
                        <span class="font-mono bg-[#F8F3EA] px-2.5 py-0.5 rounded-lg border border-[#0B1957]/10">{{ $c->shipments_count ?? $c->shipments()->count() }} Shipment</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 text-[#0B1957]/50 text-xs">Belum ada data carrier.</div>
        @endforelse
    </div>

    <!-- Create Carrier Modal -->
    <div id="createCarrierModal" class="hidden fixed inset-0 z-50 bg-[#0B1957]/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-[32px] p-8 max-w-md w-full border-2 border-[#0B1957] shadow-2xl">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-[#0B1957]/10">
                <h3 class="text-base font-black text-[#0B1957]">Tambah Mitra Carrier</h3>
                <button onclick="document.getElementById('createCarrierModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <form action="{{ route('dashboard.carriers.store') }}" method="POST" class="space-y-3.5 text-xs font-semibold text-[#0B1957]">
                @csrf
                <div>
                    <label class="block mb-1">Nama Perusahaan Ekspedisi *</label>
                    <input type="text" name="name" required placeholder="contoh: Evergreen Marine Corp" class="w-full py-2.5 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block mb-1">Kode Unik (Max 50) *</label>
                        <input type="text" name="code" required placeholder="EMC" class="w-full py-2.5 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957] font-mono">
                    </div>
                    <div>
                        <label class="block mb-1">Status</label>
                        <select name="status" class="w-full py-2.5 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957]">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block mb-1">Contact Person</label>
                    <input type="text" name="contact_person" placeholder="Nama representatif..." class="w-full py-2.5 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block mb-1">No. Telepon</label>
                        <input type="text" name="phone" placeholder="+62..." class="w-full py-2.5 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957]">
                    </div>
                    <div>
                        <label class="block mb-1">Email Resmi</label>
                        <input type="email" name="email" placeholder="ops@..." class="w-full py-2.5 px-3 rounded-2xl bg-[#F8F3EA] border border-[#0B1957]/20 text-[#0B1957]">
                    </div>
                </div>
                <div class="pt-3 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('createCarrierModal').classList.add('hidden')" class="px-5 py-2.5 rounded-full border border-[#0B1957]/20 text-[#0B1957] font-bold">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#0B1957] text-white font-bold hover:bg-[#162770]">Simpan Carrier</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
