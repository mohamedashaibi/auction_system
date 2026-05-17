<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bid extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'amount',
        'type',
        'status',
        'bid_time',
        'notes',
        'bidder_id',
        'lot_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'bid_time' => 'datetime',
    ];

    /**
     * Get the bidder who made this bid.
     */
    public function bidder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bidder_id');
    }

    /**
     * Get the lot this bid is for.
     */
    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    /**
     * Get the auction this bid is for through the lot.
     */
    public function auction(): BelongsTo
    {
        return $this->lot->auction();
    }

    /**
     * Check if this is the winning bid.
     */
    public function isWinning(): bool
    {
        return $this->status === 'winning';
    }

    /**
     * Check if this bid is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if this bid has been outbid.
     */
    public function isOutbid(): bool
    {
        return $this->status === 'outbid';
    }

    /**
     * Get the formatted amount.
     */
    public function getFormattedAmountAttribute(): string
    {
        return '$' . number_format($this->amount, 2);
    }

    /**
     * Scope to get active bids.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to get winning bids.
     */
    public function scopeWinning($query)
    {
        return $query->where('status', 'winning');
    }

    /**
     * Scope to get bids for a specific lot.
     */
    public function scopeForLot($query, $lotId)
    {
        return $query->where('lot_id', $lotId);
    }

    /**
     * Scope to get bids for a specific auction through lot.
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
     * Scope to get bids by a specific bidder.
     */
    public function scopeByBidder($query, $bidderId)
    {
        return $query->where('bidder_id', $bidderId);
    }
}
