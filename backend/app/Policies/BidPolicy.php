<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Bid;
use Illuminate\Auth\Access\HandlesAuthorization;

class BidPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any bids.
     */
    public function viewAny(User $user)
    {
        return $user->hasRole(['admin', 'auctioneer', 'bidder']);
    }

    /**
     * Determine whether the user can view the bid.
     */
    public function view(User $user, Bid $bid)
    {
        return $user->hasRole(['admin', 'auctioneer']) || 
               $bid->bidder_id === $user->id;
    }

    /**
     * Determine whether the user can create bids.
     */
    public function create(User $user)
    {
        return $user->hasRole(['admin', 'auctioneer', 'bidder']);
    }

    /**
     * Determine whether the user can update the bid.
     */
    public function update(User $user, Bid $bid)
    {
        return $user->hasRole(['admin', 'auctioneer']) || 
               $bid->bidder_id === $user->id;
    }

    /**
     * Determine whether the user can delete the bid.
     */
    public function delete(User $user, Bid $bid)
    {
        return $user->hasRole(['admin', 'auctioneer']) || 
               $bid->bidder_id === $user->id;
    }

    /**
     * Determine whether the user can cancel the bid.
     */
    public function cancel(User $user, Bid $bid)
    {
        return $user->hasRole(['admin', 'auctioneer']) || 
               $bid->bidder_id === $user->id;
    }
}
