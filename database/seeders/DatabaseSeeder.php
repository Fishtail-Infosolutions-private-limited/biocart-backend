<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            CollectionSeeder::class,
            AffiliateLinkSeeder::class,
            UserSeeder::class,
            BannerSeeder::class,
        ]);
    }
}
