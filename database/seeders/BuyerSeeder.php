<?php

namespace Database\Seeders;

use App\Domain\Cart\Models\Cart;
use App\Domain\IdentityAndAccess\Models\User;
use App\Domain\IdentityAndAccess\Enums\UserRole;
use App\Domain\ProductCatalog\Models\Product;
use Illuminate\Database\Seeder;

class BuyerSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(5)->buyer()->create()->each(function ($user) {
            $cart = Cart::create(['user_id' => $user->id]);

            $products = Product::inRandomOrder()->take(3)->get();
            foreach ($products as $product) {
                $cart->items()->create([
                    'product_id' => $product->id,
                    'quantity' => rand(1, 3),
                ]);
            }
        });
    }
}
