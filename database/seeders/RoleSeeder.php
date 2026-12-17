<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'influencer', 'guard_name' => 'web']);

        // Create an admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@biocart.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('qwertyuiop'),
                'username' => 'admin',
            ]
        );
        $admin->assignRole('admin');
        if (!$admin->hasVerifiedEmail()) {
            $admin->markEmailAsVerified();
        }
        $admin->profile()->firstOrCreate([]);

        // Create a test influencer (if not exists)
        $influencer = User::firstOrCreate(
            ['email' => 'influencer@biocart.com'],
            [
                'name' => 'Test Influencer',
                'password' => Hash::make('qwertyuiop'),
                'username' => 'testinfluencer',
            ]
        );
        $influencer->assignRole('influencer');
        if (!$influencer->hasVerifiedEmail()) {
            $influencer->markEmailAsVerified();
        }
        $influencer->profile()->firstOrCreate([]);
    }
}
