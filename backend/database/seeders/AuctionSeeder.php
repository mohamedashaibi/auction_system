<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Auction;
use App\Models\User;
use Carbon\Carbon;

class AuctionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $auctioneer = User::where('email', 'auctioneer@auctionhouse.com')->first();
        $admin = User::where('email', 'admin@auctionhouse.com')->first();

        $auctions = [
            [
                'title' => 'Abstract Expressionist Painting by John Smith',
                'description' => 'A stunning abstract expressionist painting featuring bold brushstrokes and vibrant colors. This piece represents the artist\'s exploration of emotion and movement through paint.',
                'starting_price' => 3000.00,
                'reserve_price' => 4000.00,
                'current_bid' => 3000.00,
                'bid_increment' => 200.00,
                'start_time' => Carbon::now()->addDays(7),
                'end_time' => Carbon::now()->addDays(7)->addHours(4),
                'status' => 'draft',
                'type' => 'online',
                'location' => 'Online Auction House',
                'images' => ['auction1.jpg', 'auction1_2.jpg'],
                'category' => 'Fine Art',
                'terms_conditions' => 'All sales are final. Payment due within 7 days of auction close.',
                'created_by' => $auctioneer->id,
            ],
            [
                'title' => 'Antique Victorian Mahogany Dining Table',
                'description' => 'Beautiful Victorian mahogany dining table with intricate carved details and extending leaves. Seats 8-12 people when fully extended.',
                'starting_price' => 1500.00,
                'reserve_price' => 2000.00,
                'current_bid' => 1500.00,
                'bid_increment' => 100.00,
                'start_time' => Carbon::now()->addDays(14),
                'end_time' => Carbon::now()->addDays(14)->addHours(6),
                'status' => 'draft',
                'type' => 'live',
                'location' => 'Auction House Gallery, 123 Main St, New York',
                'images' => ['auction2.jpg', 'auction2_2.jpg'],
                'category' => 'Antiques',
                'terms_conditions' => 'Live auction with online bidding available. Preview available 2 days prior.',
                'created_by' => $auctioneer->id,
            ],
            [
                'title' => 'Diamond Engagement Ring, 2.5ct',
                'description' => 'Stunning diamond engagement ring featuring a 2.5-carat center stone with excellent cut, color, and clarity. Set in 18k white gold with diamond accents.',
                'starting_price' => 12000.00,
                'reserve_price' => 15000.00,
                'current_bid' => 12000.00,
                'bid_increment' => 500.00,
                'start_time' => Carbon::now()->addDays(21),
                'end_time' => Carbon::now()->addDays(21)->addHours(3),
                'status' => 'draft',
                'type' => 'online',
                'location' => 'Online Auction House',
                'images' => ['auction3.jpg', 'auction3_2.jpg'],
                'category' => 'Jewelry',
                'terms_conditions' => 'All jewelry comes with certificates of authenticity. Insurance recommended.',
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Contemporary Sculpture by Maria Garcia',
                'description' => 'Modern bronze sculpture exploring themes of human connection and movement. Limited edition of 10 pieces.',
                'starting_price' => 2000.00,
                'reserve_price' => 3000.00,
                'current_bid' => 2000.00,
                'bid_increment' => 150.00,
                'start_time' => Carbon::now()->addDays(28),
                'end_time' => Carbon::now()->addDays(28)->addHours(5),
                'status' => 'draft',
                'type' => 'online',
                'location' => 'Online Auction House',
                'images' => ['auction4.jpg', 'auction4_2.jpg'],
                'category' => 'Contemporary Art',
                'terms_conditions' => 'Artist information and provenance available upon request.',
                'created_by' => $auctioneer->id,
            ],
            [
                'title' => 'Vintage Rolex Submariner Watch',
                'description' => 'Classic Rolex Submariner reference 5513 from the 1970s. Features the iconic black dial and bezel with original bracelet.',
                'starting_price' => 6000.00,
                'reserve_price' => 8000.00,
                'current_bid' => 6000.00,
                'bid_increment' => 300.00,
                'start_time' => Carbon::now()->addDays(35),
                'end_time' => Carbon::now()->addDays(35)->addHours(8),
                'status' => 'draft',
                'type' => 'sealed_bid',
                'location' => 'Auction House Gallery, 123 Main St, New York',
                'images' => ['auction5.jpg', 'auction5_2.jpg'],
                'category' => 'Watches',
                'terms_conditions' => 'Sealed bid auction. Bids must be submitted by auction close time.',
                'created_by' => $auctioneer->id,
            ],
        ];

        foreach ($auctions as $index => $auctionData) {
            // Get the corresponding lot (first 5 lots correspond to the 5 auctions)
            $lot = Lot::skip($index)->first();
            
            if ($lot) {
                $auctionData['lot_id'] = $lot->id;
            }
            
            Auction::create($auctionData);
        }
    }
}
