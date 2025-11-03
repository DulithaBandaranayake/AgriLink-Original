<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'rating',
        'comment',
        'seller_response',
        'seller_responded_at',
    ];

    protected $casts = [
        'rating' => 'integer',
        'seller_responded_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Accessors
    public function getStarsAttribute()
    {
        return str_repeat('⭐', $this->rating);
    }

    // Scopes
    public function scopeHighRated($query, $minRating = 4)
    {
        return $query->where('rating', '>=', $minRating);
    }

    public function scopeForProduct($query, $productId)
    {
        return $query->whereHas('order.product', function($q) use ($productId) {
            $q->where('id', $productId);
        });
    }

    // Business Logic
    public function isPositive()
    {
        return $this->rating >= 4;
    }
}