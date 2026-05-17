<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lot;
use App\Models\Auction;
use App\Models\User;
use App\Models\Category;

class LotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $consignors = User::role('consignor')->get();
        $categories = Category::all();

        $lots = [
            [
                'lot_number' => 'SPR-001',
                'title' => 'Abstract Expressionist Painting by John Smith',
                'description' => 'A stunning abstract expressionist painting featuring bold brushstrokes and vibrant colors. This piece represents the artist\'s exploration of emotion and movement through paint.',
                'estimated_low' => 5000.00,
                'estimated_high' => 8000.00,
                'starting_price' => 3000.00,
                'reserve_price' => 4000.00,
                'current_bid' => 3000.00,
                'bid_increment' => 200.00,
                'status' => 'pending',
                'images' => ['lot1_1.jpg', 'lot1_2.jpg', 'lot1_3.jpg'],
                'provenance' => [
                    'Private Collection, New York',
                    'Acquired directly from the artist, 2018',
                    'Exhibited at Modern Art Gallery, 2019'
                ],
                'condition_report' => 'Excellent condition. No visible damage or restoration.',
                'dimensions' => '24" x 36"',
                'medium' => 'Oil on canvas',
                'year_created' => '2018',
                'artist' => 'John Smith',
            ],
            [
                'lot_number' => 'SPR-002',
                'title' => 'Antique Victorian Mahogany Dining Table',
                'description' => 'Beautiful Victorian mahogany dining table with intricate carved details and extending leaves. Seats 8-12 people when fully extended.',
                'estimated_low' => 2000.00,
                'estimated_high' => 3500.00,
                'starting_price' => 1500.00,
                'reserve_price' => 2000.00,
                'current_bid' => 1500.00,
                'bid_increment' => 100.00,
                'status' => 'pending',
                'images' => ['lot2_1.jpg', 'lot2_2.jpg'],
                'provenance' => [
                    'Estate of Mrs. Elizabeth Hamilton',
                    'Purchased from Victorian Antiques, 1995',
                    'Family heirloom for three generations'
                ],
                'condition_report' => 'Very good condition with minor wear consistent with age.',
                'dimensions' => '72" x 42" x 30" (closed)',
                'medium' => 'Mahogany wood',
                'year_created' => '1880s',
                'artist' => 'Unknown',
            ],
            [
                'lot_number' => 'SPR-003',
                'title' => 'Diamond Engagement Ring, 2.5ct',
                'description' => 'Stunning diamond engagement ring featuring a 2.5-carat center stone with excellent cut, color, and clarity. Set in 18k white gold with diamond accents.',
                'estimated_low' => 15000.00,
                'estimated_high' => 25000.00,
                'starting_price' => 12000.00,
                'reserve_price' => 15000.00,
                'current_bid' => 12000.00,
                'bid_increment' => 500.00,
                'status' => 'pending',
                'images' => ['lot3_1.jpg', 'lot3_2.jpg'],
                'provenance' => [
                    'Private Collection',
                    'GIA certified diamond',
                    'Purchased from Tiffany & Co., 2015'
                ],
                'condition_report' => 'Excellent condition. Recently cleaned and inspected.',
                'dimensions' => 'Ring size 6.5',
                'medium' => '18k white gold, diamond',
                'year_created' => '2015',
                'artist' => 'Tiffany & Co.',
            ],
            [
                'lot_number' => 'SPR-004',
                'title' => 'Vintage Rolex Submariner Watch',
                'description' => 'Classic Rolex Submariner reference 5513 from the 1970s. Features the iconic black dial and bezel with original bracelet.',
                'estimated_low' => 8000.00,
                'estimated_high' => 12000.00,
                'starting_price' => 6000.00,
                'reserve_price' => 8000.00,
                'current_bid' => 6000.00,
                'bid_increment' => 300.00,
                'status' => 'pending',
                'images' => ['lot4_1.jpg', 'lot4_2.jpg'],
                'provenance' => [
                    'Private Collection',
                    'Original owner since 1975',
                    'Serviced by Rolex in 2020'
                ],
                'condition_report' => 'Very good condition with light patina on dial.',
                'dimensions' => '40mm case diameter',
                'medium' => 'Stainless steel, automatic movement',
                'year_created' => '1975',
                'artist' => 'Rolex',
            ],
            [
                'lot_number' => 'SPR-005',
                'title' => 'Contemporary Sculpture by Maria Garcia',
                'description' => 'Modern bronze sculpture exploring themes of human connection and movement. Limited edition of 10 pieces.',
                'estimated_low' => 3000.00,
                'estimated_high' => 5000.00,
                'starting_price' => 2000.00,
                'reserve_price' => 3000.00,
                'current_bid' => 2000.00,
                'bid_increment' => 150.00,
                'status' => 'pending',
                'images' => ['lot5_1.jpg', 'lot5_2.jpg'],
                'provenance' => [
                    'Artist\'s studio',
                    'Limited edition #3/10',
                    'Signed and numbered by artist'
                ],
                'condition_report' => 'Perfect condition. No damage or wear.',
                'dimensions' => '18" x 12" x 8"',
                'medium' => 'Bronze',
                'year_created' => '2020',
                'artist' => 'Maria Garcia',
            ],
        ];

        foreach ($lots as $index => $lotData) {
            $consignor = $consignors->random();
            
            $lot = Lot::create([
                ...$lotData,
                'consignor_id' => $consignor->id,
            ]);
        }

        // Create additional random lots
        for ($i = 6; $i <= 50; $i++) {
            $consignor = $consignors->random();
            $category = $categories->random();

            Lot::create([
                'lot_number' => 'LOT-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'title' => fake()->sentence(4),
                'description' => fake()->paragraph(3),
                'estimated_low' => fake()->randomFloat(2, 100, 5000),
                'estimated_high' => fake()->randomFloat(2, 5000, 15000),
                'starting_price' => fake()->randomFloat(2, 50, 2000),
                'reserve_price' => fake()->randomFloat(2, 200, 3000),
                'current_bid' => fake()->randomFloat(2, 50, 2000),
                'bid_increment' => fake()->randomFloat(2, 10, 100),
                'status' => fake()->randomElement(['pending', 'active', 'sold']),
                'images' => [fake()->imageUrl(), fake()->imageUrl()],
                'provenance' => [fake()->sentence(), fake()->sentence()],
                'condition_report' => fake()->paragraph(),
                'dimensions' => fake()->randomElement(['12" x 16"', '24" x 36"', '18" x 24"']),
                'medium' => fake()->randomElement(['Oil on canvas', 'Watercolor', 'Acrylic', 'Bronze', 'Marble']),
                'year_created' => fake()->year(),
                'artist' => fake()->name(),
                'consignor_id' => $consignor->id,
            ]);
        }
    }
}
