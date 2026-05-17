<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Auction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'starting_price',
        'reserve_price',
        'current_bid',
        'bid_increment',
        'start_time',
        'end_time',
        'status',
        'type',
        'location',
        'images',
        'category',
        'terms_conditions',
        'created_by',
        'lot_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'starting_price' => 'decimal:2',
        'reserve_price' => 'decimal:2',
        'current_bid' => 'decimal:2',
        'bid_increment' => 'decimal:2',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'images' => 'array',
    ];

    /**
     * Get the user who created this auction.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the lot for this auction.
     */
    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    /**
     * Get the bids for this auction through the lot.
     */
    public function bids(): HasMany
    {
        return $this->hasManyThrough(Bid::class, Lot::class);
    }

    /**
     * Get the payments for this auction through the lot.
     */
    public function payments(): HasMany
    {
        return $this->hasManyThrough(Payment::class, Lot::class);
    }

    /**
     * Check if auction is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active' && 
               $this->start_time <= now() && 
               $this->end_time >= now();
    }

    /**
     * Check if auction has ended.
     */
    public function hasEnded(): bool
    {
        return $this->end_time < now();
    }

    /**
     * Get the highest bid for this auction.
     */
    public function getHighestBid()
    {
        return $this->bids()
            ->where('status', 'active')
            ->orderBy('amount', 'desc')
            ->first();
    }

    /**
     * Get the total number of bids for this auction.
     */
    public function getTotalBidsCount(): int
    {
        return $this->bids()->count();
    }

    /**
     * Check if auction has a lot.
     */
    public function hasLot(): bool
    {
        return $this->lot_id !== null;
    }
}
