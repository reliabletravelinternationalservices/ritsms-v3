<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DestinationSeeder extends Seeder
{
    /**
     * Parent => Child destinations
     */
    private array $destinations = [
        // ASIA
        'Philippines' => [
            'Palawan',
            'Boracay',
            'Cebu',
            'Bohol',
            'Siargao',
            'Batanes',
            'Banaue',
            'Baguio',
            'Davao',
            'Iloilo',
            'Coron',
            'El Nido',
            'Puerto Princesa',
            'Manila',
        ],

        'Japan' => [
            'Tokyo',
            'Osaka',
            'Kyoto',
            'Hokkaido',
            'Sapporo',
            'Nagoya',
            'Fukuoka',
            'Hiroshima',
            'Okinawa',
            'Nara',
            'Yokohama',
            'Mount Fuji',
        ],

        'South Korea' => [
            'Seoul',
            'Busan',
            'Jeju Island',
            'Incheon',
            'Gangwon',
            'Gyeongju',
            'Daegu',
        ],

        'China' => [
            'Beijing',
            'Shanghai',
            'Guangzhou',
            'Shenzhen',
            'Chengdu',
            'Chongqing',
            'Zhangjiajie',
            'Hangzhou',
            'Xi\'an',
            'Guilin',
        ],

        'Hong Kong' => [
            'Hong Kong Island',
            'Kowloon',
            'Lantau Island',
            'New Territories',
        ],

        'Macau' => [
            'Macau Peninsula',
            'Taipa',
            'Coloane',
        ],

        'Taiwan' => [
            'Taipei',
            'Taichung',
            'Kaohsiung',
            'Tainan',
            'Hualien',
            'Jiufen',
        ],

        'Thailand' => [
            'Bangkok',
            'Phuket',
            'Chiang Mai',
            'Pattaya',
            'Krabi',
            'Koh Samui',
            'Chiang Rai',
        ],

        'Singapore' => [
            'Sentosa',
            'Marina Bay',
            'Orchard Road',
            'Changi',
        ],

        'Malaysia' => [
            'Kuala Lumpur',
            'Penang',
            'Langkawi',
            'Malacca',
            'Sabah',
            'Sarawak',
            'Genting Highlands',
        ],

        'Vietnam' => [
            'Hanoi',
            'Ho Chi Minh City',
            'Da Nang',
            'Hoi An',
            'Ha Long Bay',
            'Nha Trang',
            'Sapa',
            'Phu Quoc',
        ],

        'Indonesia' => [
            'Bali',
            'Jakarta',
            'Yogyakarta',
            'Lombok',
            'Komodo Island',
            'Bandung',
        ],

        'Cambodia' => [
            'Siem Reap',
            'Phnom Penh',
            'Sihanoukville',
        ],

        'India' => [
            'New Delhi',
            'Mumbai',
            'Agra',
            'Jaipur',
            'Goa',
            'Kerala',
            'Varanasi',
        ],

        'Nepal' => [
            'Kathmandu',
            'Pokhara',
            'Everest Region',
        ],

        'Sri Lanka' => [
            'Colombo',
            'Kandy',
            'Galle',
            'Ella',
            'Sigiriya',
        ],

        // MIDDLE EAST
        'United Arab Emirates' => [
            'Dubai',
            'Abu Dhabi',
            'Sharjah',
            'Ras Al Khaimah',
        ],

        'Turkey' => [
            'Istanbul',
            'Cappadocia',
            'Antalya',
            'Pamukkale',
            'Izmir',
        ],

        // EUROPE
        'France' => [
            'Paris',
            'Nice',
            'Lyon',
            'Marseille',
            'Bordeaux',
            'Strasbourg',
        ],

        'Italy' => [
            'Rome',
            'Venice',
            'Florence',
            'Milan',
            'Amalfi Coast',
            'Pisa',
        ],

        'Switzerland' => [
            'Zurich',
            'Geneva',
            'Lucerne',
            'Interlaken',
            'Zermatt',
        ],

        'United Kingdom' => [
            'London',
            'Edinburgh',
            'Manchester',
            'Liverpool',
            'Oxford',
            'Cambridge',
        ],

        'Spain' => [
            'Barcelona',
            'Madrid',
            'Seville',
            'Valencia',
            'Granada',
        ],

        'Germany' => [
            'Berlin',
            'Munich',
            'Frankfurt',
            'Hamburg',
            'Cologne',
        ],

        'Netherlands' => [
            'Amsterdam',
            'Rotterdam',
            'The Hague',
            'Utrecht',
        ],

        'Greece' => [
            'Athens',
            'Santorini',
            'Mykonos',
            'Crete',
        ],

        // NORTH AMERICA
        'United States' => [
            'New York',
            'Los Angeles',
            'Las Vegas',
            'San Francisco',
            'Hawaii',
            'Orlando',
            'Miami',
            'Honolulu',
        ],

        'Canada' => [
            'Toronto',
            'Vancouver',
            'Montreal',
            'Banff',
            'Calgary',
            'Quebec City',
        ],

        'Mexico' => [
            'Cancun',
            'Mexico City',
            'Playa del Carmen',
            'Tulum',
        ],

        // OCEANIA
        'Australia' => [
            'Sydney',
            'Melbourne',
            'Brisbane',
            'Perth',
            'Gold Coast',
            'Cairns',
            'Great Barrier Reef',
        ],

        'New Zealand' => [
            'Auckland',
            'Queenstown',
            'Wellington',
            'Christchurch',
            'Rotorua',
        ],

        // AFRICA
        'Egypt' => [
            'Cairo',
            'Luxor',
            'Aswan',
            'Sharm El Sheikh',
        ],

        'South Africa' => [
            'Cape Town',
            'Johannesburg',
            'Durban',
            'Kruger National Park',
        ],

        'Morocco' => [
            'Marrakech',
            'Casablanca',
            'Fes',
            'Chefchaouen',
        ],

        // SOUTH AMERICA
        'Brazil' => [
            'Rio de Janeiro',
            'Sao Paulo',
            'Iguazu Falls',
            'Salvador',
        ],

        'Peru' => [
            'Lima',
            'Cusco',
            'Machu Picchu',
            'Arequipa',
        ],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            foreach ($this->destinations as $parentName => $children) {
                $parent = $this->saveDestination($parentName);

                foreach ($children as $childName) {
                    $this->saveDestination($childName, $parent->id);
                }
            }
        });
    }

    private function saveDestination(
        string $name,
        ?int $parentId = null
    ): Destination {
        $destination = Destination::firstOrNew([
            'name' => $name,
            'parent_id' => $parentId,
        ]);

        if (! $destination->exists) {
            $destination->slug = generateSlug(
                $name,
                Destination::class
            );
        }

        $destination->save();

        return $destination;
    }
}
