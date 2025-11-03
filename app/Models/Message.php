<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'sender_id',
        'message_text',
        'proposed_price',
        'is_read',
    ];

    protected $casts = [
        'proposed_price' => 'decimal:2',
        'is_read' => 'boolean',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeForOrder($query, $orderId)
    {
        return $query->where('order_id', $orderId);
    }

    public function scopeWithPriceNegotiation($query)
    {
        return $query->whereNotNull('proposed_price');
    }

    // Business Logic
    public function markAsRead()
    {
        $this->is_read = true;
        $this->save();
    }

    public function isPriceProposal()
    {
        return !is_null($this->proposed_price);
    }

    /**
     * Return the proposed price interpreted as per-unit and the total for the order quantity.
     */
    public function getProposedTotalAttribute()
    {
        if (! $this->proposed_price) return null;
        $qty = $this->order ? ($this->order->quantity ?? 1) : 1;
        return (float) round(((float) $this->proposed_price) * (float) $qty, 2);
    }

    public function getProposedPricePerUnitAttribute()
    {
        return $this->proposed_price !== null ? (float) round((float) $this->proposed_price, 2) : null;
    }
}