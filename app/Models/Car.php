<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'condition',
        'stock_number',
        'vin_number',
        'year',
        'seats',
        'city_mpg',
        'highway_mpg',
        'cylinders',
        'fuel_type',
        'doors',
        'color',
        'transmission',
        'engine_size',
        'drive_type',
        'dealer_price',
        'monthly_payment',
        'due_at_signing',
        'term_months',
        'miles_per_year',
        'is_active',
        'is_featured',
    ];

    protected $casts = [
        'year' => 'integer',
        'seats' => 'integer',
        'city_mpg' => 'integer',
        'highway_mpg' => 'integer',
        'cylinders' => 'integer',
        'doors' => 'integer',
        'engine_size' => 'decimal:1',
        'dealer_price' => 'decimal:2',
        'monthly_payment' => 'decimal:2',
        'due_at_signing' => 'decimal:2',
        'term_months' => 'integer',
        'miles_per_year' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    /**
     * Get the features for the car.
     */
    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'car_feature')
            ->withTimestamps();
    }

    /**
     * Get the images for the car.
     */
    public function images(): HasMany
    {
        return $this->hasMany(CarImage::class)->orderBy('sort_order');
    }

    /**
     * Get the primary image for the car.
     */
    public function primaryImage(): HasMany
    {
        return $this->hasMany(CarImage::class)->where('is_primary', true);
    }

    /**
     * Get the single primary image for the car.
     */
    public function primaryImageSingle()
    {
        return $this->hasOne(CarImage::class)->where('is_primary', true);
    }

    /**
     * Get the free quote requests for the car.
     */
    public function freeQuoteRequests(): HasMany
    {
        return $this->hasMany(FreeQuoteRequest::class);
    }

    /**
     * Scope a query to only include active cars.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include featured cars.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Find car by slug.
     */
    public static function findBySlug($slug)
    {
        return static::where('slug', $slug)->first();
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
