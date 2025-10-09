<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DeveloperUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create developer user if it doesn't exist
        $developer = User::where('email', 'developer@portofolio.com')->first();

        if (!$developer) {
            User::create([
                'name' => 'Developer Admin',
                'email' => 'developer@portofolio.com',
                'password' => Hash::make('password123'),
                'bio' => 'Portfolio Administrator and Developer',
                'phone' => '+62 812-3456-7890',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->command->info('Developer user created successfully!');
        } else {
            $this->command->info('Developer user already exists.');
        }
    }
}
