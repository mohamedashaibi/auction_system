<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'bidding_number',
        'phone',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'date_of_birth',
        'status',
        'registration_status',
        'registration_notes',
        'registered_by',
        'registered_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'date_of_birth' => 'date',
        'registered_at' => 'datetime',
    ];


    /**
     * Get the auctions created by this user.
     */
    public function createdAuctions()
    {
        return $this->hasMany(Auction::class, 'created_by');
    }

    /**
     * Get the lots consigned by this user.
     */
    public function consignedLots()
    {
        return $this->hasMany(Lot::class, 'consignor_id');
    }

    /**
     * Get the bids made by this user.
     */
    public function bids()
    {
        return $this->hasMany(Bid::class, 'bidder_id');
    }

    /**
     * Get the payments made by this user.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class, 'payer_id');
    }

    /**
     * Check if user is an admin.
     */
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is an auctioneer.
     */
    public function isAuctioneer()
    {
        return $this->hasRole('auctioneer');
    }

    /**
     * Check if user is a bidder.
     */
    public function isBidder()
    {
        return $this->hasRole('bidder');
    }

    /**
     * Check if user is a consignor.
     */
    public function isConsignor()
    {
        return $this->hasRole('consignor');
    }

    /**
     * Get the departments this user belongs to.
     */
    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(Department::class, 'user_departments')
                    ->withPivot(['position', 'is_primary', 'assigned_at'])
                    ->withTimestamps();
    }

    /**
     * Get the primary department of this user.
     */
    public function primaryDepartment(): BelongsToMany
    {
        return $this->departments()->wherePivot('is_primary', true);
    }

    /**
     * Get the user who registered this user.
     */
    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    /**
     * Get users registered by this user.
     */
    public function registeredUsers()
    {
        return $this->hasMany(User::class, 'registered_by');
    }

    /**
     * Check if user belongs to a specific department.
     */
    public function belongsToDepartment($departmentCode): bool
    {
        return $this->departments()->where('code', $departmentCode)->exists();
    }

    /**
     * Check if user is approved for registration.
     */
    public function isApproved(): bool
    {
        return $this->registration_status === 'approved';
    }

    /**
     * Check if user is pending registration approval.
     */
    public function isPendingApproval(): bool
    {
        return $this->registration_status === 'pending';
    }

    /**
     * Check if user has a bidding number.
     */
    public function hasBiddingNumber(): bool
    {
        return !is_null($this->bidding_number);
    }

    /**
     * Generate a bidding number for the user.
     */
    public function generateBiddingNumber(): string
    {
        $prefix = 'BN';
        $year = date('Y');
        $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        return $prefix . $year . $random;
    }

}
