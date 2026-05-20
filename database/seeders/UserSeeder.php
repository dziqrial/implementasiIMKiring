<?php

namespace Database\Seeders;

use App\Models\LoyaltyCard;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // -----------------------------------------------------------------
        // Admin user
        // -----------------------------------------------------------------
        User::firstOrCreate(
            ['email' => 'admin@beanbelt.com'],
            [
                'name'        => 'Admin',
                'email'       => 'admin@beanbelt.com',
                'password'    => Hash::make('password'),
                'is_admin'    => true,
                'bean_points' => 0,
            ]
        );

        // -----------------------------------------------------------------
        // Demo / guest user
        // -----------------------------------------------------------------
        $demoUser = User::firstOrCreate(
            ['email' => 'user@beanbelt.com'],
            [
                'name'        => 'John Doe',
                'email'       => 'user@beanbelt.com',
                'password'    => Hash::make('password'),
                'is_admin'    => false,
                'bean_points' => 3,
            ]
        );

        // Create or synchronise the loyalty card for the demo user.
        LoyaltyCard::firstOrCreate(
            ['user_id' => $demoUser->id],
            [
                'total_beans'         => 3,
                'free_drinks_claimed' => 0,
            ]
        );
    }
}
