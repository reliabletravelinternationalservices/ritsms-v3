<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'display_name' => 'Developer Account',
            'role' => 'admin',
            'status' => 'active',
            'email' => 'reliabletravelinfo@gmail.com',
            'status' => 'active',
            'password' => bcrypt('reliable@password'),
            'email_verified_at' => now(),
        ]);
    }
}
