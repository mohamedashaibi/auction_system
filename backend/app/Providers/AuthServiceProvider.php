<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Auction;
use App\Models\Lot;
use App\Models\Bid;
use App\Models\Payment;
use App\Models\Category;
use App\Policies\AuctionPolicy;
use App\Policies\LotPolicy;
use App\Policies\BidPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\CategoryPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Auction::class => AuctionPolicy::class,
        Lot::class => LotPolicy::class,
        Bid::class => BidPolicy::class,
        Payment::class => PaymentPolicy::class,
        Category::class => CategoryPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        //
    }
}
