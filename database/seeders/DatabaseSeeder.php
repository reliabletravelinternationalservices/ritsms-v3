<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            UserSeeder::class,
            DestinationSeeder::class,
            BadgeSeeder::class,
            CountrySeeder::class,
            TourSeeder::class,
            ClientSeeder::class,
            // PackageSeeder::class,
            // PackageGroupSeeder::class,
            // PackageGroupItemSeeder::class,
            SettingSeeder::class,
            ConversationSeeder::class,
            MessageSeeder::class,
            // PackageScheduleSeeder::class,
            // DestinationLocationSeeder::class
        ]);
    }
}
