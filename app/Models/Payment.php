<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'amount',
        'stripe_payment_intent_id',
        'status',
        'currency',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Scopes
    public function scopeSuccessful($query)
    {
        // qualify column to avoid ambiguity when joining orders
        return $query->where('payments.status', 'succeeded');
    }

    public function scopePending($query)
    {
        return $query->where('payments.status', 'pending');
    }

    // Helper Methods
    public function isSuccessful()
    {
        return $this->status === 'succeeded';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isFailed()
    {
        return $this->status === 'failed';
    }
}