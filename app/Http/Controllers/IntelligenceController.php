<?php

namespace App\Http\Controllers;

use App\Services\IntelligenceService;
use Illuminate\Http\Request;

class IntelligenceController extends Controller
{
    protected IntelligenceService $intelligenceService;

    public function __construct(IntelligenceService $intelligenceService)
    {
        $this->intelligenceService = $intelligenceService;
    }

    /**
     * Display the Global Trade & Supply Chain Intelligence Portal.
     */
    public function index(Request $request)
    {
        $ratesData = $this->intelligenceService->getExchangeRates();
        $countries = $this->intelligenceService->getCountryProfiles();
        $news = $this->intelligenceService->getGlobalNews();

        // Optional filter by search query
        if ($request->filled('q')) {
            $q = strtolower(trim($request->input('q')));
            $countries = array_filter($countries, function ($c) use ($q) {
                return str_contains(strtolower($c['name']), $q) ||
                       str_contains(strtolower($c['region']), $q) ||
                       str_contains(strtolower($c['currency']), $q);
            });
        }

        return view('intelligence.index', compact('ratesData', 'countries', 'news'));
    }

    /**
     * Optional JSON endpoint for exchange rate calculations.
     */
    public function apiRates()
    {
        return response()->json($this->intelligenceService->getExchangeRates());
    }
}
