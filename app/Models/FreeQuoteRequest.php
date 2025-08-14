<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FreeQuoteRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'zip_code',
        'know_vehicle',
        'credit_score',
        'working_with_021_auto_leasing',
        'purchase_timeframe',
        'trading_current_vehicle',
        'additional_information',
        'car_id',
        'is_seen',
    ];

    protected $casts = [
        'know_vehicle' => 'boolean',
        'working_with_021_auto_leasing' => 'boolean',
        'trading_current_vehicle' => 'boolean',
        'is_seen' => 'boolean',
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
