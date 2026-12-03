<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - GoTrace Global Visibility</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                        serif: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                        mono: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600;1,700&display=swap" rel="stylesheet">
    <style>
        body, .font-mono { font-family: 'Cormorant Garamond', Georgia, serif; }
    </style>
</head>
<body class="bg-[#e8edf1] text-slate-800 min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden selection:bg-slate-800 selection:text-white">

    <!-- Authentic Frosted Ice & Slate Swirl Background (from Design Mockup) -->
    <div class="absolute inset-0 pointer-events-none select-none z-0 overflow-hidden">
        <img src="{{ asset('images/landing_hero_bg.jpg') }}" alt="GoTrace Hero Background" class="w-full h-full object-cover object-center" />
    </div>

    <!-- Soft Ambient Frosted Veil -->
    <div class="absolute inset-0 bg-[#e8edf1]/40 backdrop-blur-[3px] pointer-events-none z-0"></div>

    <div class="relative z-10 w-full max-w-md my-8">
        
        <!-- Back to Tracking Portal Button -->
        <div class="mb-4">
            <a href="{{ route('track.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-[#0b1723] bg-white/70 hover:bg-white px-4 py-2 rounded-full border border-white/90 shadow-sm backdrop-blur transition duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Portal Pelacakan</span>
            </a>
        </div>

        <!-- Glassmorphism Registration Card -->
        <div class="bg-white/80 backdrop-blur-2xl border border-white/90 rounded-3xl shadow-[0_20px_50px_rgba(42,75,94,0.12)] p-8 sm:p-9 text-slate-800">
            
            <!-- Brand & Header -->
            <div class="text-center mb-7">
                <div class="flex justify-center mb-3">
                    <img src="{{ asset('images/gotrace-logo.png') }}" alt="GoTrace" class="h-14 sm:h-16 w-auto object-contain">
                </div>
                <p class="text-xs font-medium text-slate-500">Registrasi Akun Pelanggan Baru</p>
                <div class="mt-3 inline-flex items-center px-3 py-1 rounded-full bg-white/70 border border-white/90 text-[10px] font-mono font-bold text-[#1e3c4f] shadow-sm">
                    <span>NEW CUSTOMER REGISTRATION</span>
                </div>
            </div>

            <!-- Warning Notification -->
            @if(session('warning'))
                <div class="mb-5 p-3.5 rounded-2xl bg-amber-50/90 border border-amber-200 text-amber-900 text-xs font-medium shadow-sm">
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            <!-- Error Notification -->
            @if($errors->any())
                <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium space-y-1 shadow-sm">
                    <div class="font-bold">
                        <span>Terjadi kesalahan input:</span>
                    </div>
                    <ul class="list-disc list-inside pl-1 text-[11px] text-rose-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Registration Form -->
            <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5 font-mono">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="contoh: Suhaila Azmi"
                        class="w-full px-4 py-3 bg-[#f0f5f9] hover:bg-[#e8f0f6] focus:bg-white border border-slate-200 focus:border-[#2c566e] focus:ring-4 focus:ring-[#2c566e]/10 rounded-2xl text-slate-800 text-sm font-medium transition placeholder:text-slate-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5 font-mono">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@domain.com"
                        class="w-full px-4 py-3 bg-[#f0f5f9] hover:bg-[#e8f0f6] focus:bg-white border border-slate-200 focus:border-[#2c566e] focus:ring-4 focus:ring-[#2c566e]/10 rounded-2xl text-slate-800 text-sm font-medium transition placeholder:text-slate-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5 font-mono">Kata Sandi (Min. 8 karakter)</label>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full px-4 py-3 bg-[#f0f5f9] hover:bg-[#e8f0f6] focus:bg-white border border-slate-200 focus:border-[#2c566e] focus:ring-4 focus:ring-[#2c566e]/10 rounded-2xl text-slate-800 text-sm font-medium transition placeholder:text-slate-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5 font-mono">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••"
                        class="w-full px-4 py-3 bg-[#f0f5f9] hover:bg-[#e8f0f6] focus:bg-white border border-slate-200 focus:border-[#2c566e] focus:ring-4 focus:ring-[#2c566e]/10 rounded-2xl text-slate-800 text-sm font-medium transition placeholder:text-slate-400 focus:outline-none">
                </div>

                <div class="pt-2">
                    <button type="submit" 
                        class="w-full py-3.5 bg-[#0c1a24] hover:bg-[#1a3142] active:scale-[0.99] font-bold rounded-2xl text-white transition duration-200 shadow-lg shadow-slate-900/15 flex items-center justify-center gap-2 text-sm">
                        <span>Buat Akun Pelanggan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </form>
            
            <p class="mt-6 text-center text-xs text-slate-500 font-medium">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="font-bold text-[#1e3c4f] hover:text-[#0b1723] hover:underline transition-colors">Masuk di sini</a>
            </p>

        </div>
    </div>

    <script>
        function refreshCsrfToken() {
            fetch('{{ route('csrf.token') }}', { cache: 'no-store', credentials: 'same-origin' })
                .then(res => res.ok ? res.json() : null)
                .then(data => {
                    if (data && data.token) {
                        const input = document.querySelector('input[name="_token"]');
                        if (input) input.value = data.token;
                    }
                })
                .catch(() => {});
        }

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) refreshCsrfToken();
        });

        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'visible') refreshCsrfToken();
        });
    </script>
</body>
</html>
