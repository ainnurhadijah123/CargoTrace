<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Trade & Maritime Intelligence - GoTrace</title>
    
    <!-- Tailwind CSS -->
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
    
    <!-- Google Fonts (Cormorant Garamond — Catchy Mager Alternative) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600;1,700&display=swap" rel="stylesheet">
    
    <style>
        body, .font-mono { font-family: 'Cormorant Garamond', Georgia, serif; }
        .tab-btn.active {
            background-color: #0c1a24;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(12, 26, 36, 0.15);
        }
        main .bg-white:not(input):not(select):not(textarea):not(button) {
            background-color: rgba(255, 255, 255, 0.76);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-color: rgba(255, 255, 255, 0.92);
            box-shadow: 0 10px 30px rgba(42, 75, 94, 0.08);
        }
    </style>
</head>
<body class="bg-[#eaf1f6] text-slate-800 min-h-screen flex flex-col relative selection:bg-slate-800 selection:text-white">

    <!-- Ambient Frosted Ice Backdrop -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute -top-32 -left-24 w-96 h-96 bg-sky-200/50 rounded-full filter blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-[28rem] h-[28rem] bg-slate-300/45 rounded-full filter blur-3xl"></div>
    </div>

    <!-- Navbar (Frosted Ice Glassmorphism matching Landing Page) -->
    <nav class="bg-[#eaf1f6]/75 backdrop-blur-md text-slate-800 sticky top-0 z-50 border-b border-white/70 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('track.index') }}" class="text-xl sm:text-2xl font-black text-[#0b1723] tracking-tight flex items-center gap-2.5 group">
                    <span class="p-1.5 rounded-xl bg-[#0c1a24] text-white shadow-md group-hover:scale-105 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </span>
                    <span>GoTrace<span class="text-[#2c566e]">.</span></span>
                </a>
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 text-[11px] font-bold rounded-full bg-white/70 text-[#1e3c4f] border border-white/90 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-[#2a6d85] animate-pulse"></span>
                    Trade Intelligence Portal
                </span>
            </div>

            <div class="flex items-center gap-2 sm:gap-4">
                <a href="{{ route('track.index') }}" class="text-xs font-bold text-[#1e3c4f] hover:text-[#0b1723] px-3 py-2 rounded-xl bg-white/60 hover:bg-white border border-white/80 transition flex items-center gap-1 shadow-xs">
                    <svg class="w-4 h-4 text-[#2c566e]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Pelacakan Kargo</span>
                </a>

                @auth
                    @php
                        $userRole = is_object(Auth::user()->role) ? Auth::user()->role->value : Auth::user()->role;
                        $dashRoute = match($userRole) {
                            'ADMIN' => route('admin.dashboard'),
                            'OPERATOR' => route('operator.dashboard'),
                            default => route('customer.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashRoute }}" class="text-xs font-bold text-white bg-[#0c1a24] hover:bg-slate-800 shadow-md px-4 py-2 rounded-full transition flex items-center gap-1.5">
                        <span>Dashboard ({{ $userRole }})</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-white bg-[#0c1a24] hover:bg-slate-800 shadow-md px-4 py-2 rounded-full transition">
                        Sign In
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Header -->
    <header class="bg-gradient-to-b from-[#0c1a24] to-[#142938] text-white pt-10 pb-16 px-4 sm:px-6 lg:px-8 border-b border-slate-700/60 shadow-inner">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-xs font-bold uppercase tracking-wider mb-3 border border-indigo-400/20">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Global Maritime & Supply Chain Intelligence
                    </div>
                    <h1 class="text-2xl sm:text-4xl font-black tracking-tight text-white">
                        Pusat Informasi & Analisis Perdagangan Global
                    </h1>
                    <p class="text-slate-300 text-sm sm:text-base mt-2 max-w-2xl leading-relaxed">
                        Akses nilai tukar mata uang asing real-time, profil negara dan pelabuhan mitra strategis, serta warta maritim internasional untuk mendukung visibilitas rantai pasok global.
                    </p>
                </div>

                <!-- Live Indicator Stats Widget -->
                <div class="flex flex-wrap sm:flex-nowrap gap-3 bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/15">
                    <div class="px-3 border-r border-white/10 text-center">
                        <div class="text-xs text-slate-300 font-semibold uppercase">Mata Uang</div>
                        <div class="text-lg font-mono font-bold text-emerald-400">10+ FX Rates</div>
                        <div class="text-[10px] text-slate-400">USD Reference</div>
                    </div>
                    <div class="px-3 border-r border-white/10 text-center">
                        <div class="text-xs text-slate-300 font-semibold uppercase">Negara Mitra</div>
                        <div class="text-lg font-mono font-bold text-sky-400">{{ count($countries) }} Hubs</div>
                        <div class="text-[10px] text-slate-400">Hub Pelabuhan</div>
                    </div>
                    <div class="px-3 text-center">
                        <div class="text-xs text-slate-300 font-semibold uppercase">Warta Maritim</div>
                        <div class="text-lg font-mono font-bold text-amber-400">{{ count($news) }} Berita</div>
                        <div class="text-[10px] text-slate-400">Live Global Feed</div>
                    </div>
                </div>
            </div>

            <!-- Tab Switcher Bar -->
            <div class="mt-8 flex flex-wrap gap-2 p-1.5 bg-slate-900/70 backdrop-blur-md rounded-2xl border border-slate-700/60 max-w-fit">
                <button type="button" onclick="switchTab('rates')" id="tab-rates-btn" class="tab-btn active px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Nilai Tukar Mata Uang</span>
                </button>
                <button type="button" onclick="switchTab('countries')" id="tab-countries-btn" class="tab-btn px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-300 hover:text-white transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Informasi Negara & Pelabuhan</span>
                </button>
                <button type="button" onclick="switchTab('news')" id="tab-news-btn" class="tab-btn px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-300 hover:text-white transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span>Berita Maritim Internasional</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-grow w-full relative z-10">

        <!-- ============================================================= -->
        <!-- TAB 1: NILAI TUKAR MATA UANG (RATES & CONVERTER)             -->
        <!-- ============================================================= -->
        <div id="section-rates" class="space-y-6">
            
            <!-- Quick Alert for FX Status -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="p-2.5 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Live Forex Exchange Feed (Base Currency: USD)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Status: <span class="font-bold text-emerald-600">{{ $ratesData['is_live'] ? 'Terkoneksi API Global' : 'Fallback Cadangan' }}</span> &bull; 
                            Pembaruan Terakhir: <span class="font-mono text-slate-700">{{ $ratesData['last_updated'] }}</span>
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-mono font-bold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> 1 USD = Rp {{ number_format($ratesData['rates']['IDR'] ?? 15950, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Currency Converter + Rates Table Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                
                <!-- Interactive Converter (Left 5 Cols) -->
                <div class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-5">
                            <div class="flex items-center gap-2">
                                <span class="p-2 rounded-lg bg-indigo-50 text-indigo-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                </span>
                                <h3 class="font-bold text-slate-900 text-sm sm:text-base">Kalkulator Konversi Valuta Asing</h3>
                            </div>
                            <span class="text-[11px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">Instan</span>
                        </div>

                        <!-- Amount Input -->
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Jumlah Nominal</label>
                            <input type="number" id="calc-amount" value="1000" min="0" step="any" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-800 font-mono font-bold text-lg bg-slate-50/50">
                        </div>

                        <!-- From / To Selector -->
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Dari Mata Uang</label>
                                <select id="calc-from" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-mono font-bold text-sm bg-white focus:ring-2 focus:ring-indigo-500">
                                    <option value="USD" selected>USD (US Dollar)</option>
                                    <option value="IDR">IDR (Rupiah)</option>
                                    <option value="EUR">EUR (Euro)</option>
                                    <option value="SGD">SGD (SG Dollar)</option>
                                    <option value="CNY">CNY (Chinese Yuan)</option>
                                    <option value="GBP">GBP (British Pound)</option>
                                    <option value="JPY">JPY (Japanese Yen)</option>
                                    <option value="AUD">AUD (Aussie Dollar)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Ke Mata Uang</label>
                                <select id="calc-to" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-mono font-bold text-sm bg-white focus:ring-2 focus:ring-indigo-500">
                                    <option value="IDR" selected>IDR (Rupiah)</option>
                                    <option value="USD">USD (US Dollar)</option>
                                    <option value="EUR">EUR (Euro)</option>
                                    <option value="SGD">SGD (SG Dollar)</option>
                                    <option value="CNY">CNY (Chinese Yuan)</option>
                                    <option value="GBP">GBP (British Pound)</option>
                                    <option value="JPY">JPY (Japanese Yen)</option>
                                    <option value="AUD">AUD (Aussie Dollar)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Result Display Box -->
                        <div class="p-4 rounded-xl bg-slate-900 text-white mt-6 border border-slate-800">
                            <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Hasil Konversi Kurs Acuan</div>
                            <div class="mt-2 text-2xl font-mono font-black text-emerald-400 break-words" id="calc-result">
                                Rp 15.950.000
                            </div>
                            <div class="mt-1 text-[11px] text-slate-400 font-mono" id="calc-rate-info">
                                Kurs: 1 USD = 15.950,00 IDR
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 text-[11px] text-slate-500 leading-relaxed">
                        &ast; Nilai kurs dihitung berdasarkan acuan open exchange rates internasional. Estimasi digunakan untuk perencanaan biaya logistik kargo ekspor/impor.
                    </div>
                </div>

                <!-- Currency Rate Cards Grid (Right 7 Cols) -->
                <div class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base">Daftar Kurs Valuta Utama Rantai Pasok (1 USD)</h3>
                            <p class="text-xs text-slate-500">Nilai tukar mata uang negara-negara poros maritim internasional terhadap Dollar AS</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        @php
                            $currencyNames = [
                                'IDR' => ['name' => 'Indonesian Rupiah', 'code' => 'ID', 'format' => 2],
                                'EUR' => ['name' => 'Eurozone Euro', 'code' => 'EU', 'format' => 4],
                                'SGD' => ['name' => 'Singapore Dollar', 'code' => 'SG', 'format' => 4],
                                'CNY' => ['name' => 'Chinese Yuan Renminbi', 'code' => 'CN', 'format' => 4],
                                'GBP' => ['name' => 'British Pound Sterling', 'code' => 'GB', 'format' => 4],
                                'JPY' => ['name' => 'Japanese Yen', 'code' => 'JP', 'format' => 2],
                                'AUD' => ['name' => 'Australian Dollar', 'code' => 'AU', 'format' => 4],
                                'AED' => ['name' => 'UAE Dirham', 'code' => 'AE', 'format' => 4],
                                'MYR' => ['name' => 'Malaysian Ringgit', 'code' => 'MY', 'format' => 4],
                                'EGP' => ['name' => 'Egyptian Pound', 'code' => 'EG', 'format' => 4],
                            ];
                        @endphp

                        @foreach($ratesData['rates'] as $cur => $val)
                            @php
                                $meta = $currencyNames[$cur] ?? ['name' => $cur, 'code' => substr($cur, 0, 2), 'format' => 4];
                            @endphp
                            <div class="p-3.5 rounded-xl border border-slate-200/90 hover:border-indigo-300 hover:shadow-sm transition bg-slate-50/50 flex items-center justify-between">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-700 font-mono text-xs font-black flex items-center justify-center flex-shrink-0">{{ $meta['code'] }}</span>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                                            <span>{{ $cur }}</span>
                                            <span class="text-[10px] font-normal text-slate-500 truncate">({{ $meta['name'] }})</span>
                                        </div>
                                        <div class="text-[11px] text-slate-500 font-mono">1 USD =</div>
                                    </div>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <div class="text-sm font-mono font-black text-slate-900">
                                        {{ number_format($val, $meta['format'], ',', '.') }}
                                    </div>
                                    <span class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">Active</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

        <!-- ============================================================= -->
        <!-- TAB 2: INFORMASI TIAP NEGARA & PELABUHAN                      -->
        <!-- ============================================================= -->
        <div id="section-countries" class="hidden space-y-6">
            
            <!-- Filter & Search Card -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Profil Negara & Pelabuhan Mitra Maritim</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Informasi demografi, mata uang, pelabuhan utama, dan koridor perdagangan lintas benua.</p>
                </div>
                <div class="w-full sm:w-72">
                    <div class="relative">
                        <input type="text" id="country-search-input" placeholder="Cari negara, pelabuhan, atau mata uang..." class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-slate-50/50">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Country Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="countries-grid">
                @foreach($countries as $c)
                    <div class="country-card bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition p-5 flex flex-col justify-between"
                         data-search="{{ strtolower($c['name'] . ' ' . $c['capital'] . ' ' . $c['region'] . ' ' . $c['currency'] . ' ' . implode(' ', $c['major_ports'])) }}">
                        
                        <div>
                            <!-- Header: Country Code Badge & Names -->
                            <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3 mb-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 text-slate-800 font-mono text-xs font-black flex items-center justify-center flex-shrink-0">{{ $c['code'] }}</span>
                                    <div>
                                        <h3 class="font-bold text-slate-900 text-sm sm:text-base leading-snug">{{ $c['name'] }}</h3>
                                        <span class="text-xs text-slate-500 italic">{{ $c['native_name'] }}</span>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 uppercase tracking-wide">
                                    {{ $c['trade_status'] ?? 'Active' }}
                                </span>
                            </div>

                            <!-- Meta Details -->
                            <div class="grid grid-cols-2 gap-2 text-xs mb-4">
                                <div class="p-2 rounded-lg bg-slate-50">
                                    <div class="text-[10px] font-semibold text-slate-400 uppercase">Ibu Kota</div>
                                    <div class="font-bold text-slate-800 truncate">{{ $c['capital'] }}</div>
                                </div>
                                <div class="p-2 rounded-lg bg-slate-50">
                                    <div class="text-[10px] font-semibold text-slate-400 uppercase">Kawasan</div>
                                    <div class="font-bold text-slate-800 truncate">{{ $c['region'] }}</div>
                                </div>
                                <div class="p-2 rounded-lg bg-slate-50">
                                    <div class="text-[10px] font-semibold text-slate-400 uppercase">Mata Uang</div>
                                    <div class="font-mono font-bold text-slate-800 truncate">{{ $c['currency'] }}</div>
                                </div>
                                <div class="p-2 rounded-lg bg-slate-50">
                                    <div class="text-[10px] font-semibold text-slate-400 uppercase">Populasi</div>
                                    <div class="font-mono font-bold text-slate-800 truncate">{{ $c['population'] }}</div>
                                </div>
                            </div>

                            <!-- Major Seaports -->
                            <div class="mb-3">
                                <div class="text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    <span>Pelabuhan Internasional Utama</span>
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($c['major_ports'] as $port)
                                        <span class="text-[11px] font-medium px-2 py-0.5 rounded-md bg-sky-50 text-sky-800 border border-sky-100">
                                            {{ $port }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Trade Corridor Badge -->
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                            <span class="text-slate-500">Koridor Perdagangan:</span>
                            <span class="font-bold text-slate-800 text-right">{{ $c['corridor'] ?? '-' }}</span>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>

        <!-- ============================================================= -->
        <!-- TAB 3: BERITA MARITIM & LOGISTIK INTERNASIONAL               -->
        <!-- ============================================================= -->
        <div id="section-news" class="hidden space-y-6">
            
            <!-- Feed Header -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Warta Logistik Maritim & Rantai Pasok Internasional</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Berita terkini mengenai rute kapal kontainer, cuaca ekstrem, regulasi pelabuhan, dan efisiensi logistik global.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-mono font-bold text-slate-600">Feed Aktif & Terverifikasi</span>
                </div>
            </div>

            <!-- News Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($news as $item)
                    <article class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col justify-between">
                        <div class="p-5">
                            <!-- Category and Meta -->
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider bg-slate-100 text-slate-700">
                                    {{ $item['category'] }}
                                </span>
                                <span class="text-[11px] font-mono text-slate-400">
                                    {{ $item['read_time'] }}
                                </span>
                            </div>

                            <!-- News Title -->
                            <h3 class="font-bold text-slate-900 text-base leading-snug hover:text-indigo-600 transition mb-2">
                                {{ $item['title'] }}
                            </h3>

                            <!-- Summary -->
                            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                {{ $item['summary'] }}
                            </p>
                        </div>

                        <!-- Footer / Source -->
                        <div class="p-4 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-1.5 text-slate-500 font-semibold">
                                <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                <span>{{ $item['source'] }}</span>
                            </div>
                            <span class="text-[11px] font-mono text-slate-400">
                                {{ $item['published_at'] }}
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-12 py-8 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-2">
            <div class="flex justify-center gap-4 text-[11px] pt-2 text-indigo-600 font-medium">
                <a href="{{ route('track.index') }}" class="hover:underline">Portal Pelacakan Kargo</a> &bull;
                <a href="{{ route('intelligence.index') }}" class="hover:underline">Global Intelligence</a> &bull;
                <a href="{{ route('login') }}" class="hover:underline">Sistem Manajemen Internal</a>
            </div>
        </div>
    </footer>

    <!-- Interactive Script for Tabs, Currency Converter, and Country Search -->
    <script>
        // Exchange rates dataset from backend
        const exchangeRates = @json($ratesData['rates']);
        // Ensure USD base 1.0 is present
        exchangeRates['USD'] = 1.0;

        // Tab Switching Logic
        function switchTab(tabName) {
            const tabs = ['rates', 'countries', 'news'];
            tabs.forEach(t => {
                const sec = document.getElementById('section-' + t);
                const btn = document.getElementById('tab-' + t + '-btn');
                if (t === tabName) {
                    sec.classList.remove('hidden');
                    btn.classList.add('active');
                    btn.classList.remove('text-slate-300');
                } else {
                    sec.classList.add('hidden');
                    btn.classList.remove('active');
                    btn.classList.add('text-slate-300');
                }
            });
        }

        // Live Currency Converter Logic
        function calculateConversion() {
            const amountInput = document.getElementById('calc-amount');
            const fromSelect = document.getElementById('calc-from');
            const toSelect = document.getElementById('calc-to');
            const resultDisplay = document.getElementById('calc-result');
            const rateInfo = document.getElementById('calc-rate-info');

            const amount = parseFloat(amountInput.value) || 0;
            const fromCur = fromSelect.value;
            const toCur = toSelect.value;

            const rateFromInUSD = exchangeRates[fromCur] || 1.0;
            const rateToInUSD = exchangeRates[toCur] || 1.0;

            // Convert amount to USD first, then to target currency
            const amountInUSD = amount / rateFromInUSD;
            const converted = amountInUSD * rateToInUSD;

            // Effective 1 From = X To
            const unitRate = (1 / rateFromInUSD) * rateToInUSD;

            const formatDecimals = (toCur === 'IDR' || toCur === 'JPY') ? 0 : 2;
            const formattedResult = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: toCur,
                maximumFractionDigits: formatDecimals
            }).format(converted);

            resultDisplay.textContent = formattedResult;
            rateInfo.textContent = `Kurs Acuan: 1 ${fromCur} = ${new Intl.NumberFormat('id-ID', { maximumFractionDigits: 4 }).format(unitRate)} ${toCur}`;
        }

        // Search Filter for Country Cards
        document.getElementById('country-search-input')?.addEventListener('input', function(e) {
            const q = e.target.value.toLowerCase().trim();
            const cards = document.querySelectorAll('.country-card');
            cards.forEach(card => {
                const searchData = card.getAttribute('data-search') || '';
                if (!q || searchData.includes(q)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Initialize Converter Listeners
        document.getElementById('calc-amount')?.addEventListener('input', calculateConversion);
        document.getElementById('calc-from')?.addEventListener('change', calculateConversion);
        document.getElementById('calc-to')?.addEventListener('change', calculateConversion);

        // Run initial calculation
        calculateConversion();
    </script>

</body>
</html>
