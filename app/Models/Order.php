<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'buyer_id',
        'product_id',
        'quantity',
        'original_price_per_unit',
        'negotiated_price_per_unit',
        'total_amount',
        'status',
        'confirmed_at',
        'shipped_at',
        'delivered_at',
        'tracking_number',
        'shipping_label_path',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'original_price_per_unit' => 'decimal:2',
        'negotiated_price_per_unit' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    // Relationships
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // Accessors
    public function getFinalPricePerUnitAttribute()
    {
        return $this->negotiated_price_per_unit ?? $this->original_price_per_unit;
    }

    public function getSellerAttribute()
    {
        return $this->product->user;
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeByBuyer($query, $buyerId)
    {
        return $query->where('buyer_id', $buyerId);
    }

    public function scopeBySeller($query, $sellerId)
    {
        return $query->whereHas('product', function($q) use ($sellerId) {
            $q->where('user_id', $sellerId);
        });
    }

    // Business Logic
    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'negotiating', 'confirmed']);
    }

    public function canBeReviewed()
    {
        return $this->status === 'delivered' && !$this->review;
    }

    public function updateStatus($newStatus)
    {
        $this->status = $newStatus;
        $this->save();

        // Create notification for relevant users
        $this->createStatusNotification($newStatus);
    }

    private function createStatusNotification($status)
    {
        $statusMessages = [
            'confirmed' => 'Your order has been confirmed by the seller.',
            'shipped' => 'Your order has been shipped.',
            'delivered' => 'Your order has been delivered.',
            'cancelled' => 'Your order has been cancelled.',
        ];

        if (isset($statusMessages[$status])) {
            Notification::create([
                'user_id' => $this->buyer_id,
                'title' => 'Order Update',
                'message' => $statusMessages[$status],
                'type' => 'info',
            ]);
        }
    }
}