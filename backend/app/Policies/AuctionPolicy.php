<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Auction;
use Illuminate\Auth\Access\HandlesAuthorization;

class AuctionPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any auctions.
     */
    public function viewAny(User $user)
    {
        return true; // Anyone can view auctions
    }

    /**
     * Determine whether the user can view the auction.
     */
    public function view(User $user, Auction $auction)
    {
        return true; // Anyone can view individual auctions
    }

    /**
     * Determine whether the user can create auctions.
     */
    public function create(User $user)
    {
        return $user->hasRole(['admin', 'auctioneer']);
    }

    /**
     * Determine whether the user can update the auction.
     */
    public function update(User $user, Auction $auction)
    {
        return $user->hasRole(['admin', 'auctioneer']) || 
               ($user->hasRole('auctioneer') && $auction->created_by === $user->id);
    }

    /**
     * Determine whether the user can delete the auction.
     */
    public function delete(User $user, Auction $auction)
    {
        return $user->hasRole('admin') || 
               ($user->hasRole('auctioneer') && $auction->created_by === $user->id);
    }

    /**
     * Determine whether the user can start the auction.
     */
    public function start(User $user, Auction $auction)
    {
        return $user->hasRole(['admin', 'auctioneer']) && 
               $auction->created_by === $user->id;
    }

    /**
     * Determine whether the user can pause the auction.
     */
    public function pause(User $user, Auction $auction)
    {
        return $user->hasRole(['admin', 'auctioneer']) && 
               $auction->created_by === $user->id;
    }

    /**
     * Determine whether the user can complete the auction.
     */
    public function complete(User $user, Auction $auction)
    {
        return $user->hasRole(['admin', 'auctioneer']) && 
               $auction->created_by === $user->id;
    }
}
