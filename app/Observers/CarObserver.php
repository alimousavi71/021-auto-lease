<?php

namespace App\Observers;

use App\Models\Car;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Vinkla\Hashids\Facades\Hashids;

class CarObserver
{
    /**
     * Handle the Car "creating" event.
     */
    public function creating(Car $car): void
    {
        if (empty($car->slug)) {
            $car->slug = $this->generateSlug($car->name);
        }
    }

    /**
     * Handle the Car "created" event.
     */
    public function created(Car $car): void
    {
        $car->update(['slug' => $this->generateSlug($car->name, $car->id)]);
        $this->clearFilterCache();
    }

    /**
     * Handle the Car "updated" event.
     */
    public function updated(Car $car): void
    {
        $this->clearFilterCache();
    }

    /**
     * Handle the Car "deleted" event.
     */
    public function deleted(Car $car): void
    {
        $this->clearFilterCache();
    }

    /**
     * Handle the Car "restored" event.
     */
    public function restored(Car $car): void
    {
        $this->clearFilterCache();
    }

    /**
     * Handle the Car "force deleted" event.
     */
    public function forceDeleted(Car $car): void
    {
        $this->clearFilterCache();
    }

    /**
     * Clear the filter cache when car data changes.
     */
    private function clearFilterCache(): void
    {
        Cache::forget('car_filter_data');
    }

    /**
     * Generate slug from name and optional ID.
     */
    private function generateSlug(string $name, ?int $id = null): string
    {
        $baseSlug = Str::slug($name);
        $hashid = $id ? Hashids::encode($id) : Hashids::encode(time().rand(1000, 9999));

        return $baseSlug.'-'.$hashid;
    }
}
