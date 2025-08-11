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
    public function index()
    {
        $cars = Car::with(['features', 'images'])
                   ->active()
                   ->orderBy('created_at', 'desc')
                   ->paginate(12);

        return response()->json([
            'success' => true,
            'data' => $cars
        ]);
    }

    /**
     * Display the specified car.
     */
    public function show($id)
    {
        $car = Car::with(['features', 'images'])
                  ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $car
        ]);
    }

    /**
     * Display featured cars.
     */
    public function featured()
    {
        $cars = Car::with(['features', 'images'])
                   ->featured()
                   ->active()
                   ->get();

        return response()->json([
            'success' => true,
            'data' => $cars
        ]);
    }

    /**
     * Search cars by various criteria.
     */
    public function search(Request $request)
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

        return response()->json([
            'success' => true,
            'data' => $cars
        ]);
    }

    /**
     * Get all available features.
     */
    public function features()
    {
        $features = Feature::active()->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => $features
        ]);
    }
}
