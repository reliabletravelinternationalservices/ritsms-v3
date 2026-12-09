<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $badges = [
            // Marketing & Popularity
            [
                'name' => 'Best Seller',
                'color' => '#16A34A',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Trending',
                'color' => '#EA580C',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Recommended',
                'color' => '#2563EB',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Popular',
                'color' => '#7C3AED',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Featured',
                'color' => '#D4A017',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'New Arrival',
                'color' => '#0891B2',
                'text_color' => '#FFFFFF',
            ],

            // Promotions & Discounts
            [
                'name' => 'Limited Offer',
                'color' => '#DC2626',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Special Offer',
                'color' => '#DB2777',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Early Bird',
                'color' => '#CA8A04',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Exclusive Deal',
                'color' => '#9333EA',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Seasonal Promo',
                'color' => '#EA580C',
                'text_color' => '#FFFFFF',
            ],

            // Audience & Eligibility
            [
                'name' => 'For Foreigners Only',
                'color' => '#0369A1',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'For Filipinos Only',
                'color' => '#0F766E',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Family Friendly',
                'color' => '#16A34A',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Couples',
                'color' => '#DB2777',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Group Friendly',
                'color' => '#7C3AED',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Solo Traveler',
                'color' => '#0891B2',
                'text_color' => '#FFFFFF',
            ],

            // Travel Experience
            [
                'name' => 'Adventure',
                'color' => '#B45309',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Relaxation',
                'color' => '#0D9488',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Cultural Experience',
                'color' => '#9333EA',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Luxury',
                'color' => '#A16207',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Budget Friendly',
                'color' => '#15803D',
                'text_color' => '#FFFFFF',
            ],

            // Booking & Availability
            [
                'name' => 'Instant Confirmation',
                'color' => '#15803D',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Limited Slots',
                'color' => '#DC2626',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Pre-Booking Required',
                'color' => '#475569',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'Flexible Dates',
                'color' => '#0284C7',
                'text_color' => '#FFFFFF',
            ],
            [
                'name' => 'All-Inclusive',
                'color' => '#0F766E',
                'text_color' => '#FFFFFF',
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(
                ['slug' => Str::slug($badge['name'])],
                [
                    ...$badge,
                    'slug' => Str::slug($badge['name']),
                ],
            );
        }
    }
}
