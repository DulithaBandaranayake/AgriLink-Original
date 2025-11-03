<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Http;

class ForecastController extends Controller
{
    // Show the forecasting page
    public function index()
    {
        return view('forecasting.index');
    }

    // Return JSON data for the forecasting widgets
    public function data(Request $request)
    {
        $crop = $request->query('crop', 'Wheat');
        $region = $request->query('region', 'Global');

        $matchType = null;
        $historical = collect();

        // Attempt to find historical matches in order of specificity
        if (auth()->check()) {
            $userId = auth()->id();
            $historical = Order::whereHas('product', function($q) use ($crop, $userId) {
                $q->where('user_id', $userId)->where('name', $crop);
            })->selectRaw('YEAR(created_at) as year, SUM(quantity) as total')->groupBy('year')->orderBy('year')->get();
            if ($historical->isNotEmpty()) $matchType = 'user_product_exact';
        }

        if ($historical->isEmpty()) {
            $historical = Order::whereHas('product', function($q) use ($crop) {
                $q->whereRaw('LOWER(name) = ?', [strtolower($crop)]);
            })->selectRaw('YEAR(created_at) as year, SUM(quantity) as total')->groupBy('year')->orderBy('year')->get();
            if ($historical->isNotEmpty()) $matchType = 'product_exact';
        }

        if ($historical->isEmpty()) {
            $historical = Order::whereHas('product', function($q) use ($crop) {
                $q->where('category', $crop);
            })->selectRaw('YEAR(created_at) as year, SUM(quantity) as total')->groupBy('year')->orderBy('year')->get();
            if ($historical->isNotEmpty()) $matchType = 'category';
        }

        if ($historical->isEmpty()) {
            $historical = Order::whereHas('product', function($q) use ($crop) {
                $q->where('name', 'like', "%{$crop}%");
            })->selectRaw('YEAR(created_at) as year, SUM(quantity) as total')->groupBy('year')->orderBy('year')->get();
            if ($historical->isNotEmpty()) $matchType = 'name_like';
        }

        $usedFallback = false;
        if ($historical->isEmpty()) {
            $usedFallback = true;
            $matchType = 'overall';
            $historical = Order::selectRaw('YEAR(created_at) as year, SUM(quantity) as total')->groupBy('year')->orderBy('year')->get();
        }

        if ($historical->isEmpty()) {
            $usedFallback = true;
            $matchType = 'synthetic';
            $samples = [
                'Wheat' => [ (object)['year'=>2022,'total'=>850], (object)['year'=>2023,'total'=>940], (object)['year'=>2024,'total'=>1010] ],
                'Rice' => [ (object)['year'=>2022,'total'=>1200], (object)['year'=>2023,'total'=>1250], (object)['year'=>2024,'total'=>1300] ],
                'Corn' => [ (object)['year'=>2022,'total'=>600], (object)['year'=>2023,'total'=>700], (object)['year'=>2024,'total'=>760] ],
                'default' => [ (object)['year'=>2022,'total'=>400], (object)['year'=>2023,'total'=>450], (object)['year'=>2024,'total'=>500] ],
            ];
            $historical = collect($samples[$crop] ?? $samples['default']);
        }

        $recentDemand = $historical->last()->total ?? ($historical->sum('total') ?: 0);
        $dataGranularity = ($historical->isNotEmpty() && isset($historical->first()->year)) ? 'year' : 'unknown';

        // Determine matched product & counts
        $matchedProduct = null;
        $matchedOrdersCount = 0;
        try {
            if ($matchType === 'user_product_exact') {
                $matchedProduct = Product::where('user_id', auth()->id())->where('name', $crop)->first();
            } elseif ($matchType === 'product_exact') {
                $matchedProduct = Product::whereRaw('LOWER(name) = ?', [strtolower($crop)])->first();
            } else {
                $matchedProduct = Product::where('name', 'like', "%{$crop}%")->orWhere('category', $crop)->first();
            }
            $matchedOrdersCount = $matchedProduct ? Order::where('product_id', $matchedProduct->id)->count() : 0;
        } catch (\Exception $e) {
            $matchedProduct = null; $matchedOrdersCount = 0;
        }

        // demand unit
        $demandUnit = 'kg';
        if ($matchedProduct && !empty($matchedProduct->unit)) $demandUnit = $matchedProduct->unit;

        // If a product_id is provided prefer recent weekly aggregates for that product
        $productId = $request->query('product_id');
        $weeklyData = collect();
        if ($productId) {
            try {
                $since = now()->subWeeks(12);
                $weeklyData = Order::where('product_id', $productId)
                    ->where('status', 'delivered')
                    ->where('created_at', '>=', $since)
                    ->selectRaw('YEAR(created_at) as year, WEEK(created_at, 1) as week, SUM(quantity) as total')
                    ->groupBy('year','week')
                    ->orderBy('year')
                    ->orderBy('week')
                    ->get();

                if ($weeklyData->isNotEmpty()) {
                    // use last available week total as recentDemand baseline
                    $recentDemand = $weeklyData->last()->total;
                    $dataGranularity = 'week';
                    // ensure matched product reflects product_id when present
                    if (!$matchedProduct) {
                        $matchedProduct = Product::find($productId);
                        $matchedOrdersCount = $matchedProduct ? Order::where('product_id', $matchedProduct->id)->count() : 0;
                    }
                }
            } catch (\Exception $e) {
                // ignore and fall back to existing yearly-based recentDemand
                $weeklyData = collect();
            }
        }

        // fetch weather
        $lat = $request->query('lat', '7.8731');
        $lon = $request->query('lon', '80.7718');
        try {
            $resp = Http::get('https://api.open-meteo.com/v1/forecast', [
                'latitude'=>$lat,'longitude'=>$lon,'daily'=>'temperature_2m_max,temperature_2m_min,precipitation_sum','timezone'=>'UTC','forecast_days'=>7
            ]);
            $weather = $resp->ok() ? $resp->json() : null;
        } catch (\Exception $e) { $weather = null; }

        $precip = 0;
        if ($weather && isset($weather['daily']['precipitation_sum'])) $precip = array_sum($weather['daily']['precipitation_sum']);
        $forecastFactor = 1 - min(0.3, $precip / 100.0);
        $forecastDemand = round($recentDemand * $forecastFactor);

        // Build forecast series
        $forecastSeries = ['labels'=>['Next 1','Next 2','Next 3','Next 4'],'values'=>[]];
        $priceSeries = ['labels'=>['Prev 3','Prev 2','Prev 1','Now'],'values'=>[]];
        $forecastPrice = null;

        try {
            $productId = $request->query('product_id');
            $now = now(); $weekStart = $now->copy()->subDays(7);

            if ($productId) {
                $base = Order::where('product_id',$productId)->where('status','delivered')
                    ->whereBetween('created_at',[$weekStart,$now])->sum('quantity');
                $base = $base ?: ($recentDemand ?: 0);
                if ($dataGranularity === 'year') {
                    $base = ($base ?: $recentDemand) / 52.0;
                }
            } else {
                $base = is_numeric($recentDemand) ? $recentDemand : floatval($recentDemand);
                if ($dataGranularity === 'year') $base = $base / 52.0;
            }

            for ($i=1;$i<=4;$i++) {
                $forecastSeries['values'][] = round($base * (1 + 0.02 * $i) * $forecastFactor, 2);
            }

            // price history / projection
            $priceHistory = [];
            foreach ($historical as $h) {
                $year = $h->year ?? null;
                if ($year) {
                    $avgPrice = Order::whereRaw('YEAR(created_at) = ?', [$year])
                        ->whereHas('product', function($q) use ($crop) { $q->where('name','like',"%{$crop}%"); })
                        ->selectRaw('AVG(COALESCE(negotiated_price_per_unit, original_price_per_unit)) as avgp')->value('avgp');
                    $priceHistory[] = $avgPrice ? round($avgPrice,2) : null;
                }
            }

            $basePrice = null; $priceUnit = null;
            if ($productId) {
                $prod = Product::find($productId);
                if ($prod) { $basePrice = $prod->price_per_unit ?? null; $priceUnit = $prod->unit ?? null; }
            }
            if (!$basePrice && $matchedProduct) { $basePrice = $matchedProduct->price_per_unit ?? null; $priceUnit = $matchedProduct->unit ?? $priceUnit; }
            if (!$basePrice) {
                $basePrice = Order::whereHas('product', function($q) use ($crop) { $q->where('name','like',"%{$crop}%"); })
                    ->selectRaw('AVG(COALESCE(negotiated_price_per_unit, original_price_per_unit)) as avgp')->value('avgp');
            }
            $basePrice = $basePrice ?: 0;

            for ($i=0;$i<4;$i++) {
                $priceSeries['values'][] = round($basePrice * (1 + 0.005 * ($i - 1)) * (1 + (1 - $forecastFactor) * 0.02), 2);
            }
            $forecastPrice = round($priceSeries['values'][3],2);
        } catch (\Exception $e) {
            // fallback: distribute evenly
            $slice = $forecastDemand ? round($forecastDemand/4,2) : 0;
            $forecastSeries['values'] = [$slice,$slice,$slice,$slice];
            $priceSeries['values'] = [null,null,null,null];
            $forecastPrice = null;
        }

        return response()->json([
            'crop'=>$crop,'region'=>$region,'historical'=>$historical,
            'recent_demand'=>$recentDemand,'forecast_demand'=>$forecastDemand,
            'weather'=>$weather ?? null,'used_fallback'=>$usedFallback,'match_type'=>$matchType ?? null,
            'matched_product'=>$matchedProduct ? ['id'=>$matchedProduct->id,'name'=>$matchedProduct->name,'user_id'=>$matchedProduct->user_id,'category'=>$matchedProduct->category ?? null] : null,
            'matched_orders_count'=>$matchedOrdersCount,'forecast_series'=>$forecastSeries,'price_series'=>$priceSeries,'forecast_price'=>$forecastPrice,
            'forecast_units'=>['demand'=>($demandUnit.'/week'),'price'=> (config('app.currency','LKR').' per unit')],'data_granularity'=>$dataGranularity
        ]);

    }

}
