<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class IntelligenceService
{
    /**
     * Get live or cached currency exchange rates based on USD.
     */
    public function getExchangeRates(): array
    {
        return Cache::remember('global_exchange_rates_usd', 3600, function () {
            try {
                $response = Http::timeout(3)->get('https://open.er-api.com/v6/latest/USD');
                if ($response->successful() && isset($response->json()['rates'])) {
                    $rates = $response->json()['rates'];
                    return [
                        'base' => 'USD',
                        'last_updated' => $response->json()['time_last_update_utc'] ?? now()->toRfc7231String(),
                        'rates' => [
                            'IDR' => $rates['IDR'] ?? 15950.00,
                            'EUR' => $rates['EUR'] ?? 0.95,
                            'SGD' => $rates['SGD'] ?? 1.34,
                            'CNY' => $rates['CNY'] ?? 7.24,
                            'GBP' => $rates['GBP'] ?? 0.79,
                            'JPY' => $rates['JPY'] ?? 154.50,
                            'AUD' => $rates['AUD'] ?? 1.54,
                            'AED' => $rates['AED'] ?? 3.67,
                            'MYR' => $rates['MYR'] ?? 4.45,
                            'EGP' => $rates['EGP'] ?? 49.30,
                        ],
                        'is_live' => true,
                    ];
                }
            } catch (\Throwable $e) {
                // Fallback gracefully on timeout/offline
            }

            return [
                'base' => 'USD',
                'last_updated' => now()->toRfc7231String(),
                'rates' => [
                    'IDR' => 15950.00,
                    'EUR' => 0.952,
                    'SGD' => 1.342,
                    'CNY' => 7.245,
                    'GBP' => 0.791,
                    'JPY' => 154.50,
                    'AUD' => 1.541,
                    'AED' => 3.673,
                    'MYR' => 4.452,
                    'EGP' => 49.30,
                ],
                'is_live' => false,
            ];
        });
    }

    /**
     * Get country profiles for global maritime supply chain hubs.
     */
    public function getCountryProfiles(): array
    {
        return [
            [
                'code' => 'ID',
                'name' => 'Indonesia',
                'native_name' => 'Republik Indonesia',
                'flag' => 'ID',
                'capital' => 'Jakarta / Nusantara',
                'region' => 'Southeast Asia',
                'currency' => 'IDR (Indonesian Rupiah)',
                'population' => '278,690,000',
                'major_ports' => ['Tanjung Priok (Jakarta)', 'Tanjung Perak (Surabaya)', 'Belawan (Medan)'],
                'corridor' => 'SE Asia - Europe & Australia',
                'trade_status' => 'Strategic Hub',
                'status_color' => 'emerald',
            ],
            [
                'code' => 'SG',
                'name' => 'Singapore',
                'native_name' => 'Republic of Singapore',
                'flag' => 'SG',
                'capital' => 'Singapore',
                'region' => 'Southeast Asia',
                'currency' => 'SGD (Singapore Dollar)',
                'population' => '5,920,000',
                'major_ports' => ['Port of Singapore (PSA Hub)', 'Jurong Port'],
                'corridor' => 'Malacca Strait Global Transshipment',
                'trade_status' => 'Global Mega-Hub',
                'status_color' => 'blue',
            ],
            [
                'code' => 'CN',
                'name' => 'China',
                'native_name' => 'People\'s Republic of China',
                'flag' => 'CN',
                'capital' => 'Beijing',
                'region' => 'East Asia',
                'currency' => 'CNY (Chinese Yuan)',
                'population' => '1,411,750,000',
                'major_ports' => ['Port of Shanghai (Yangshan)', 'Ningbo-Zhoushan', 'Shenzhen'],
                'corridor' => 'Trans-Pacific & Maritime Silk Road',
                'trade_status' => 'Manufacturing Super-Hub',
                'status_color' => 'amber',
            ],
            [
                'code' => 'NL',
                'name' => 'Netherlands',
                'native_name' => 'Nederland',
                'flag' => 'NL',
                'capital' => 'Amsterdam',
                'region' => 'Western Europe',
                'currency' => 'EUR (Euro)',
                'population' => '17,800,000',
                'major_ports' => ['Port of Rotterdam (Maasvlakte)', 'Port of Amsterdam'],
                'corridor' => 'Gateway to Continental Europe',
                'trade_status' => 'Primary EU Gateway',
                'status_color' => 'indigo',
            ],
            [
                'code' => 'DE',
                'name' => 'Germany',
                'native_name' => 'Deutschland',
                'flag' => 'DE',
                'capital' => 'Berlin',
                'region' => 'Central Europe',
                'currency' => 'EUR (Euro)',
                'population' => '84,400,000',
                'major_ports' => ['Port of Hamburg Terminal', 'Bremerhaven'],
                'corridor' => 'Northern European Industrial Corridor',
                'trade_status' => 'Advanced Logistics Center',
                'status_color' => 'indigo',
            ],
            [
                'code' => 'US',
                'name' => 'United States',
                'native_name' => 'United States of America',
                'flag' => 'US',
                'capital' => 'Washington, D.C.',
                'region' => 'North America',
                'currency' => 'USD (United States Dollar)',
                'population' => '335,890,000',
                'major_ports' => ['Port of Los Angeles (Pier 400)', 'Port of Long Beach', 'New York/New Jersey'],
                'corridor' => 'Trans-Pacific Consumer Trade Line',
                'trade_status' => 'High Volume Destination',
                'status_color' => 'cyan',
            ],
            [
                'code' => 'AU',
                'name' => 'Australia',
                'native_name' => 'Commonwealth of Australia',
                'flag' => 'AU',
                'capital' => 'Canberra',
                'region' => 'Oceania',
                'currency' => 'AUD (Australian Dollar)',
                'population' => '26,600,000',
                'major_ports' => ['Port of Sydney', 'Port of Melbourne', 'Fremantle'],
                'corridor' => 'Southern Ocean Oceanic Trade Link',
                'trade_status' => 'Resource & Agri Gateway',
                'status_color' => 'teal',
            ],
            [
                'code' => 'EG',
                'name' => 'Egypt',
                'native_name' => 'Arab Republic of Egypt',
                'flag' => 'EG',
                'capital' => 'Cairo',
                'region' => 'North Africa / Middle East',
                'currency' => 'EGP (Egyptian Pound)',
                'population' => '104,000,000',
                'major_ports' => ['Suez Canal Port Said', 'Ain Sokhna', 'Alexandria'],
                'corridor' => 'Suez Canal Strategic Chokepoint',
                'trade_status' => 'Critical Transit Waypoint',
                'status_color' => 'rose',
            ],
        ];
    }

    /**
     * Get curated global maritime, supply chain, and logistics news.
     */
    public function getGlobalNews(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Suez Canal & Red Sea Maritime Corridor: Navigational Rerouting Advisory',
                'category' => 'Shipping Corridors',
                'category_badge' => 'rose',
                'source' => 'World Maritime Executive',
                'published_at' => '2 jam yang lalu',
                'read_time' => '3 min read',
                'summary' => 'Otoritas pelayaran global terus memantau pengalihan rute kapal kontainer melewati Tanjung Harapan. Waktu transit Asia-Eropa rata-rata mengalami deviasi +10 hingga +14 hari.',
                'impact' => 'High Transit Delay Impact',
            ],
            [
                'id' => 2,
                'title' => 'Port of Rotterdam Operasikan Terminal Otomatis Berbasis Net-Zero Emission',
                'category' => 'Green Logistics',
                'category_badge' => 'emerald',
                'source' => 'European Logistics Bureau',
                'published_at' => '5 jam yang lalu',
                'read_time' => '4 min read',
                'summary' => 'Fasilitas Maasvlakte II resmi memberlakukan crane elektrifikasi penuh untuk bongkar muat kargo intermodal, meningkatkan kecepatan clearance kontainer hingga 25%.',
                'impact' => 'Efficiency Improvement',
            ],
            [
                'id' => 3,
                'title' => 'Fluktuasi Tarif Kontainer Global (SCFI) di Rute Trans-Pasifik dan Intra-Asia',
                'category' => 'Market Intelligence',
                'category_badge' => 'blue',
                'source' => 'Global Freight Index',
                'published_at' => '8 jam yang lalu',
                'read_time' => '2 min read',
                'summary' => 'Indeks ongkos angkut peti kemas 40ft (FEU) stabil di angka $3,400 untuk koridor Asia Timur menuju Pantai Barat Amerika Serikat jelang lonjakan musim libur.',
                'impact' => 'Stable Freight Index',
            ],
            [
                'id' => 4,
                'title' => 'Sistem Peringatan Dini Cuaca Pasifik Mengantisipasi Fenomena Siklon Musiman',
                'category' => 'Weather Telemetry',
                'category_badge' => 'amber',
                'source' => 'Ocean Meteorological Agency',
                'published_at' => '1 hari yang lalu',
                'read_time' => '3 min read',
                'summary' => 'Gelombang tinggi di wilayah Samudra Pasifik Utara memicu peringatan navigasi kecepatan kapal dan penyesuaian ETA hingga 18 jam pada skenario pelayaran kargo Asia - Amerika.',
                'impact' => 'Weather Routing Advisory',
            ],
            [
                'id' => 5,
                'title' => 'Digitalisasi Manifest Pabean ASEAN Single Window Percepat Ekspor Regional',
                'category' => 'Customs & Regulations',
                'category_badge' => 'indigo',
                'source' => 'ASEAN Trade Directorate',
                'published_at' => '1 hari yang lalu',
                'read_time' => '4 min read',
                'summary' => 'Harmonisasi dokumen elektronik antara Pelabuhan Tanjung Priok dan Port of Singapore Hub memangkas dwell time verifikasi kepabeanan secara signifikan.',
                'impact' => 'Customs Clearance Speedup',
            ],
            [
                'id' => 6,
                'title' => 'Modernisasi Infrastruktur Pelabuhan Sydney dan Melbourne Sambut Kapal Neo-Panamax',
                'category' => 'Infrastructure',
                'category_badge' => 'teal',
                'source' => 'Asia-Pacific Shipping Review',
                'published_at' => '2 hari yang lalu',
                'read_time' => '3 min read',
                'summary' => 'Peningkatan kedalaman alur pelayaran memungkinkan kapal kontainer berkapasitas 15.000 TEU berlabuh langsung, memperkuat koridor perdagangan maritim Asia Tenggara - Australia.',
                'impact' => 'Capacity Expansion',
            ],
        ];
    }
}
