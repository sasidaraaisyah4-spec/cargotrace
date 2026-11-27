<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — CargoTrace Platform</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,600;0,700;1,700&display=swap');
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F3EA;
            color: #0B1957;
        }
        .font-serif-title {
            font-family: 'Playfair Display', Georgia, serif;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 selection:bg-[#0B1957] selection:text-white relative overflow-hidden">

    <!-- Decorative Corner Pill Ornaments (Matching the Palette) -->
    <div class="absolute -top-16 -left-16 w-64 h-64 bg-[#D1E8FF] rounded-full blur-2xl pointer-events-none opacity-60"></div>
    <div class="absolute -bottom-16 -right-16 w-72 h-72 bg-[#9ECCFA] rounded-full blur-2xl pointer-events-none opacity-60"></div>

    <div class="max-w-md w-full relative z-10">
        
        <!-- Logo & Header -->
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-3">
                <div class="w-14 h-14 rounded-3xl bg-[#0B1957] text-[#9ECCFA] flex items-center justify-center text-2xl shadow-xl shadow-[#0B1957]/15">
                    <i class="fa-solid fa-ship"></i>
                </div>
            </a>
            <h2 class="text-3xl font-black text-[#0B1957] tracking-tight mt-4">
                Cargo<span class="text-[#4379F2]">Trace</span>
            </h2>
            <p class="text-xs font-semibold text-[#0B1957]/60 mt-1">Masuk ke sistem visibilitas & pelacakan kargo</p>
        </div>

        <!-- Card Container with New Palette (#F8F3EA base, clean white card, #0B1957 borders) -->
        <div class="bg-white p-8 sm:p-10 rounded-[32px] border-2 border-[#0B1957] shadow-2xl shadow-[#0B1957]/10">
            @if($errors->any())
                <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-sm"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#0B1957] mb-1.5">Alamat Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        placeholder="contoh: admin@cargotrace.test"
                        required
                        class="w-full bg-[#F8F3EA]/70 border border-[#0B1957]/20 rounded-2xl px-4 py-3 text-sm font-medium text-[#0B1957] placeholder-[#0B1957]/40 focus:outline-none focus:border-[#0B1957] focus:ring-2 focus:ring-[#9ECCFA] transition"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#0B1957] mb-1.5">Kata Sandi</label>
                    <input 
                        type="password" 
                        name="password" 
                        placeholder="••••••••"
                        required
                        class="w-full bg-[#F8F3EA]/70 border border-[#0B1957]/20 rounded-2xl px-4 py-3 text-sm font-medium text-[#0B1957] placeholder-[#0B1957]/40 focus:outline-none focus:border-[#0B1957] focus:ring-2 focus:ring-[#9ECCFA] transition"
                    />
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 text-[#0B1957]/70 font-semibold cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded bg-[#F8F3EA] border-[#0B1957]/30 text-[#0B1957] focus:ring-0">
                        <span>Ingat saya</span>
                    </label>
                    <a href="/" class="text-[#0B1957] font-bold hover:underline">Kembali ke Beranda</a>
                </div>

                <button type="submit" class="w-full mt-2 bg-[#0B1957] hover:bg-[#162770] text-white font-bold py-3.5 rounded-full text-sm transition shadow-lg shadow-[#0B1957]/20">
                    Masuk ke Dashboard
                </button>
            </form>

            <!-- 1-Click Quick Demo Login (Styled in New Palette) -->
            <div class="mt-8 pt-6 border-t border-[#0B1957]/10">
                <span class="block text-center text-[10px] font-black uppercase tracking-wider text-[#0B1957]/50 mb-3 flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-bolt text-[#0B1957]"></i> Quick Demo Login (UAS Mode)
                </span>
                <div class="grid grid-cols-3 gap-2 text-xs">
                    <a href="{{ route('demo.login', 'admin') }}" class="text-center py-2.5 px-2 rounded-xl bg-[#0B1957] text-[#D1E8FF] hover:text-white font-bold transition shadow-sm">
                        Admin
                    </a>
                    <a href="{{ route('demo.login', 'operator') }}" class="text-center py-2.5 px-2 rounded-xl bg-[#9ECCFA] text-[#0B1957] hover:bg-[#80baf7] font-bold transition shadow-sm">
                        Operator
                    </a>
                    <a href="{{ route('demo.login', 'customer') }}" class="text-center py-2.5 px-2 rounded-xl bg-[#D1E8FF] text-[#0B1957] hover:bg-[#b8daff] font-bold transition shadow-sm">
                        Customer
                    </a>
                </div>
            </div>

            <div class="mt-6 text-center text-xs font-medium text-[#0B1957]/70">
                Belum punya akun? <a href="{{ route('register') }}" class="text-[#0B1957] font-bold hover:underline">Daftar sekarang</a>
            </div>
        </div>

    </div>

</body>
</html>
