<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Forecast extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'demand_index',
        'weather_data',
        'prediction_date',
    ];

    protected $casts = [
        'demand_index' => 'float',
        'weather_data' => 'array',
        'prediction_date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Scopes
    public function scopeRecent($query)
    {
        return $query->orderBy('prediction_date', 'desc');
    }

    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    // Helper Methods
    public function getDemandLevelAttribute()
    {
        if ($this->demand_index >= 0.8) return 'high';
        if ($this->demand_index >= 0.5) return 'medium';
        return 'low';
    }

    public function getWeatherSummaryAttribute()
    {
        $weather = $this->weather_data;
        return $weather['summary'] ?? 'No weather data';
    }
}