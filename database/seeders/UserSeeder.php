<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@biocart.com'],
            [
                'name' => 'Super Admin',
                'username' => 'superadmin',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');
        $admin->profile()->firstOrCreate([]);

        // Test influencer
        $influencer = User::firstOrCreate(
            ['email' => 'influencer@biocart.com'],
            [
                'name' => 'Test Influencer',
                'username' => 'testinfluencer',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]
        );
        $influencer->assignRole('influencer');
        $influencer->profile()->firstOrCreate([
            'bio' => 'Tech influencer and content creator',
            'category' => 'Technology',
        ]);
    }
}
