<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'category',
        'price_per_unit',
        'stock_quantity',
        'unit',
        'location',
        'is_available',
        'image_path',
    ];

    protected $casts = [
        'price_per_unit' => 'float',
        'stock_quantity' => 'float',
        'is_available' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function forecasts()
    {
        return $this->hasMany(Forecast::class);
    }

    public function categoryInfo()
    {
        return $this->belongsTo(ProductCategory::class, 'category', 'name');
    }

    // Accessors
    public function getFormattedPriceAttribute()
    {
        $price = $this->price_per_unit !== null ? (float) $this->price_per_unit : 0.0;
        return 'LKR ' . number_format($price, 2);
    }

    public function getFormattedStockAttribute()
    {
        $stock = $this->stock_quantity !== null ? (float) $this->stock_quantity : 0.0;
        $unit = $this->unit ?? '';
        return number_format($stock, 2) . ' ' . $unit;
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('location', 'like', "%{$search}%");
        });
    }

    // Business Logic
    public function reduceStock($quantity)
    {
        $current = $this->stock_quantity !== null ? (float) $this->stock_quantity : 0.0;
        $current -= (float) $quantity;
        $this->stock_quantity = $current;
        if ($current <= 0) {
            $this->is_available = false;
        }
        $this->save();
    }

    public function increaseStock($quantity)
    {
        $current = $this->stock_quantity !== null ? (float) $this->stock_quantity : 0.0;
        $current += (float) $quantity;
        $this->stock_quantity = $current;
        if ($current > 0) {
            $this->is_available = true;
        }
        $this->save();
    }
}