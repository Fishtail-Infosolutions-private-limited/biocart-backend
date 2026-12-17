<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

function createTestUserWithRole(string $roleName, string $email, string $username): User
{
    Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

    $user = User::create([
        'name' => ucfirst($username),
        'username' => $username,
        'email' => $email,
        'password' => Hash::make('secret123'),
        'is_active' => true,
    ]);
    $user->markEmailAsVerified();
    $user->assignRole($roleName);

    return $user;
}

function createTestProduct(User $influencer, Category $category, string $title): Product
{
    return Product::create([
        'influencer_id' => $influencer->id,
        'category_id' => $category->id,
        'title' => $title,
        'price' => 19.99,
        'is_active' => true,
    ]);
}

test('influencer can bulk delete selected own products and delete all own products', function () {
    $influencerA = createTestUserWithRole('influencer', 'inf_a@biocart.com', 'infa');
    $influencerB = createTestUserWithRole('influencer', 'inf_b@biocart.com', 'infb');
    $category = Category::create(['name' => 'Tech', 'is_active' => true]);

    $p1 = createTestProduct($influencerA, $category, 'A Product 1');
    $p2 = createTestProduct($influencerA, $category, 'A Product 2');
    $p3 = createTestProduct($influencerA, $category, 'A Product 3');
    $otherProduct = createTestProduct($influencerB, $category, 'B Product 1');

    // Bulk delete p1, p2, and attempt to include otherProduct
    $this->actingAs($influencerA)
        ->postJson('/api/products/bulk-delete', [
            'ids' => [$p1->id, $p2->id, $otherProduct->id],
        ])
        ->assertOk()
        ->assertJsonPath('data.deleted_count', 2);

    expect(Product::find($p1->id))->toBeNull();
    expect(Product::find($p2->id))->toBeNull();
    expect(Product::find($p3->id))->not->toBeNull();
    expect(Product::find($otherProduct->id))->not->toBeNull();

    // Delete all own products
    $this->actingAs($influencerA)
        ->postJson('/api/products/delete-all')
        ->assertOk()
        ->assertJsonPath('data.deleted_count', 1);

    expect(Product::where('influencer_id', $influencerA->id)->count())->toBe(0);
    expect(Product::find($otherProduct->id))->not->toBeNull();
});

test('admin can bulk delete selected products and delete all products', function () {
    $admin = createTestUserWithRole('admin', 'admin_test@biocart.com', 'admintest');
    $influencerA = createTestUserWithRole('influencer', 'inf1@biocart.com', 'inf1');
    $influencerB = createTestUserWithRole('influencer', 'inf2@biocart.com', 'inf2');
    $category = Category::create(['name' => 'Fashion', 'is_active' => true]);

    $p1 = createTestProduct($influencerA, $category, 'Product 1');
    $p2 = createTestProduct($influencerB, $category, 'Product 2');
    $p3 = createTestProduct($influencerB, $category, 'Product 3');

    $this->actingAs($admin)
        ->postJson('/api/admin/products/bulk-delete', [
            'ids' => [$p1->id, $p2->id],
        ])
        ->assertOk()
        ->assertJsonPath('data.deleted_count', 2);

    expect(Product::count())->toBe(1);
    expect(Product::find($p3->id))->not->toBeNull();

    // Delete all remaining products
    $this->actingAs($admin)
        ->postJson('/api/admin/products/delete-all')
        ->assertOk()
        ->assertJsonPath('data.deleted_count', 1);

    expect(Product::count())->toBe(0);
});
