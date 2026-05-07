<?php

namespace Database\Seeders;

use App\Domain\IdentityAndAccess\Enums\UserRole;
use App\Domain\IdentityAndAccess\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Test Buyer',
            'email' => 'buyer@test.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Buyer->value,
        ]);

        User::create([
            'name' => 'Test Vendor',
            'email' => 'vendor@test.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Vendor->value,
        ]);

        $this->call([
            VendorSeeder::class,
            ProductSeeder::class,  // after vendors so products have vendors to belong to
            BuyerSeeder::class,    // after products so carts can have real products
        ]);
    }
}
