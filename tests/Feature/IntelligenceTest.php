<?php

namespace Tests\Feature;

use Tests\TestCase;

class IntelligenceTest extends TestCase
{
    /**
     * Test that the intelligence portal page loads successfully.
     */
    public function test_intelligence_portal_loads_successfully()
    {
        $response = $this->get(route('intelligence.index'));

        $response->assertStatus(200);
        $response->assertSee('Global Maritime & Supply Chain Intelligence', false);
        $response->assertSee('Nilai Tukar Mata Uang');
        $response->assertSee('Informasi Negara & Pelabuhan', false);
        $response->assertSee('Berita Maritim Internasional');
        $response->assertSee('Kalkulator Konversi Valuta Asing');
    }

    /**
     * Test that the intelligence portal handles country search filtering.
     */
    public function test_intelligence_portal_can_filter_countries()
    {
        $response = $this->get(route('intelligence.index', ['q' => 'indonesia']));

        $response->assertStatus(200);
        $response->assertSee('Indonesia');
        $response->assertSee('Tanjung Priok');
    }

    /**
     * Test that the apiRates endpoint returns JSON data with base and rates.
     */
    public function test_api_rates_returns_valid_json()
    {
        $response = $this->get(route('api.intelligence.rates'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'base',
            'last_updated',
            'rates' => [
                'IDR',
                'EUR',
                'SGD',
                'CNY',
            ],
            'is_live',
        ]);
    }
}
