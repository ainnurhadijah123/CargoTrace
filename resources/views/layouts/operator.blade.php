<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Operator Portal - GoTrace')</title>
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

        /* Operator Role Frosted Ocean Teal Glassmorphism Cards */
        #operator-page-content .bg-white:not(input):not(select):not(textarea):not(button) {
            background-color: rgba(255, 255, 255, 0.74);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-color: rgba(255, 255, 255, 0.92);
            box-shadow: 0 10px 30px rgba(13, 148, 136, 0.08);
        }

        /* Custom Scrollbar for Ocean Teal Sidebar */
        .operator-scroll::-webkit-scrollbar { width: 5px; }
        .operator-scroll::-webkit-scrollbar-track { background: transparent; }
        .operator-scroll::-webkit-scrollbar-thumb { background: rgba(94, 234, 212, 0.25); border-radius: 9999px; }
        .operator-scroll::-webkit-scrollbar-thumb:hover { background: rgba(94, 234, 212, 0.45); }
    </style>
    @stack('styles')
</head>
<body class="bg-gradient-to-br from-[#dffaf5] via-[#ecfeff] to-[#e0f2fe] text-slate-800 flex min-h-screen overflow-x-hidden relative selection:bg-teal-700 selection:text-white">
    <!-- Ambient Ocean Teal Glass Orbs -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute -top-32 -left-24 w-96 h-96 bg-teal-300/45 rounded-full filter blur-3xl"></div>
        <div class="absolute top-1/3 right-10 w-[26rem] h-[26rem] bg-cyan-300/40 rounded-full filter blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/3 w-80 h-80 bg-emerald-200/35 rounded-full filter blur-3xl"></div>
    </div>

    <!-- Mobile Overlay Backdrop -->
    <div id="mobile-backdrop" onclick="closeMobileSidebar()" class="fixed inset-0 bg-[#072628]/60 backdrop-blur-sm z-30 hidden md:hidden transition-opacity duration-300"></div>

    <!-- Ocean Teal Frosted Glass Sidebar Navigation -->
    <aside id="operator-sidebar" class="fixed md:static inset-y-0 left-0 z-40 w-64 bg-[#0c3b3e]/90 backdrop-blur-2xl text-teal-100 flex-shrink-0 flex flex-col border-r border-teal-200/20 shadow-2xl transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out">
        <!-- Brand Header -->
        <div class="p-6 border-b border-teal-200/15 flex items-center justify-between gap-2">
            <a href="{{ route('operator.dashboard') }}" class="flex flex-col items-start group min-w-0">
                <img src="{{ asset('images/gotrace-logo.png') }}" alt="GoTrace" class="h-10 w-auto object-contain brightness-0 invert group-hover:scale-105 transition">
                <span class="text-[10px] text-teal-200/80 font-medium tracking-wider uppercase block mt-1.5 truncate">Logistics Operator</span>
            </a>

            <!-- Close Button on Mobile -->
            <button id="mobile-close-btn" onclick="closeMobileSidebar()" class="md:hidden p-1.5 rounded-lg text-teal-200 hover:text-white hover:bg-white/10 transition flex-shrink-0" title="Tutup Menu" aria-label="Tutup Menu">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Menu Items -->
        <nav class="flex-1 p-4 space-y-1.5 text-sm font-semibold overflow-y-auto operator-scroll">
            <div class="px-3 py-1.5 text-[10px] font-black uppercase tracking-widest text-teal-300/75">Menu Operasional</div>

            <a href="{{ route('operator.dashboard') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('operator.dashboard*') ? 'bg-teal-500 text-white shadow-md shadow-teal-950/30' : 'text-teal-100 hover:bg-white/10 hover:text-white' }}">
                <span class="truncate">Dashboard Dispatch</span>
            </a>

            <a href="{{ route('operator.shipments.create') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('operator.shipments.create') ? 'bg-teal-500 text-white shadow-md shadow-teal-950/30' : 'text-teal-100 hover:bg-white/10 hover:text-white' }}">
                <span class="truncate">Buat Pengiriman Baru</span>
            </a>

            <div class="pt-4 pb-1 px-3 text-[10px] font-black uppercase tracking-widest text-teal-300/75">Portal Publik</div>

            <a href="{{ route('track.index') }}" target="_blank"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-teal-100 hover:bg-white/10 hover:text-white transition">
                <span class="truncate">Portal Pelacakan</span>
                <span class="ml-auto text-teal-300">&nearr;</span>
            </a>

            <a href="{{ route('intelligence.index') }}" target="_blank"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-teal-100 hover:bg-white/10 hover:text-white transition">
                <span class="truncate">Global Intelligence</span>
                <span class="ml-auto text-teal-300">&nearr;</span>
            </a>
        </nav>

        <!-- Bottom Action -->
        <div class="p-4 border-t border-teal-200/15 bg-black/15">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-white/10 hover:bg-rose-600/90 text-teal-100 hover:text-white font-bold text-xs transition border border-white/10 shadow-sm">
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace Container -->
    <div class="flex-1 flex flex-col min-w-0 overflow-x-hidden relative z-10">
        <!-- Frosted Glass Topbar -->
        <header class="bg-white/75 backdrop-blur-xl border-b border-white/80 h-16 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-20 shadow-sm gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <!-- Toggle Sidebar Button (Hamburger Menu) -->
                <button id="sidebarToggleBtn" onclick="toggleSidebar()" class="p-2 rounded-xl border border-teal-200/80 bg-white/80 hover:bg-teal-50 text-slate-700 hover:text-teal-700 transition shadow-sm flex items-center justify-center flex-shrink-0" title="Buka / Tutup Menu" aria-label="Buka / Tutup Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <h2 class="text-sm sm:text-lg font-bold text-slate-800 tracking-tight truncate">@yield('header_title', 'Operasional Dispatch GoTrace')</h2>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                <span class="hidden sm:inline-block px-2.5 py-1 rounded-full text-[11px] font-bold bg-teal-50 text-teal-700 border border-teal-200/80 uppercase tracking-wider">
                    OPERATOR
                </span>
                <div class="flex items-center gap-2 text-sm">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-teal-500 to-cyan-600 text-white border border-teal-200 flex items-center justify-center font-bold text-xs shadow-sm">
                        {{ strtoupper(substr(auth()->user()->name ?? 'O', 0, 1)) }}
                    </div>
                    <span class="font-semibold text-slate-700 hidden md:inline max-w-[140px] truncate">{{ auth()->user()->name ?? 'Operator' }}</span>
                </div>
            </div>
        </header>

        <!-- Dynamic Content Area -->
        <main id="operator-page-content" class="flex-1 p-4 sm:p-6 md:p-8 max-w-7xl w-full mx-auto min-w-0">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white/70 backdrop-blur-xl border-t border-white/80 p-4 text-center text-xs text-slate-500 mt-auto">
            &copy; {{ date('Y') }} GoTrace &bull; Enterprise Global Shipment Visibility Platform
        </footer>
    </div>

    <!-- Responsive Sidebar Toggle Script -->
    <script>
        (function() {
            const sidebar = document.getElementById('operator-sidebar');
            const backdrop = document.getElementById('mobile-backdrop');
            const storageKey = 'gotrace_operator_sidebar_mini';

            if (window.innerWidth >= 768 && localStorage.getItem(storageKey) === 'true') {
                sidebar.classList.add('md:hidden');
            }

            window.toggleSidebar = function() {
                if (window.innerWidth < 768) {
                    const isHidden = sidebar.classList.contains('-translate-x-full');
                    if (isHidden) {
                        openMobileSidebar();
                    } else {
                        closeMobileSidebar();
                    }
                } else {
                    const isHidden = sidebar.classList.toggle('md:hidden');
                    localStorage.setItem(storageKey, isHidden ? 'true' : 'false');
                    setTimeout(() => window.dispatchEvent(new Event('resize')), 50);
                }
            };

            window.openMobileSidebar = function() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            };

            window.closeMobileSidebar = function() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            };
        })();
    </script>
    @stack('scripts')
</body>
</html>
