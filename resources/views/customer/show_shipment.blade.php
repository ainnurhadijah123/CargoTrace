<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail & Timeline Resi {{ $shipment->shipment_number }} - GoTrace</title>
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
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600;1,700&display=swap" rel="stylesheet">
    <style>
        body, .font-mono { font-family: 'Cormorant Garamond', Georgia, serif; }
        #map { height: 380px; z-index: 1; border-radius: 0.75rem; }
        main .bg-white:not(input):not(select):not(textarea):not(button),
        footer.bg-white {
            background-color: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-color: rgba(255, 255, 255, 0.92);
            box-shadow: 0 10px 30px rgba(2, 132, 199, 0.08);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-[#e0f2fe] via-[#eff6ff] to-[#dbeafe] text-slate-800 flex flex-col min-h-screen relative selection:bg-sky-600 selection:text-white">
    <!-- Ambient Sapphire Blue Glass Orbs -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute -top-32 -left-24 w-96 h-96 bg-sky-300/45 rounded-full filter blur-3xl"></div>
        <div class="absolute bottom-0 right-10 w-[28rem] h-[28rem] bg-blue-300/40 rounded-full filter blur-3xl"></div>
    </div>

    <!-- Navbar Frosted Sapphire Glass GoTrace -->
    <nav class="bg-[#0c2d57]/82 backdrop-blur-xl text-white px-4 sm:px-6 py-3.5 shadow-lg flex justify-between items-center sticky top-0 z-30 border-b border-sky-200/25">
        <div class="flex items-center gap-3">
            <a href="{{ route('customer.dashboard') }}" class="font-black text-xl tracking-wide flex items-center gap-1.5 group">
                <span class="w-8 h-8 rounded-xl bg-sky-500 text-white flex items-center justify-center font-mono font-bold text-xs shadow-md group-hover:scale-105 transition">GT</span>
                <span class="text-white">GoTrace<span class="text-sky-300">.</span></span>
            </a>
            <span class="text-[10px] font-bold bg-white/15 text-sky-100 border border-white/20 px-2.5 py-0.5 rounded-full uppercase tracking-wider hidden sm:inline-block backdrop-blur">Customer Portal</span>
        </div>
        
        <div class="flex items-center gap-3 sm:gap-4">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-sky-400/20 text-sky-200 border border-sky-300/30 flex items-center justify-center text-xs font-bold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <span class="text-xs font-semibold text-sky-100 hidden md:inline">{{ auth()->user()->name }}</span>
            </div>
            
            <a href="{{ route('customer.dashboard') }}" class="text-xs font-semibold text-sky-100 hover:text-white transition flex items-center gap-1 py-1.5 px-3 rounded-xl hover:bg-white/10">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span class="hidden sm:inline">Dashboard</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="inline m-0">
                @csrf
                <button type="submit" class="bg-rose-600/80 hover:bg-rose-600 border border-white/15 text-white px-3 py-1.5 rounded-xl text-xs font-bold transition shadow-sm flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow p-4 sm:p-6 md:p-8 max-w-6xl mx-auto w-full relative z-10">
        <!-- Header Rapi & Responsif -->
        <div class="mb-6 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider font-mono">NOMOR RESI:</span>
                    <h1 class="text-lg sm:text-2xl font-black text-slate-900 tracking-tight font-mono select-all">
                        {{ $shipment->shipment_number }}
                    </h1>
                    @php
                        $statusBadge = match($shipment->status) {
                            'DELIVERED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'IN_TRANSIT' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                            'EXCEPTION' => 'bg-rose-50 text-rose-700 border-rose-200 animate-pulse',
                            'BOOKED' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'PICKED_UP' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                    @endphp
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black border uppercase tracking-wider {{ $statusBadge }}">
                        {{ $shipment->status }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-2 flex flex-wrap items-center gap-2">
                    <span>Didaftarkan {{ $shipment->created_at->format('d M Y, H:i') }}</span>
                    <span class="text-slate-300">&bull;</span>
                    <span>Armada Carrier: <strong class="text-slate-700 font-semibold">{{ $shipment->carrier->name ?? 'Armada Terdaftar' }}</strong></span>
                </p>
            </div>

            <div class="flex items-center gap-2.5 w-full md:w-auto flex-shrink-0 pt-2 md:pt-0 border-t md:border-t-0 border-slate-100">
                <a href="{{ route('shipments.print', $shipment->shipment_number) }}" target="_blank" class="flex-1 md:flex-initial inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-sky-600 hover:bg-sky-700 active:scale-[0.99] text-white rounded-xl text-xs font-bold transition shadow-md shadow-sky-900/15" title="Cetak Dokumen Resi / Struk Pengiriman">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak Struk / Resi</span>
                </a>
                <a href="{{ route('customer.dashboard') }}" class="flex-1 md:flex-initial inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition shadow-sm border border-slate-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Semua Kiriman</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Kolom Kiri: Peta, Cuaca & Info (2 cols) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Card Peta Rute -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="p-4 border-b border-slate-200 bg-slate-50/60 flex justify-between items-center">
                        <h2 class="font-bold text-slate-800 text-sm">Peta Geografis Jalur Pengiriman (GIS)</h2>
                        <span class="text-xs font-semibold text-slate-500">OpenStreetMap + Leaflet.js</span>
                    </div>
                    <div class="p-4">
                        <div id="map"></div>
                    </div>
                </div>

                <!-- Live Weather Card (Open-Meteo Integration) -->
                @if(isset($weather))
                    <div class="bg-gradient-to-r from-sky-50 to-indigo-50 border border-sky-200 rounded-2xl p-5 shadow-sm">
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
                            <div class="flex items-center gap-3">
                                <div class="p-3 bg-white text-sky-600 rounded-xl shadow-sm border border-sky-100">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold text-sky-600 uppercase tracking-wider block">Live Weather Telemetry (Open-Meteo API)</span>
                                    <h4 class="text-base font-bold text-slate-800">{{ $weather['condition'] ?? 'Cerah Berawan' }}</h4>
                                    <p class="text-xs text-slate-500">Kondisi cuaca terkini di checkpoint kargo Anda.</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 text-xs font-bold">
                                <div class="bg-white px-3 py-2 rounded-xl border border-sky-100 text-center">
                                    <span class="text-slate-400 block text-[10px] uppercase">Suhu</span>
                                    <span class="text-slate-800 text-sm">{{ $weather['temperature'] ?? 28 }}&deg;C</span>
                                </div>
                                <div class="bg-white px-3 py-2 rounded-xl border border-sky-100 text-center">
                                    <span class="text-slate-400 block text-[10px] uppercase">Kecepatan Angin</span>
                                    <span class="text-slate-800 text-sm">{{ $weather['wind_speed'] ?? 10 }} km/h</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Card Informasi Utama & ETA -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h3 class="font-bold text-slate-800 text-sm pb-3 border-b border-slate-100 mb-4">Informasi Kargo & Spesifikasi</h3>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-5 text-xs">
                        <div>
                            <span class="text-slate-400 font-semibold uppercase text-[10px] block">Rute Asal (Origin)</span>
                            <p class="font-bold text-slate-800 text-sm mt-0.5">{{ $shipment->origin->name ?? '-' }}</p>
                            <p class="text-slate-500">{{ $shipment->origin->city ?? '' }}, {{ $shipment->origin->country ?? '' }}</p>
                        </div>
                        <div>
                            <span class="text-slate-400 font-semibold uppercase text-[10px] block">Rute Tujuan (Destination)</span>
                            <p class="font-bold text-slate-800 text-sm mt-0.5">{{ $shipment->destination->name ?? '-' }}</p>
                            <p class="text-slate-500">{{ $shipment->destination->city ?? '' }}, {{ $shipment->destination->country ?? '' }}</p>
                        </div>
                        <div>
                            <span class="text-slate-400 font-semibold uppercase text-[10px] block">Target Estimasi Tiba (ETA)</span>
                            <p class="font-bold text-indigo-700 text-sm mt-0.5">
                                {{ $shipment->expected_arrival_at ? \Carbon\Carbon::parse($shipment->expected_arrival_at)->format('d M Y, H:i') : 'Pending' }}
                            </p>
                        </div>
                        <div>
                            <span class="text-slate-400 font-semibold uppercase text-[10px] block">Tipe Kargo</span>
                            <p class="font-semibold text-slate-800 capitalize mt-0.5">{{ $shipment->cargo_type }}</p>
                        </div>
                        <div>
                            <span class="text-slate-400 font-semibold uppercase text-[10px] block">Total Berat</span>
                            <p class="font-semibold text-slate-800 mt-0.5">{{ number_format($shipment->weight_kg, 1) }} Kg</p>
                        </div>
                        <div>
                            <span class="text-slate-400 font-semibold uppercase text-[10px] block">Biaya Pengiriman</span>
                            <p class="font-bold text-emerald-700 text-sm mt-0.5">{{ $shipment->formatted_cost }}</p>
                        </div>
                    </div>

                    <!-- ETA Delay Explanation Box -->
                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Status Keterlambatan Deterministik</span>
                        @if(isset($delay) && $delay['is_delayed'])
                            <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-xs">
                                <div class="flex items-center gap-1.5 font-bold mb-1">
                                    <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                                    <span>Kargo Mengalami Keterlambatan: {{ $delay['delay_hours'] }} Jam (Tingkat: {{ $delay['severity'] }})</span>
                                </div>
                                <p class="text-[11px] text-rose-700">{{ $delay['message'] }}</p>
                            </div>
                        @else
                            <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-xs flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                <span class="font-bold">Pengiriman berjalan sesuai jadwal (On Schedule). Tidak ada keterlambatan.</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Cargo Items Table -->
                @if($shipment->items && $shipment->items->count() > 0)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="p-4 border-b border-slate-200 bg-slate-50/60">
                            <h3 class="font-bold text-slate-800 text-sm">Rincian Barang Kargo</h3>
                        </div>
                        <div class="p-4 overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-500 uppercase font-bold border-b border-slate-200">
                                    <tr>
                                        <th class="p-2.5">Deskripsi Item</th>
                                        <th class="p-2.5">Kategori</th>
                                        <th class="p-2.5 text-center">Jumlah</th>
                                        <th class="p-2.5 text-right">Berat (kg)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($shipment->items as $item)
                                        <tr>
                                            <td class="p-2.5 font-semibold text-slate-800">{{ $item->description }}</td>
                                            <td class="p-2.5 text-slate-600">{{ $item->cargo_type }}</td>
                                            <td class="p-2.5 text-center font-bold">{{ $item->quantity }}</td>
                                            <td class="p-2.5 text-right font-bold">{{ number_format($item->weight_kg, 1) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Kolom Kanan: Exception Alerts & Chronological Timeline (1 col) -->
            <div class="space-y-6">
                <!-- Card Notifikasi / Exception Relevan (Slide 05 & Slide 08) -->
                @php
                    $activeExceptions = $shipment->exceptions->whereIn('status', ['OPEN', 'INVESTIGATING']);
                    $resolvedExceptions = $shipment->exceptions->where('status', 'RESOLVED');
                @endphp

                @if($activeExceptions->count() > 0)
                    <div class="bg-rose-50 rounded-2xl shadow-sm border border-rose-200 p-5">
                        <h3 class="font-bold text-rose-800 flex items-center gap-2 mb-2 text-sm">
                            <svg class="w-5 h-5 text-rose-600 flex-shrink-0 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Peringatan Kendala Operasional
                        </h3>
                        <div class="space-y-3">
                            @foreach($activeExceptions as $exc)
                                <div class="bg-white p-3 rounded-xl border border-rose-200 text-xs">
                                    <div class="flex justify-between items-start mb-1">
                                        <span class="font-bold text-rose-800">{{ str_replace('_', ' ', $exc->type) }}</span>
                                        <span class="px-2 py-0.5 rounded text-[9px] font-black bg-rose-100 text-rose-800 border border-rose-200 uppercase">{{ $exc->severity }}</span>
                                    </div>
                                    <p class="text-[11px] text-slate-700">{{ $exc->description }}</p>
                                    <span class="text-[10px] text-slate-400 mt-1 block">Waktu Deteksi: {{ \Carbon\Carbon::parse($exc->detected_at)->format('d M Y H:i') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @elseif($resolvedExceptions->count() > 0)
                    <div class="bg-emerald-50 rounded-2xl shadow-sm border border-emerald-200 p-4 text-xs">
                        <div class="flex items-center gap-2 font-bold text-emerald-800 mb-1">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>Kendala Sebelumnya Telah Diselesaikan</span>
                        </div>
                        <p class="text-emerald-700 text-[11px]">Semua exception pada pengiriman ini telah diselesaikan oleh tim operasional.</p>
                    </div>
                @else
                    <div class="bg-emerald-50 rounded-2xl shadow-sm border border-emerald-200 p-4 text-xs">
                        <div class="flex items-center gap-2 font-bold text-emerald-800 mb-1">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>Kondisi Perjalanan Aman</span>
                        </div>
                        <p class="text-emerald-700 text-[11px]">Tidak ada kendala (exception) yang dilaporkan. Kargo dalam penanganan optimal.</p>
                    </div>
                @endif

                <!-- Card Timeline Kronologis (Slide 07) -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                    <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4 text-sm flex justify-between items-center">
                        <span>Timeline Perjalanan Kargo</span>
                        <span class="text-xs text-slate-400 font-normal">Riwayat Lengkap</span>
                    </h3>
                    
                    <div class="relative border-l-2 border-slate-200 ml-3 space-y-6">
                        @forelse($shipment->chronologicalEvents as $ev)
                            @php
                                $isExc = $ev->status === 'EXCEPTION';
                                $isDel = $ev->status === 'DELIVERED';
                                $dotColor = $isExc ? 'bg-rose-600' : ($isDel ? 'bg-emerald-600' : 'bg-indigo-600');
                            @endphp
                            <div class="pl-6 relative">
                                <div class="absolute w-3.5 h-3.5 {{ $dotColor }} rounded-full -left-[7.5px] top-1 ring-4 ring-white shadow-sm"></div>
                                <div class="flex justify-between items-start">
                                    <span class="text-xs font-bold {{ $isExc ? 'text-rose-700' : 'text-slate-800' }}">
                                        {{ $ev->status }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">
                                        {{ \Carbon\Carbon::parse($ev->event_time)->format('d M Y, H:i') }}
                                    </span>
                                </div>
                                @if($ev->location)
                                    <p class="text-[11px] font-semibold text-slate-600 mt-0.5">
                                        {{ $ev->location->name }} ({{ $ev->location->city }})
                                    </p>
                                @endif
                                <p class="text-xs text-slate-600 mt-1 {{ $isExc ? 'bg-rose-50 p-2 rounded-lg border border-rose-100 text-rose-800' : '' }}">
                                    {{ $ev->description }}
                                </p>
                            </div>
                        @empty
                            <p class="pl-6 text-xs text-slate-400 italic">Belum ada riwayat pergerakan kargo.</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </main>
    
    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 p-4 text-center text-xs text-slate-500 mt-8 relative z-10">
        &copy; {{ date('Y') }} GoTrace &bull; Enterprise Global Shipment Visibility Platform
    </footer>

    <!-- Leaflet JS & Maritime Routing Engine -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="{{ asset('js/maritime-routing.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const originLat = parseFloat("{{ $shipment->origin->latitude ?? 0 }}");
            const originLng = parseFloat("{{ $shipment->origin->longitude ?? 0 }}");
            const destLat = parseFloat("{{ $shipment->destination->latitude ?? 0 }}");
            const destLng = parseFloat("{{ $shipment->destination->longitude ?? 0 }}");

            const map = L.map('map').setView([(originLat + destLat)/2, (originLng + destLng)/2], 4);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            const points = [];

            // Origin Marker
            if (originLat && originLng) {
                const originMarker = L.marker([originLat, originLng]).addTo(map);
                originMarker.bindPopup(`<b>Asal: {{ $shipment->origin->name }}</b><br>{{ $shipment->origin->city }}, {{ $shipment->origin->country }}`);
                points.push([originLat, originLng]);
            }

            // Tracking Checkpoints Waypoints
            @foreach($shipment->chronologicalEvents as $event)
                @if($event->latitude && $event->longitude)
                    (function() {
                        const lat = parseFloat("{{ $event->latitude }}");
                        const lng = parseFloat("{{ $event->longitude }}");
                        points.push([lat, lng]);

                        const isException = "{{ $event->status }}" === 'EXCEPTION';
                        const marker = L.circleMarker([lat, lng], {
                            radius: 7,
                            fillColor: isException ? '#e11d48' : '#4f46e5',
                            color: '#ffffff',
                            weight: 2,
                            opacity: 1,
                            fillOpacity: 0.9
                        }).addTo(map);

                        marker.bindPopup(`
                            <div class="text-xs">
                                <b class="${isException ? 'text-rose-600' : 'text-indigo-700'}">{{ $event->status }}</b><br>
                                <span class="text-slate-500">{{ \Carbon\Carbon::parse($event->event_time)->format('d M Y, H:i') }}</span><br>
                                <p class="mt-1">${"{{ addslashes($event->description) }}"}</p>
                            </div>
                        `);
                    })();
                @endif
            @endforeach

            // Destination Marker
            if (destLat && destLng) {
                const destMarker = L.marker([destLat, destLng]).addTo(map);
                destMarker.bindPopup(`<b>Tujuan: {{ $shipment->destination->name }}</b><br>{{ $shipment->destination->city }}, {{ $shipment->destination->country }}`);
                points.push([destLat, destLng]);
            }

            // Draw polyline route along maritime sea lanes
            if (points.length >= 2) {
                const seaPoints = (window.GoTraceMaritime && window.GoTraceMaritime.getSeaRoute)
                    ? window.GoTraceMaritime.getSeaRoute(points)
                    : points;

                if (seaPoints.length > 0) {
                    const lastPt = seaPoints[seaPoints.length - 1];
                    if (lastPt[1] > 180 && destLat && destLng) {
                        const wrappedDestMarker = L.marker([lastPt[0], lastPt[1]]).addTo(map);
                        wrappedDestMarker.bindPopup(`<b>Tujuan: {{ $shipment->destination->name }}</b><br>{{ $shipment->destination->city }}, {{ $shipment->destination->country }}`);
                    }
                }

                const polyline = L.polyline(seaPoints, {
                    color: '#0284c7',
                    weight: 4,
                    dashArray: '8, 8',
                    opacity: 0.9
                }).addTo(map);
                map.fitBounds(polyline.getBounds(), { padding: [50, 50] });
            }
        });
    </script>
</body>
</html>
