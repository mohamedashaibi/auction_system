<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lot;
use Illuminate\Auth\Access\HandlesAuthorization;

class LotPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any lots.
     */
    public function viewAny(User $user)
    {
        return true; // Anyone can view lots
    }

    /**
     * Determine whether the user can view the lot.
     */
    public function view(User $user, Lot $lot)
    {
        return true; // Anyone can view individual lots
    }

    /**
     * Determine whether the user can create lots.
     */
    public function create(User $user)
    {
        return $user->hasRole(['admin', 'auctioneer', 'consignor']);
    }

    /**
     * Determine whether the user can update the lot.
     */
    public function update(User $user, Lot $lot)
    {
        return $user->hasRole(['admin', 'auctioneer']) || 
               ($user->hasRole('consignor') && $lot->consignor_id === $user->id);
    }

    /**
     * Determine whether the user can delete the lot.
     */
    public function delete(User $user, Lot $lot)
    {
        return $user->hasRole(['admin', 'auctioneer']) || 
               ($user->hasRole('consignor') && $lot->consignor_id === $user->id);
    }

    /**
     * Determine whether the user can activate the lot.
     */
    public function activate(User $user, Lot $lot)
    {
        return $user->hasRole(['admin', 'auctioneer']);
    }

    /**
     * Determine whether the user can mark the lot as sold.
     */
    public function markSold(User $user, Lot $lot)
    {
        return $user->hasRole(['admin', 'auctioneer']);
    }

    /**
     * Determine whether the user can withdraw the lot.
     */
    public function withdraw(User $user, Lot $lot)
    {
        return $user->hasRole(['admin', 'auctioneer']) || 
               ($user->hasRole('consignor') && $lot->consignor_id === $user->id);
    }
}
