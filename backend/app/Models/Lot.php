<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Lot extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'lot_number',
        'title',
        'description',
        'estimated_low',
        'estimated_high',
        'starting_price',
        'reserve_price',
        'current_bid',
        'bid_increment',
        'status',
        'images',
        'provenance',
        'condition_report',
        'dimensions',
        'medium',
        'year_created',
        'artist',
        'consignor_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'estimated_low' => 'decimal:2',
        'estimated_high' => 'decimal:2',
        'starting_price' => 'decimal:2',
        'reserve_price' => 'decimal:2',
        'current_bid' => 'decimal:2',
        'bid_increment' => 'decimal:2',
        'images' => 'array',
        'provenance' => 'array',
    ];

    /**
     * Get the auction for this lot.
     */
    public function auction(): HasOne
    {
        return $this->hasOne(Auction::class);
    }

    /**
     * Get the consignor of this lot.
     */
    public function consignor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'consignor_id');
    }

    /**
     * Get the bids for this lot.
     */
    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class);
    }

    /**
     * Get the payments for this lot.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the winning bid for this lot.
     */
    public function getWinningBid()
    {
        return $this->bids()
            ->where('status', 'winning')
            ->first();
    }

    /**
     * Get the highest bid for this lot.
     */
    public function getHighestBid()
    {
        return $this->bids()
            ->where('status', 'active')
            ->orderBy('amount', 'desc')
            ->first();
    }

    /**
     * Check if lot has met reserve price.
     */
    public function hasMetReserve(): bool
    {
        if (!$this->reserve_price) {
            return true;
        }

        return $this->current_bid >= $this->reserve_price;
    }

    /**
     * Check if lot is sold.
     */
    public function isSold(): bool
    {
        return $this->status === 'sold';
    }

    /**
     * Check if lot is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active' && $this->auction->isActive();
    }

    /**
     * Get the total number of bids for this lot.
     */
    public function getTotalBidsCount(): int
    {
        return $this->bids()->count();
    }

    /**
     * Get the estimated price range as a string.
     */
    public function getEstimatedRangeAttribute(): string
    {
        if (!$this->estimated_low || !$this->estimated_high) {
            return 'Estimate on request';
        }

        return '$' . number_format($this->estimated_low) . ' - $' . number_format($this->estimated_high);
    }
}
