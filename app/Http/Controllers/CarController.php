<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Feature;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of cars.
     */
    public function index(Request $request)
    {
        $query = Car::with(['features', 'images'])->active();

        // Filter by year
        if ($request->has('year')) {
            $query->where('year', $request->year);
        }

        // Filter by fuel type
        if ($request->has('fuel_type')) {
            $query->where('fuel_type', $request->fuel_type);
        }

        // Filter by transmission
        if ($request->has('transmission')) {
            $query->where('transmission', $request->transmission);
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('monthly_payment', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('monthly_payment', '<=', $request->max_price);
        }

        // Filter by features
        if ($request->has('features')) {
            $featureIds = explode(',', $request->features);
            $query->whereHas('features', function ($q) use ($featureIds) {
                $q->whereIn('features.id', $featureIds);
            });
        }

        $cars = $query->orderBy('created_at', 'desc')->paginate(12);
        $features = Feature::active()->orderBy('name')->get();

        return view('site.cars.index', [
            'cars' => $cars,
            'features' => $features,
            'pageTitle' => 'Our Vehicle Inventory',
            'pageDescription' => 'Browse our selection of quality vehicles available for lease.',
        ]);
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
                                        $car->monthly_payment * 1.2
                                    ]);
                          })
                          ->active()
                          ->limit(6)
                          ->get();

        return view('site.cars.show', [
            'car' => $car,
            'relatedCars' => $relatedCars,
            'pageTitle' => $car->name,
            'pageDescription' => $car->description ?? 'View details for ' . $car->name,
        ]);
    }
}
