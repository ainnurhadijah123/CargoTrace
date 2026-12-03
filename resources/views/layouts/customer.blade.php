<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Customer Portal - GoTrace')</title>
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

        /* Customer Role Frosted Sapphire Glassmorphism Cards */
        #customer-page-content .bg-white:not(input):not(select):not(textarea):not(button) {
            background-color: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-color: rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 30px rgba(2, 132, 199, 0.08);
        }

        /* Custom Scrollbar for Sapphire Sidebar */
        .customer-scroll::-webkit-scrollbar { width: 5px; }
        .customer-scroll::-webkit-scrollbar-track { background: transparent; }
        .customer-scroll::-webkit-scrollbar-thumb { background: rgba(125, 211, 252, 0.25); border-radius: 9999px; }
        .customer-scroll::-webkit-scrollbar-thumb:hover { background: rgba(125, 211, 252, 0.45); }
    </style>
    @stack('styles')
</head>
<body class="bg-gradient-to-br from-[#e0f2fe] via-[#eff6ff] to-[#dbeafe] text-slate-800 flex min-h-screen relative selection:bg-sky-600 selection:text-white">
    <!-- Ambient Sapphire Blue Glass Orbs -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute -top-32 -left-24 w-96 h-96 bg-sky-300/45 rounded-full filter blur-3xl"></div>
        <div class="absolute top-1/3 right-10 w-[26rem] h-[26rem] bg-blue-300/40 rounded-full filter blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/3 w-80 h-80 bg-cyan-200/40 rounded-full filter blur-3xl"></div>
    </div>

    <!-- Mobile Overlay Backdrop -->
    <div id="mobile-backdrop" onclick="closeMobileSidebar()" class="fixed inset-0 bg-[#081b38]/60 backdrop-blur-sm z-30 hidden md:hidden transition-opacity duration-300"></div>

    <!-- Sapphire Frosted Glass Sidebar Navigation -->
    <aside id="customer-sidebar" class="fixed md:static inset-y-0 left-0 z-40 w-64 bg-[#0c2d57]/90 backdrop-blur-2xl text-sky-100 flex-shrink-0 flex flex-col border-r border-sky-200/20 shadow-2xl transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out">
        <!-- Brand Header -->
        <div class="p-6 border-b border-sky-200/15 flex items-center justify-between gap-2">
            <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-2.5 group min-w-0">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 text-white flex items-center justify-center font-mono font-black text-sm shadow-lg shadow-sky-950/30 flex-shrink-0 group-hover:scale-105 transition">GT</span>
                <div class="min-w-0">
                    <span class="font-black text-lg tracking-wide text-white block leading-none truncate">GoTrace<span class="text-sky-300">.</span></span>
                    <span class="text-[10px] text-sky-200/80 font-medium tracking-wider uppercase block mt-1 truncate">Customer Portal</span>
                </div>
            </a>

            <!-- Close Button on Mobile -->
            <button id="mobile-close-btn" onclick="closeMobileSidebar()" class="md:hidden p-1.5 rounded-lg text-sky-200 hover:text-white hover:bg-white/10 transition flex-shrink-0" title="Tutup Menu" aria-label="Tutup Menu">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Menu Items -->
        <nav class="flex-1 p-4 space-y-1.5 text-sm font-semibold overflow-y-auto customer-scroll">
            <div class="px-3 py-1.5 text-[10px] font-black uppercase tracking-widest text-sky-300/75">Menu Pelanggan</div>

            <a href="{{ route('customer.dashboard') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('customer.dashboard*') || request()->routeIs('customer.shipments*') ? 'bg-sky-500 text-white shadow-md shadow-sky-950/30' : 'text-sky-100 hover:bg-white/10 hover:text-white' }}">
                <span class="truncate">Dashboard Kiriman</span>
            </a>

            <div class="pt-4 pb-1 px-3 text-[10px] font-black uppercase tracking-widest text-sky-300/75">Portal Publik</div>

            <a href="{{ route('intelligence.index') }}" target="_blank"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sky-100 hover:bg-white/10 hover:text-white transition">
                <span class="truncate">Global Intelligence</span>
                <span class="ml-auto text-sky-300">&nearr;</span>
            </a>

            <a href="{{ route('track.index') }}" target="_blank"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sky-100 hover:bg-white/10 hover:text-white transition">
                <span class="truncate">Portal Pelacakan</span>
                <span class="ml-auto text-sky-300">&nearr;</span>
            </a>
        </nav>

        <!-- Bottom Action -->
        <div class="p-4 border-t border-sky-200/15 bg-black/15">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-white/10 hover:bg-rose-600/90 text-sky-100 hover:text-white font-bold text-xs transition border border-white/10 shadow-sm">
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace Container -->
    <div class="flex-1 flex flex-col min-w-0 overflow-x-hidden relative z-10">
        <!-- Frosted Glass Topbar -->
        <header class="bg-white/75 backdrop-blur-xl border-b border-white/80 h-16 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-20 shadow-sm">
            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                <!-- Toggle Sidebar Button (Hamburger Menu) -->
                <button id="sidebarToggleBtn" onclick="toggleSidebar()" class="p-2 rounded-xl border border-sky-200/80 bg-white/80 hover:bg-sky-50 text-slate-700 hover:text-sky-700 transition shadow-sm flex items-center justify-center flex-shrink-0" title="Buka / Tutup Menu" aria-label="Buka / Tutup Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <h2 class="text-sm md:text-lg font-bold text-slate-800 tracking-tight truncate">@yield('header_title', 'Portal Pelanggan GoTrace')</h2>
            </div>

            <div class="flex items-center gap-2.5 sm:gap-4 flex-shrink-0">
                <span class="hidden sm:inline-block px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200/80 uppercase tracking-wider">
                    CUSTOMER
                </span>
                <div class="flex items-center gap-2 text-sm">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-sky-500 to-blue-600 text-white border border-sky-200 flex items-center justify-center font-bold text-xs shadow-sm">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <span class="font-semibold text-slate-700 hidden md:inline">{{ auth()->user()->name ?? 'Pelanggan' }}</span>
                </div>
            </div>
        </header>

        <!-- Dynamic Content Area -->
        <main id="customer-page-content" class="flex-1 p-4 sm:p-6 md:p-8 max-w-6xl w-full mx-auto">
            @if(session('error'))
                <div class="mb-6 p-4 bg-rose-50/90 backdrop-blur border border-rose-200 text-rose-800 text-xs font-bold rounded-xl shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white/70 backdrop-blur-xl border-t border-white/80 p-4 text-center text-xs text-slate-500 mt-auto">
            &copy; {{ date('Y') }} GoTrace &bull; Global Shipment Visibility & Tracking Platform
        </footer>
    </div>

    <!-- Responsive Sidebar Toggle Script -->
    <script>
        (function() {
            const sidebar = document.getElementById('customer-sidebar');
            const backdrop = document.getElementById('mobile-backdrop');
            const storageKey = 'gotrace_customer_sidebar_mini';

            // Apply saved desktop hidden state on initial load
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
