<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

test('multiple people can login to the same user account concurrently', function () {
    Role::firstOrCreate(['name' => 'influencer', 'guard_name' => 'web']);

    $user = User::create([
        'name' => 'Shared User',
        'username' => 'shareduser',
        'email' => 'shared@biocart.com',
        'password' => Hash::make('secret123'),
        'is_active' => true,
    ]);
    $user->markEmailAsVerified();
    $user->assignRole('influencer');

    // First person logs in
    $firstLogin = $this->postJson('/api/login', [
        'email' => 'shared@biocart.com',
        'password' => 'secret123',
    ])->assertOk();

    $tokenOne = $firstLogin->json('data.token');
    expect($tokenOne)->not->toBeEmpty();

    // Second person logs in to the same account
    $secondLogin = $this->postJson('/api/login', [
        'email' => 'shared@biocart.com',
        'password' => 'secret123',
    ])->assertOk();

    $tokenTwo = $secondLogin->json('data.token');
    expect($tokenTwo)->not->toBeEmpty()->not->toBe($tokenOne);

    // Both tokens work concurrently
    $this->withToken($tokenOne)->getJson('/api/me')->assertOk();
    $this->withToken($tokenTwo)->getJson('/api/me')->assertOk();

    // Logging out session 1 only revokes tokenOne
    $this->withToken($tokenOne)->postJson('/api/logout')->assertOk();

    expect($user->tokens()->count())->toBe(1);

    // Clear Sanctum auth guard cache between requests in the same test
    $this->app['auth']->forgetGuards();

    $this->withToken($tokenOne)->getJson('/api/me')->assertUnauthorized();
    $this->withToken($tokenTwo)->getJson('/api/me')->assertOk();
});

test('database seeder is idempotent when run multiple times', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(User::where('email', 'admin@biocart.com')->exists())->toBeTrue();
    expect(User::where('email', 'influencer@biocart.com')->exists())->toBeTrue();
});
