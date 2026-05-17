<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'transaction_id',
        'amount',
        'commission',
        'buyer_premium',
        'total_amount',
        'status',
        'payment_method',
        'payment_details',
        'notes',
        'payer_id',
        'lot_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'commission' => 'decimal:2',
        'buyer_premium' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'payment_details' => 'array',
    ];

    /**
     * Get the payer who made this payment.
     */
    public function payer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'payer_id');
    }

    /**
     * Get the lot this payment is for.
     */
    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    /**
     * Get the auction this payment is for through the lot.
     */
    public function auction(): BelongsTo
    {
        return $this->lot->auction();
    }

    /**
     * Check if payment is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if payment is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if payment failed.
     */
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * Check if payment was refunded.
     */
    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }

    /**
     * Get the formatted total amount.
     */
    public function getFormattedTotalAmountAttribute(): string
    {
        return '$' . number_format($this->total_amount, 2);
    }

    /**
     * Get the formatted amount.
     */
    public function getFormattedAmountAttribute(): string
    {
        return '$' . number_format($this->amount, 2);
    }

    /**
     * Scope to get completed payments.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope to get pending payments.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get payments for a specific lot.
     */
    public function scopeForLot($query, $lotId)
    {
        return $query->where('lot_id', $lotId);
    }

    /**
     * Scope to get payments for a specific auction through lot.
     */
    public function scopeForAuction($query, $auctionId)
    {
        return $query->whereHas('lot', function ($q) use ($auctionId) {
            $q->whereHas('auction', function ($aq) use ($auctionId) {
                $aq->where('id', $auctionId);
            });
        });
    }

    /**
     * Scope to get payments by a specific payer.
     */
    public function scopeByPayer($query, $payerId)
    {
        return $query->where('payer_id', $payerId);
    }
}
