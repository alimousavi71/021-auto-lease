<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CarController extends Controller
{
    /**
     * Display a listing of cars.
     */
    public function index(Request $request)
    {
        $query = Car::with(['features', 'images'])->active();

        // Filter by doors
        if ($request->filled('doors')) {
            $query->where('doors', $request->doors);
        }

        // Filter by fuel type
        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->fuel_type);
        }

        // Filter by transmission
        if ($request->filled('transmission')) {
            $query->where('transmission', $request->transmission);
        }

        // Filter by drive type
        if ($request->filled('drive_type')) {
            $query->where('drive_type', $request->drive_type);
        }

        // Filter by cylinders
        if ($request->filled('cylinders')) {
            $query->where('cylinders', $request->cylinders);
        }

        // Filter by engine size
        if ($request->filled('engine_size')) {
            $query->where('engine_size', $request->engine_size);
        }

        // Filter by color
        if ($request->filled('color')) {
            $query->where('color', $request->color);
        }

        // Filter by condition
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // Filter by price range (monthly payment)
        if ($request->filled('min_price')) {
            $query->where('monthly_payment', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('monthly_payment', '<=', $request->max_price);
        }

        // Filter by year range
        if ($request->filled('min_year')) {
            $query->where('year', '>=', $request->min_year);
        }

        if ($request->filled('max_year')) {
            $query->where('year', '<=', $request->max_year);
        }

        // Filter by seats
        if ($request->filled('seats')) {
            $query->where('seats', $request->seats);
        }

        // Filter by features
        if ($request->filled('features')) {
            $featureIds = is_array($request->features) ? $request->features : [$request->features];
            $query->whereHas('features', function ($q) use ($featureIds) {
                $q->whereIn('features.id', $featureIds);
            });
        }

        $cars = $query->orderBy('created_at', 'desc')->paginate(12);
        $features = Feature::active()->orderBy('name')->get();

        // Get filter data for form population (cached)
        $filterData = $this->getFilterData();

        return view('site.cars.index', [
            'cars' => $cars,
            'features' => $features,
            'filterData' => $filterData,
            'request' => $request,
            'pageTitle' => 'Our Vehicle Inventory',
            'pageDescription' => 'Browse our selection of quality vehicles available for lease.',
        ]);
    }

    /**
     * Get filter data for form population (cached)
     */
    private function getFilterData()
    {
        return Cache::remember('car_filter_data', 3600, function () {
            $cars = Car::active()->get();

            return [
                'doors' => $cars->pluck('doors')->unique()->sort()->values(),
                'fuel_types' => $cars->pluck('fuel_type')->unique()->sort()->values(),
                'transmissions' => $cars->pluck('transmission')->unique()->sort()->values(),
                'drive_types' => $cars->pluck('drive_type')->unique()->sort()->values(),
                'colors' => $cars->pluck('color')->unique()->sort()->values(),
                'seats' => $cars->pluck('seats')->unique()->sort()->values(),
                'conditions' => $cars->pluck('condition')->unique()->sort()->values(),
                'price_range' => [
                    'min' => $cars->min('monthly_payment'),
                    'max' => $cars->max('monthly_payment'),
                ],
                'year_range' => [
                    'min' => $cars->min('year'),
                    'max' => $cars->max('year'),
                ],
            ];
        });
    }

    /**
     * Display the specified car.
     */
    public function show($slug)
    {
        $car = Car::with(['features', 'images'])
            ->where('slug', $slug)
            ->active()
            ->firstOrFail();

        // Get related cars (same fuel type or similar price range)
        $relatedCars = Car::with(['features', 'images'])
            ->where('id', '!=', $car->id)
            ->where(function ($query) use ($car) {
                $query->where('fuel_type', $car->fuel_type)
                    ->orWhereBetween('monthly_payment', [
                        $car->monthly_payment * 0.8,
                        $car->monthly_payment * 1.2,
                    ]);
            })
            ->active()
            ->limit(6)
            ->get();

        return view('site.cars.show', [
            'car' => $car,
            'relatedCars' => $relatedCars,
            'pageTitle' => $car->name,
            'pageDescription' => $car->description ?? 'View details for '.$car->name,
        ]);
    }
}
