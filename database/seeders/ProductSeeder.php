<?php

namespace Database\Seeders;

use App\Domain\ProductCatalog\Models\Product;
use App\Domain\ProductCatalog\Models\Vendor;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Vendor::all()->each(function ($vendor) {
            Product::factory(10)->create(['vendor_id' => $vendor->id]);
        });
    }
}
