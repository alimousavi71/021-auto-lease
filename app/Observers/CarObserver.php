<?php

namespace App\Observers;

use App\Models\Car;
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
