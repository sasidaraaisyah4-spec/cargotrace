<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — CargoTrace</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap');
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F3EA;
            color: #0B1957;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 selection:bg-[#0B1957] selection:text-white relative overflow-hidden">

    <div class="absolute -top-16 -left-16 w-64 h-64 bg-[#D1E8FF] rounded-full blur-2xl pointer-events-none opacity-60"></div>
    <div class="absolute -bottom-16 -right-16 w-72 h-72 bg-[#9ECCFA] rounded-full blur-2xl pointer-events-none opacity-60"></div>

    <div class="max-w-md w-full relative z-10">
        
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-3">
                <div class="w-14 h-14 rounded-3xl bg-[#0B1957] text-[#9ECCFA] flex items-center justify-center text-2xl shadow-xl shadow-[#0B1957]/15">
                    <i class="fa-solid fa-ship"></i>
                </div>
            </a>
            <h2 class="text-3xl font-black text-[#0B1957] tracking-tight mt-4">
                Cargo<span class="text-[#4379F2]">Trace</span>
            </h2>
            <p class="text-xs font-semibold text-[#0B1957]/60 mt-1">Buat akun pelanggan untuk memantau seluruh kargo Anda</p>
        </div>

        <div class="bg-white p-8 sm:p-10 rounded-[32px] border-2 border-[#0B1957] shadow-2xl shadow-[#0B1957]/10">
            @if($errors->any())
                <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-sm"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#0B1957] mb-1">Nama Lengkap</label>
                    <input 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required
                        class="w-full bg-[#F8F3EA]/70 border border-[#0B1957]/20 rounded-2xl px-4 py-2.5 text-sm font-medium text-[#0B1957] focus:outline-none focus:border-[#0B1957] focus:ring-2 focus:ring-[#9ECCFA] transition"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#0B1957] mb-1">Alamat Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required
                        class="w-full bg-[#F8F3EA]/70 border border-[#0B1957]/20 rounded-2xl px-4 py-2.5 text-sm font-medium text-[#0B1957] focus:outline-none focus:border-[#0B1957] focus:ring-2 focus:ring-[#9ECCFA] transition"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#0B1957] mb-1">Nomor Telepon / WhatsApp</label>
                    <input 
                        type="text" 
                        name="phone" 
                        value="{{ old('phone') }}" 
                        placeholder="+62..."
                        class="w-full bg-[#F8F3EA]/70 border border-[#0B1957]/20 rounded-2xl px-4 py-2.5 text-sm font-medium text-[#0B1957] focus:outline-none focus:border-[#0B1957] focus:ring-2 focus:ring-[#9ECCFA] transition"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#0B1957] mb-1">Kata Sandi (min. 8 karakter)</label>
                    <input 
                        type="password" 
                        name="password" 
                        required
                        class="w-full bg-[#F8F3EA]/70 border border-[#0B1957]/20 rounded-2xl px-4 py-2.5 text-sm font-medium text-[#0B1957] focus:outline-none focus:border-[#0B1957] focus:ring-2 focus:ring-[#9ECCFA] transition"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#0B1957] mb-1">Konfirmasi Kata Sandi</label>
                    <input 
                        type="password" 
                        name="password_confirmation" 
                        required
                        class="w-full bg-[#F8F3EA]/70 border border-[#0B1957]/20 rounded-2xl px-4 py-2.5 text-sm font-medium text-[#0B1957] focus:outline-none focus:border-[#0B1957] focus:ring-2 focus:ring-[#9ECCFA] transition"
                    />
                </div>

                <button type="submit" class="w-full mt-2 bg-[#0B1957] hover:bg-[#162770] text-white font-bold py-3.5 rounded-full text-sm transition shadow-lg shadow-[#0B1957]/20">
                    Daftar Sebagai Customer
                </button>
            </form>

            <div class="mt-6 text-center text-xs font-medium text-[#0B1957]/70">
                Sudah memiliki akun? <a href="{{ route('login') }}" class="text-[#0B1957] font-bold hover:underline">Masuk di sini</a>
            </div>
        </div>

    </div>

</body>
</html>
