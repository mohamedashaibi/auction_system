<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Payment;
use Illuminate\Auth\Access\HandlesAuthorization;

class PaymentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any payments.
     */
    public function viewAny(User $user)
    {
        return $user->hasRole(['admin', 'auctioneer', 'bidder']);
    }

    /**
     * Determine whether the user can view the payment.
     */
    public function view(User $user, Payment $payment)
    {
        return $user->hasRole(['admin', 'auctioneer']) || 
               $payment->payer_id === $user->id;
    }

    /**
     * Determine whether the user can create payments.
     */
    public function create(User $user)
    {
        return $user->hasRole(['admin', 'auctioneer', 'bidder']);
    }

    /**
     * Determine whether the user can update the payment.
     */
    public function update(User $user, Payment $payment)
    {
        return $user->hasRole(['admin', 'auctioneer']) || 
               $payment->payer_id === $user->id;
    }

    /**
     * Determine whether the user can delete the payment.
     */
    public function delete(User $user, Payment $payment)
    {
        return $user->hasRole(['admin', 'auctioneer']);
    }

    /**
     * Determine whether the user can process the payment.
     */
    public function process(User $user, Payment $payment)
    {
        return $user->hasRole(['admin', 'auctioneer']);
    }

    /**
     * Determine whether the user can complete the payment.
     */
    public function complete(User $user, Payment $payment)
    {
        return $user->hasRole(['admin', 'auctioneer']);
    }

    /**
     * Determine whether the user can mark the payment as failed.
     */
    public function fail(User $user, Payment $payment)
    {
        return $user->hasRole(['admin', 'auctioneer']);
    }

    /**
     * Determine whether the user can refund the payment.
     */
    public function refund(User $user, Payment $payment)
    {
        return $user->hasRole(['admin', 'auctioneer']);
    }
}
