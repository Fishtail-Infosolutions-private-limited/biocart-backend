<?php

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

test('public collection slug route returns active collection with ordered products', function () {
    Role::firstOrCreate(['name' => 'influencer', 'guard_name' => 'web']);

    $influencer = User::create([
        'name' => 'Creator One',
        'username' => 'creatorone',
        'email' => 'creator1@biocart.com',
        'password' => Hash::make('secret123'),
        'is_active' => true,
    ]);
    $influencer->markEmailAsVerified();
    $influencer->assignRole('influencer');

    $category = Category::create(['name' => 'Gadgets', 'is_active' => true]);

    $p1 = Product::create([
        'influencer_id' => $influencer->id,
        'category_id' => $category->id,
        'title' => 'First Product',
        'price' => 10,
        'is_active' => true,
        'display_order' => 1,
    ]);

    $p2 = Product::create([
        'influencer_id' => $influencer->id,
        'category_id' => $category->id,
        'title' => 'Second Product',
        'price' => 20,
        'is_active' => true,
        'display_order' => 2,
    ]);

    $collection = Collection::create([
        'influencer_id' => $influencer->id,
        'name' => 'My Gear',
        'slug' => 'my-gear',
        'is_active' => true,
        'display_order' => 0,
    ]);

    // Attach p2 first in collection pivot order (display_order = 0), then p1 (display_order = 1)
    $collection->products()->attach([
        $p2->id => ['display_order' => 0],
        $p1->id => ['display_order' => 1],
    ]);

    $response = $this->getJson('/api/public/collections/slug/my-gear')
        ->assertOk()
        ->assertJsonPath('data.slug', 'my-gear');

    $returnedIds = collect($response->json('data.products'))->pluck('id')->all();
    expect($returnedIds)->toBe([$p2->id, $p1->id]);
});

test('admin can list collections, view collection detail, and reorder products', function () {
    Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'influencer', 'guard_name' => 'web']);

    $admin = User::create([
        'name' => 'Admin User',
        'username' => 'adminuser',
        'email' => 'admin_col@biocart.com',
        'password' => Hash::make('secret123'),
        'is_active' => true,
    ]);
    $admin->markEmailAsVerified();
    $admin->assignRole('admin');

    $influencer = User::create([
        'name' => 'Creator Two',
        'username' => 'creatortwo',
        'email' => 'creator2@biocart.com',
        'password' => Hash::make('secret123'),
        'is_active' => true,
    ]);
    $influencer->markEmailAsVerified();
    $influencer->assignRole('influencer');

    $category = Category::create(['name' => 'Home', 'is_active' => true]);
    $p1 = Product::create([
        'influencer_id' => $influencer->id,
        'category_id' => $category->id,
        'title' => 'Item A',
        'price' => 15,
        'is_active' => true,
        'display_order' => 1,
    ]);
    $p2 = Product::create([
        'influencer_id' => $influencer->id,
        'category_id' => $category->id,
        'title' => 'Item B',
        'price' => 25,
        'is_active' => true,
        'display_order' => 2,
    ]);

    $collection = Collection::create([
        'influencer_id' => $influencer->id,
        'name' => 'Home Picks',
        'slug' => 'home-picks',
        'is_active' => true,
    ]);
    $collection->products()->attach([$p1->id => ['display_order' => 0]]);

    $this->actingAs($admin)
        ->getJson('/api/admin/collections')
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $this->actingAs($admin)
        ->getJson("/api/admin/collections/{$collection->id}")
        ->assertOk()
        ->assertJsonPath('data.slug', 'home-picks');

    $this->actingAs($admin)
        ->postJson('/api/admin/products/reorder', [
            'orders' => [
                ['id' => $p2->id, 'display_order' => 1],
                ['id' => $p1->id, 'display_order' => 2],
            ],
        ])
        ->assertOk();

    expect($p2->fresh()->display_order)->toBe(1);
    expect($p1->fresh()->display_order)->toBe(2);
});

test('influencer and admin can create and update collections with custom slugs and duplicate slugs are rejected', function () {
    Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'influencer', 'guard_name' => 'web']);

    $influencer = User::create([
        'name' => 'Slug Creator',
        'username' => 'slugcreator',
        'email' => 'slug@biocart.com',
        'password' => Hash::make('secret123'),
        'is_active' => true,
    ]);
    $influencer->markEmailAsVerified();
    $influencer->assignRole('influencer');

    // Influencer creates collection with custom slug + images
    $created = $this->actingAs($influencer)
        ->postJson('/api/collections', [
            'name' => 'My Setup',
            'slug' => 'My Setup 2026',
            'avatar' => 'https://example.com/avatar.jpg',
            'cover_image' => 'https://example.com/cover.jpg',
            'is_active' => true,
        ])
        ->assertCreated()
        ->assertJsonPath('data.slug', 'my-setup-2026')
        ->assertJsonPath('data.avatar', 'https://example.com/avatar.jpg')
        ->assertJsonPath('data.cover_image', 'https://example.com/cover.jpg');

    $collectionId = $created->json('data.id');

    // Duplicate slug is rejected
    $this->actingAs($influencer)
        ->postJson('/api/collections', [
            'name' => 'Another Setup',
            'slug' => 'my-setup-2026',
        ])
        ->assertStatus(422);

    // Updating slug succeeds
    $this->actingAs($influencer)
        ->putJson("/api/collections/{$collectionId}", [
            'slug' => 'updated-setup',
        ])
        ->assertOk()
        ->assertJsonPath('data.slug', 'updated-setup');
});
